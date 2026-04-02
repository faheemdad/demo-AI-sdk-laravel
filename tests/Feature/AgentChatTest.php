<?php

use App\Agents\ChatAgent;
use App\Models\User;

test('chat page is displayed for authenticated users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('agent-chat.index'))
        ->assertOk();
});

test('user can send a message to the chat agent', function () {
    ChatAgent::fake([
        'This is a fake assistant reply.',
        'Project Support Chat',
    ]);

    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->postJson(route('agent-chat.message'), [
            'message' => 'Hello assistant',
        ]);

    $response->assertOk()
        ->assertJsonPath('assistant_message.content', 'This is a fake assistant reply.')
        ->assertJsonPath('conversation.id', fn ($id) => is_string($id) && $id !== '');

    $conversationId = $response->json('conversation.id');

    $this->assertDatabaseHas('agent_conversations', [
        'id' => $conversationId,
        'user_id' => $user->id,
    ]);

    $this->assertDatabaseHas('agent_conversation_messages', [
        'conversation_id' => $conversationId,
        'user_id' => $user->id,
        'agent' => ChatAgent::class,
        'role' => 'user',
        'content' => 'Hello assistant',
    ]);

    $this->assertDatabaseHas('agent_conversation_messages', [
        'conversation_id' => $conversationId,
        'user_id' => $user->id,
        'agent' => ChatAgent::class,
        'role' => 'assistant',
        'content' => 'This is a fake assistant reply.',
    ]);
});

test('user can not post to another users conversation', function () {
    ChatAgent::fake([
        'Owner response',
        'Owner title',
    ]);

    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $conversationResponse = $this->actingAs($owner)
        ->postJson(route('agent-chat.message'), [
            'message' => 'Owner prompt',
        ]);

    $conversationId = $conversationResponse->json('conversation.id');

    $this->actingAs($otherUser)
        ->postJson(route('agent-chat.message'), [
            'message' => 'Intruder prompt',
            'conversation_id' => $conversationId,
        ])
        ->assertForbidden();
});
