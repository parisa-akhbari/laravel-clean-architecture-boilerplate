<?php

namespace App\Http\Resources\Admin\Category;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoriesListApiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'parent_id' => $this->parent_id,
            'parent' => $this->whenLoaded('parent', function () {
                return [
                    'id' => $this->parent?->id,
                    'name' => $this->parent?->name,
                ];
            }),
            'name' => $this->name,
            'slug' => $this->slug,
            //'description' => $this->description,
            'image' => $this->image,
            'is_active' => $this->is_active,
            //'sort_order' => $this->sort_order,
            'children' => CategoriesListApiResource::collection($this->whenLoaded('children')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
