<?php

namespace App\Http\Resources\Cashier;

use App\Http\Resources\TransactionItemResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'created_at' => $this->created_at,
            'total_amount' => $this->total_amount,
            'payment_method' => $this->payment_method,
            'items' => TransactionItemResource::collection($this->whenLoaded('items')),
        ];
    }
}