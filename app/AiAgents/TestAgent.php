<?php

namespace App\AiAgents;

use LarAgent\Agent;

class TestAgent extends Agent
{
    protected $model = 'llama-3.1-8b-instant';

    protected $history = 'in_memory';

    protected $provider = 'groq';

    protected $tools = [];

    public function instructions()
    {
        return "Define your agent's instructions here.";
    }

    public function prompt($message)
    {
        return $message;
    }
}
