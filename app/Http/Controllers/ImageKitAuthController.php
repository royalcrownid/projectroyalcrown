<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use ImageKit\ImageKit;

class ImageKitAuthController extends Controller
{
    public function auth()
    {
        $imageKit = new ImageKit(
            config('services.imagekit.public_key'),
            config('services.imagekit.private_key'),
            config('services.imagekit.url_endpoint')
        );

        $auth = $imageKit->getAuthenticationParameters();

        return response()->json([
            'token'     => $auth->token,
            'expire'    => $auth->expire,
            'signature' => $auth->signature,
        ]);
    }
}
