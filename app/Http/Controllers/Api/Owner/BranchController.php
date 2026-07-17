<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\User;
use App\Http\Resources\BranchResource;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class BranchController extends Controller
{
    public function index()
    {
        return BranchResource::collection(Branch::with('users')->latest()->paginate(10));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:branches,name',
            'address' => 'required|string|max:255',
            'cashier_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $branch = DB::transaction(function () use ($validated) {
            $branch = Branch::create([
                'name' => $validated['name'],
                'address' => $validated['address'],
            ]);

            User::create([
                'name' => $validated['cashier_name'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['password']),
                'role' => 'cashier',
                'branch_id' => $branch->id,
            ]);

            return $branch;
        });

        return new BranchResource($branch->load('users'));
    }

    public function show(Branch $branch)
    {
        return new BranchResource($branch);
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'address' => 'sometimes|required|string|max:255',
        ]);

        $branch->update($validated);

        return new BranchResource($branch);
    }

    public function destroy(Branch $branch)
    {
        // Soft delete all users associated with the branch
        $branch->users()->delete();

        // Now, delete the branch itself
        $branch->delete();

        return response()->noContent();
    }
}
