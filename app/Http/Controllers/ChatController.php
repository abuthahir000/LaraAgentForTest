<?php
namespace App\Http\Controllers;

use App\AiAgents\EduHelperAgent;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat');
    }

    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $message = $request->input('message');
        $raw     = strtolower($message);
        $allowed = ['solar system', 'fraction', 'fractions', 'water cycle'];

        $matches = false;
        foreach ($allowed as $topic) {
            if (str_contains($raw, $topic)) {
                $matches = true;
                break;
            }
        }
        if (! $matches) {
            return response()->json([
                'reply' => 'I can only help with Solar System, Fractions, or Water Cycle for now 😊',
            ]);
        }
        $chatId = $request->session()->getId();
        $response = EduHelperAgent::for($chatId)
            ->message($message)
            ->respond();
        $words = preg_split('/\s+/', trim($response));
        if (count($words) > 60) {
            $response = implode(' ', array_slice($words, 0, 60));
        }

        return response()->json(['reply' => $response]);
    }
}

