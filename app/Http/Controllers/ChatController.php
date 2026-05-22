<?php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Services\CrmChatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChatController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Chat/Index', [
            'conversations' => ChatConversation::with(['messages' => fn ($q) => $q->latest()->limit(1)])
                ->where('user_id', auth()->id())
                ->latest()
                ->limit(20)
                ->get(),
            'suggestions' => app(CrmChatService::class)->quickSuggestions(),
            'hasOpenAi' => (bool) config('crm.openai_api_key'),
        ]);
    }

    public function ask(Request $request, CrmChatService $chat): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'question' => 'required|string|max:2000',
            'conversation_id' => 'nullable|exists:chat_conversations,id',
        ]);

        $conversation = isset($validated['conversation_id'])
            ? ChatConversation::where('user_id', auth()->id())->findOrFail($validated['conversation_id'])
            : null;

        $result = $chat->ask(auth()->user(), $validated['question'], $conversation);

        return response()->json($result);
    }

    public function stream(Request $request, CrmChatService $chat): StreamedResponse
    {
        $question = $request->validate(['question' => 'required|string|max:2000'])['question'];
        $user = auth()->user();

        return response()->stream(function () use ($chat, $question, $user) {
            try {
                foreach ($chat->streamAnswer($user, $question) as $chunk) {
                    echo 'data: '.json_encode(['content' => $chunk], JSON_UNESCAPED_UNICODE)."\n\n";
                    if (ob_get_level()) {
                        ob_flush();
                    }
                    flush();
                }
                echo "data: [DONE]\n\n";
            } catch (\Throwable $e) {
                Log::error('Chat stream error: '.$e->getMessage());
                $fallback = $chat->resolveAnswer($user, $question);
                echo 'data: '.json_encode(['content' => $fallback['text']], JSON_UNESCAPED_UNICODE)."\n\n";
                echo "data: [DONE]\n\n";
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}
