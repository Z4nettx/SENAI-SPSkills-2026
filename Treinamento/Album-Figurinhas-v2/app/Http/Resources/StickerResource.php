<?php

namespace App\Http\Resources;

use App\Models\Sticker;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Sticker */
class StickerResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'name' => $this->name,
            'position' => $this->position,
            'shirt' => $this->shirt,
            'nation' => $this->nation,
            'order' => $this->order,
            'image' => $this->image,
        ];
    }
}
