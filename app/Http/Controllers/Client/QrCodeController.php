<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class QrCodeController extends Controller
{
    public function show(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Client/QrCode', [
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'qr_code_token' => $user->qr_code_token,
                'membership_status' => $user->membership_status,
                'membership_type' => $user->membership_type,
                'membership_expires_at' => $user->membership_expires_at?->format('Y-m-d'),
            ],
        ]);
    }
}
