<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class StickerController extends Controller
{
    public function showAlbum()
    {
        $albums = Storage::disk('public')->get('album.json');
        $users = Storage::disk('public')->get('users.json');
        foreach ($albums as $album) {
            foreach ($users as $user) {
                if ($album['user_id'] == $user['id']) {
                    return response()->json(['Album' => $album], 200);
                }
                return response()->json(['message' => 'Album inexistente ou não ligado ao usuário'], 400);
            }
        }
    }

    public function getRandomSticker(Request $request)
    {
        $stickers = Storage::disk('public')->get('stickers.json');
        $stickers = collect($stickers);
        return $stickers->random();
    }

    public function getSticker(Request $request, $id)
    {
        $stickerId = $request->query('id');
        $stickers = Storage::disk('public')->get('stickers.json');
        foreach ($stickers as $sticker) {
            if ($sticker['order'] == $stickerId) {
                return response()->json(['message' => $sticker]);
            }
            return response()->json(['message' => 'Erro: figurinha não encontrada no banco'], 404);
        }
    }

    public function getRandomImage()
    {
        $stickers = Storage::disk('public')->get('stickers.json');
        $stickers = collect($stickers);
        $sticker = $stickers->random();
        $stickerImage = $sticker->image;
        $stickerImageDirectory = Storage::disk()->exists("images/$stickerImage");
        if ($stickerImageDirectory) {
            return response()->json(['image' => $stickerImageDirectory]);
        }
        return response()->json(['message' => 'Erro ao carregar imagem']);

    }

    public function package(Request $request)
    {
        $stickersHandled = [];
        $stickers = collect(Storage::disk('public')->get('stickers.json'));
        $sticker = $stickers->random();
        array_slice(json_decode($stickers, true), $sticker['order']);
        $stickersHandled[] = $sticker;
        $users = Storage::disk('public')->get('users.json');
        $users['handledStickers'] = $stickersHandled;
        return response()->json(['Pacote aberto:' => $stickersHandled]);

    }

    public function handledStickers(Request $request)
    {
        $users = Storage::disk('public')->get('users.json');
        foreach ($users as $user) {
            if ($user)
        }
    }

    public function pinSticker()
    {

    }

    public function trade(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'offered' => 'required|integer',
            'desired' => 'required|integer',
            'targetUser' => 'required|integer'
        ]);
        $users = Storage::disk('public')->get('users.json');
        if ($validator->fails()) {
            $errors = $validator->failed();
            return response()->json(['message' => "$errors"]);
        }
        $token = $request->bearerToken();
        $tokens = Storage::disk('public')->get('token.json');
        foreach ($tokens as $t) {
            if ($t['token'] == $token) {
                foreach ($users as $user) {
                    if ($user['id'] == $t['user_id']) {
                        foreach ($user['handledStickers'] as $handledStickers) {
                            if ($handledStickers['order'] === $request->offered && $request->desired !== $handledStickers['order']) {
                                // trade acontece
                                array_slice($user['handledStickers'], $handledStickers['order']);

                            }
                        }
                    }
                }
            }
        }
    }


}
