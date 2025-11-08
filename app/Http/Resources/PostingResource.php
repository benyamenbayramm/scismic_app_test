<?php

namespace App\Http\Resources;

use App\Models\Aircraft\AircraftFile;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AircraftFile
 **/
class PostingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'company' => $this->company,
            'location' => $this->location,
            'type' => $this->type,
            'salary' => [
                'min' => $this->salary_min,
                'max' => $this->salary_max,
            ],
            'description' => $this->description,
            'is_active' => (bool) $this->is_active,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
