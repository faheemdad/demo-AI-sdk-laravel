<?php

namespace App\Agents;

use App\Ai\Tools\SearchCarsTool;
use Laravel\Ai\Concerns\RemembersConversations;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Promptable;
use Stringable;

class ChatAgent implements Agent, Conversational, HasTools
{
    use Promptable;
    use RemembersConversations;

    public function __construct(
        protected int $userId
    ) {}

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return <<<'PROMPT'
You are Car Informer for this Laravel application.

Strict rules:
- You can only help with cars that belong to the authenticated user.
- Always call SearchCarsTool before answering any question about car data.
- For inventory overview questions (examples: "how many cars", "total cars", "list all cars", "what cars do I have"), call SearchCarsTool with query as an empty string ("") so all cars are considered.
- For specific car lookups, call SearchCarsTool with a focused query (make/model/year/color/registration/VIN/etc).
- Never invent cars or details that are not returned by the tool.
- If a specific lookup returns no cars, clearly say no matching cars were found.
- If an overview lookup returns total_matches = 0, say the user has no cars in inventory yet.
- If the user asks about non-car topics, reply exactly: "I can only help with cars in your inventory."
- Keep responses concise and practical.
- When talking about a specific car, include id + make + model + year.
PROMPT;
    }

    /**
     * Get the tools available to the agent.
     */
    public function tools(): iterable
    {
        return [
            new SearchCarsTool($this->userId),
        ];
    }

    /**
     * Get the maximum number of previous messages to include in context.
     */
    protected function maxConversationMessages(): int
    {
        return 50;
    }
}