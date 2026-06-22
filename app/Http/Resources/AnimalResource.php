<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Animal;

class AnimalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'name' => [
                'common' => $this->name,
                'scientific' => $this->scientific_name,
            ],
            'description' => $this->description,
            'measures' => [
                'size' => $this->size,
                'weight' => $this->weight,
            ],
            'feed_class' => $this->feedClass->name,
            'extinction_risk' => [
                'description' => $this->extinctionRisk->name,
                'acronym' => $this->extinctionRisk->acronym
            ],
            'pictures' => $this->images->map(function ($pic) {
                return asset($pic->filepath);
            }),
            'notice' => $this->when($this->extinctionRisk->acronym === 'CR', 'Este animal está criticamente ameaçado de extinção'),

        ];
    }
}
