<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        return UserResource::collection(User::with('branch')->latest()->paginate(10));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => ['required', Rule::in(['owner', 'cashier'])],
            'branch_id' => 'required_if:role,cashier|nullable|exists:branches,id',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        
        $user = User::create($validated);

        return new UserResource($user->load('branch'));
    }

    public function show(User $user)
    {
        return new UserResource($user->load('branch'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8',
            'role' => ['sometimes', 'required', Rule::in(['owner', 'cashier'])],
            'branch_id' => 'required_if:role,cashier|nullable|exists:branches,id',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        if ($request->get('role') === 'owner') {
            $validated['branch_id'] = null;
        }

        $user->update($validated);

        return new UserResource($user->load('branch'));
    }

    public function destroy(User $user)
    {
        $user->delete();

        return response()->noContent();
    }
}
