<?php

namespace App\Http\Controllers;

use App\Services\JackChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JackController extends Controller
{
    public function __construct(private readonly JackChatbotService $jack)
    {
    }

    public function alerts(): JsonResponse
    {
        return response()->json([
            'alerts' => $this->jack->getCongestionAlerts(),
        ]);
    }

    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $locale = $request->session()->get('locale', app()->getLocale());
        if (! in_array($locale, ['id', 'en'], true)) {
            $locale = 'id';
        }

        $result = $this->jack->answer($validated['message'], $locale);

        return response()->json($result);
    }
}
