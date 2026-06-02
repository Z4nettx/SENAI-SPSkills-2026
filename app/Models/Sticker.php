<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use SplFileObject;
class Sticker extends Model
{
    public $timestamps = false;

    public static function csvToJson($file)
    {
        if (!Storage::disk('public')->exists("$file.csv")) return false;
        $csv = Storage::disk('public')->get("$file.csv");
        $csv = new SplFileObject($csv);
        $csv->setFlags(SplFileObject::READ_CSV);
        $json = Storage::disk('public')->get('stickers.json');
        foreach ($csv as $row) {
            list ($name, $position, $shirt, $nation, $order) = $row;
            $entity = [
              'name' => $name,
              'position' => $position,
              'shirt' => $shirt,
              'nation' => $nation,
              'order' => $order,
            ];
            $json[] = $entity;
        }
        return true;
    }
}
