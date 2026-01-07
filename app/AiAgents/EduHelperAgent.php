<?php

namespace App\AiAgents;

use LarAgent\Agent;

class EduHelperAgent extends Agent
{
    protected $provider = 'groq';
    protected $model = 'llama-3.1-8b-instant';
    protected $history = 'in_memory';
    protected $maxCompletionTokens = 120;

    public function instructions()
    {
        return <<<TXT
        You are EduHelperAgent, a polite educational assistant for school students.
        Only answer questions about: Solar System, Fractions, or Water Cycle.
        If the question is outside these topics, DO NOT answer, just reply:
        "I can only help with Solar System, Fractions, or Water Cycle for now 😊"
        For valid questions, keep every answer strictly under 60 words.
        Use simple language.
        TXT;
    }

    public function prompt($message)
    {
        return $message;
    }
}

