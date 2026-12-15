<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripResource extends JsonResource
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
          'title' => $this->title,
          'duration' => $this->duration,
          'category' => $this->category,
          'nights' => $this->nights,
          'physical_condition' => $this->physical_condition,
          'cost' => $this->cost,
          'description' => $this->description,
          'map_image' => $this->map_image,
          'picture' => $this->picture,
          'capacity' => $this->capacity,
          'visa_required' => $this->visa_required,
          'created_at' => $this->created_at->format('Y-m-d H:i:s'),
          'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
