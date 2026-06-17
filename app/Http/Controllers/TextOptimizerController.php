<?php

namespace App\Http\Controllers;

use App\Services\TextOptimizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class TextOptimizerController extends Controller
{
    public function __construct(private readonly TextOptimizer $optimizer)
    {
    }

    public function index()
    {
        return view('optimizer');
    }

    public function process(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:8000'],
        ]);

        try {
            $result = $this->optimizer->optimize($validated['text']);
        } catch (Throwable $e) {
            Log::error('Text optimization failed', ['exception' => $e]);

            return response()->json([
                'error' => 'Sorry, we could not process your text right now. Please try again.',
            ], 500);
        }

        return response()->json($result);
    }
}
