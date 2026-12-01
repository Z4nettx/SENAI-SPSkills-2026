<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class StickerController extends Controller
{
    public function showAlbum(Request $request)
    {
        $token = $request->bearerToken();
        $tokens = Storage::disk('public')->get('tokens.json');
        foreach ($tokens as $t) {
            if ($t['token'] !== $token) {
                return response()->json(['message' => 'Token Inválido'], 401);
            }
        }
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
        $token = $request->bearerToken();
        $tokens = Storage::disk('public')->get('tokens.json');
        foreach ($tokens as $t) {
            if ($t['token'] !== $token) {
                return response()->json(['message' => 'Token Inválido'], 401);
            }
        }
        $stickersHandled = [];
        $stickers = collect(Storage::disk('public')->get('stickers.json'));
        $sticker = $stickers->random();
        $stickersHandled[] = $sticker;
        $users = Storage::disk('public')->get('users.json');
        $users['handledStickers'] = $stickersHandled;
        return response()->json(['Pacote aberto:' => $stickersHandled]);

    }

    public function handledStickers(Request $request)
    {
        $token = $request->bearerToken();
        $tokens = Storage::disk('public')->get('tokens.json');
        $userId = null;
        foreach ($tokens as $t) {
            if ($t['token'] !== $token) {
                return response()->json(['message' => 'Token Inválido'], 401);
            }
            $userId = $t['user_id'];
        }
        $users = Storage::disk('public')->get('users.json');
        foreach ($users as $user) {
            if ($user['id'] === $userId)
                if ($user['handledStickers']) {
                    return response()->json(['Figurinhas na mão' => $user['handledStickers']]);
                }
        }

        // returns handleds stickers
    }

    public function pinSticker(Request $request)
    {
        $token = $request->bearerToken();
        $tokens = Storage::disk('public')->get('tokens.json');
        $userId = null;
        foreach ($tokens as $t) {
            if ($t['token'] !== $token) {
                return response()->json(['message' => 'Token Inválido'], 401);
            }
            $userId = $t['user_id'];
        }
        $order = $request->order;
        $users = Storage::disk('public')->get('users.json');
        $albums = Storage::disk('public')->get('album.json');
        $stickerSelected = null;
        $token = $request->bearerToken();
        $tokens = Storage::disk('public')->get('tokens.json');
        $handled = null;
        foreach ($users as $user) {
            if ($user['id'] === $userId) {
                $handled = $user['handledStickers'];
            }
        }
        foreach ($handled as $handledSticker) {
            if ($handledSticker['order'] === $order) {
                $stickerSelected = $handledSticker;
            }
        }
        foreach ($albums as &$album) {
            if ($album['user_id'] === $userId) {
                $stickerNation = $stickerSelected['nation'];
                $album[$stickerNation][] = $stickerSelected;
                return response()->json(['message' => 'Figurinha colada com sucesso'], 201);

            }
        }
    }

    public function trade(Request $request)
    {
        $token = $request->bearerToken();
        $tokens = Storage::disk('public')->get('tokens.json');
        $userId = null;
        foreach ($tokens as $t) {
            if ($t['token'] !== $token) {
                return response()->json(['message' => 'Token Inválido'], 401);
            }
        }
        $validator = Validator::make($request->all(), [
            'offered' => 'required|integer',
            'desired' => 'required|integer',
            'targetUser' => 'required|integer'
        ]);
        $users = Storage::disk('public')->get('users.json');
        $tokens = Storage::disk('public')->get('token.json');
        if ($validator->fails()) {
            $errors = $validator->failed();
            return response()->json(['message' => "$errors"]);
        }
        $stickerTraded = null;
        foreach ($users as &$user) {
            if ($user['id'] === $userId) {
                foreach ($user['handledStickers'] as $index => $handledSticker) {
                    if ($handledSticker['order'] === $request->offered && $request->desired !== $handledSticker['order']) {
                        // trade acontece
                        $stickerTraded = $handledSticker;
                        unset($user['handledStickers'][$index]); // tirei da mão do cara

                        $user['handledStickers'] = array_values($user['handledStickers']);
                        break;
                    }
                }
            }
        }
        unset($user); // limpa a variavel
        if ($stickerTraded) {
            foreach ($users as &$user) {
                if ($user['id'] === $request->targetUser) {
                    $user['handledStickers'][] = $stickerTraded;
                    break;
                }
            }
            Storage::disk('public')->put('users.json', json_encode($users, JSON_PRETTY_PRINT));
            return response()->json(['message' => 'Figurinha trocada com sucesso'], 201);
        }
        return response()->json(['message' => 'Troca inválida'], 404);

    }

    public function getTeam(Request $request, $team)
    {
        $stickers = collect(Storage::disk('public')->get('stickers.json'));
        $nationStickers = $stickers->where('nation', $team);
        return response()->json(['Team:' => $nationStickers], 200);

    }

    public function getStatus(Request $request)
    {
        $token = $request->bearerToken();
        $tokens = Storage::disk('public')->get('tokens.json');
        $users = Storage::disk('public')->get('users.json');
        $albums = Storage::disk('public')->get('album.json');
        $userId = null;
        foreach ($tokens as $t) {
            if ($t['token'] !== $token) {
                return response()->json(['message' => 'Token Inválido'], 401);
            }
            $userId = $t['user_id'];
        }

        foreach ($users as $user) {
            if ($user['id'] !== $userId) {
                return response()->json(['message' => 'Usuário não encontrado'], 404);
            }
        }
        foreach ($albums as $album) {
            if ($album['user_id'] == $userId) {
                $totalStickersGeral = count(json_decode(Storage::disk('public')->get('stickers.json'), true));
                $ale = count($album['alemanha']);
                $bra = count($album['brasil']);
                $eng = count($album['inglaterra']);
                $fra = count($album['franca']);
                $por = count($album['portugal']);

                $totalStickersAlbum = $ale + $bra + $eng + $fra + $por;
                $percentage = ($totalStickersAlbum / $totalStickersGeral) / 100;
                $missing = $totalStickersGeral - $totalStickersAlbum;
                $stats = [
                    'totalAlbum' => $totalStickersGeral,
                    'pinned' => $totalStickersAlbum,
                    'missing' => $missing,
                    'conclusion_percentage' => "$percentage%",
                ];
                return response()->json(['Status do seu Album' => $stats]);

            }
        }
    }
}
