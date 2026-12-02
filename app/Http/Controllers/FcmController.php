<?php

namespace App\Http\Controllers;

use App\Models\DeviceToken;
use Illuminate\Http\Request;

class FcmController extends Controller
{
    public function storeToken(Request $request)
    {
        abort_unless($request->user()->hasAnyRole([
            'support staff',
            'station manager',
            'Super Admin',
        ]), 403);

        $data = $request->validate([
            'token' => ['required', 'string', 'max:255'],
        ]);

        DeviceToken::query()->updateOrCreate([
            'fcm_token' => $data['token'],
        ], [
            'user_id' => $request->user()->id,
            'device_type' => 'web',
        ]);

        return response()->json(['status' => 'stored']);
    }
}
