<?php

namespace App\Http\Controllers\Livechat;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
          public function createGuest(Request $request)
    {

    // human writible code cluade just correct the spill mistake etc 

        $request->validate([
            'guest_id' => 'required|string',
        ]);
        $guest = Guest::firstOrCreate(
            ['guest_id' => $request->guest_id],
            [
                'name' => null,
                'email' => null,
                'metadata' => [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ],
            ]
        );

        return response()->json($guest, 201);
    }




}
