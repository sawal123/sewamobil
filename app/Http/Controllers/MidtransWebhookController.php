<?php

namespace App\Http\Controllers;

use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request, MidtransService $midtransService): JsonResponse
    {
        $payload = $request->all();
        $success = $midtransService->handleWebhook($payload);

        if ($success) {
            return response()->json(['message' => 'Webhook processed successfully'], 200);
        }

        return response()->json(['message' => 'Invalid webhook payload or signature'], 400);
    }
}
