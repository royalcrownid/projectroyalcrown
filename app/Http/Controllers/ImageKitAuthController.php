<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use ImageKit\ImageKit;

class ImageKitAuthController extends Controller
{
    public function auth()
    {
        \Illuminate\Support\Facades\Log::info('ImageKit Auth requested');

        $imageKit = new ImageKit(
            config('services.imagekit.public_key'),
            config('services.imagekit.private_key'),
            config('services.imagekit.url_endpoint')
        );

        $auth = $imageKit->getAuthenticationParameters();

        \Illuminate\Support\Facades\Log::info('ImageKit Auth response:', (array) $auth);

        return response()->json([
            'token'     => $auth->token,
            'expire'    => $auth->expire,
            'signature' => $auth->signature,
        ]);
    }
}
