<?php

namespace App\Http\Controllers;

use App\Agents\ChatAgent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AgentChatController extends Controller
{
    /**
     * Display the AI chat page.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        $conversations = $this->conversationsForUser((int) $user->id);
        $requestedConversation = $request->string('conversation')->toString();

        if ($requestedConversation !== '' && ! $conversations->contains(fn (array $conversation): bool => $conversation['id'] === $requestedConversation)) {
            abort(404);
        }

        $activeConversationId = $requestedConversation !== ''
            ? $requestedConversation
            : null;

        return Inertia::render('Chat/Index', [
            'conversations' => $conversations->values()->all(),
            'activeConversationId' => $activeConversationId,
            'messages' => $activeConversationId
                ? $this->messagesForConversation($activeConversationId, (int) $user->id)->values()->all()
                : [],
        ]);
    }

    /**
     * Send a message to the chat agent.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
            'conversation_id' => ['nullable', 'string', 'size:36'],
        ]);

        $user = $request->user();
        $conversationId = $validated['conversation_id'] ?? null;

        if ($conversationId && ! $this->conversationBelongsToUser($conversationId, (int) $user->id)) {
            abort(403);
        }

        $agent = ChatAgent::make(
            userId: (int) $user->id
        )->forUser($user);

        if ($conversationId) {
            $agent->continue($conversationId, $user);
        }

        $response = $agent->prompt($validated['message']);
        $resolvedConversationId = $response->conversationId ?? $conversationId;

        $conversation = null;

        if ($resolvedConversationId) {
            $conversation = DB::table('agent_conversations')
                ->where('id', $resolvedConversationId)
                ->where('user_id', $user->id)
                ->first(['id', 'title', 'updated_at']);
        }

        return response()->json([
            'conversation' => $conversation ? [
                'id' => $conversation->id,
                'title' => $conversation->title,
                'updated_at' => $conversation->updated_at,
            ] : null,
            'assistant_message' => [
                'id' => $response->invocationId,
                'role' => 'assistant',
                'content' => $response->text,
                'created_at' => now()->toDateTimeString(),
            ],
        ]);
    }

    /**
     * Get the list of chat conversations for the given user.
     *
     * @return Collection<int, array{id: string, title: string, updated_at: string|null}>
     */
    protected function conversationsForUser(int $userId): Collection
    {
        $conversationIds = DB::table('agent_conversation_messages')
            ->where('user_id', $userId)
            ->where('agent', ChatAgent::class)
            ->select('conversation_id');

        return DB::table('agent_conversations')
            ->where('user_id', $userId)
            ->whereIn('id', $conversationIds)
            ->orderByDesc('updated_at')
            ->get(['id', 'title', 'updated_at'])
            ->map(fn (object $conversation): array => [
                'id' => $conversation->id,
                'title' => $conversation->title,
                'updated_at' => $conversation->updated_at,
            ]);
    }

    /**
     * Get all messages in the given conversation for this agent.
     *
     * @return Collection<int, array{id: string, role: string, content: string, created_at: string|null}>
     */
    protected function messagesForConversation(string $conversationId, int $userId): Collection
    {
        return DB::table('agent_conversation_messages')
            ->where('conversation_id', $conversationId)
            ->where('user_id', $userId)
            ->where('agent', ChatAgent::class)
            ->orderBy('created_at')
            ->get(['id', 'role', 'content', 'created_at'])
            ->map(fn (object $message): array => [
                'id' => $message->id,
                'role' => $message->role,
                'content' => $message->content,
                'created_at' => $message->created_at,
            ]);
    }

    /**
     * Determine if the conversation can be accessed by the user.
     */
    protected function conversationBelongsToUser(string $conversationId, int $userId): bool
    {
        return DB::table('agent_conversation_messages')
            ->join('agent_conversations', 'agent_conversations.id', '=', 'agent_conversation_messages.conversation_id')
            ->where('agent_conversation_messages.conversation_id', $conversationId)
            ->where('agent_conversation_messages.user_id', $userId)
            ->where('agent_conversation_messages.agent', ChatAgent::class)
            ->where('agent_conversations.user_id', $userId)
            ->exists();
    }
}