<?php

namespace App\Http\Resources;

use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Album */
class AlbumResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'brasil' => $this->brasil,
            'inglaterra' => $this->inglaterra,
            'espanha' => $this->espanha,
            'franca' => $this->franca,
            'portugal' => $this->portugal,
            'user_id' => $this->user_id,
        ];
    }
}
