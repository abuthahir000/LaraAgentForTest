<?php

use Illuminate\Support\Facades\Route;
use App\AiAgents\TestAgent;

use App\Http\Controllers\ChatController;

// Route::get('/test-agent', function () {
//     return TestAgent::for('test-user')->respond('Say hello in one sentence.');
// });
Route::get('/', [ChatController::class, 'index'])->name('chat.index');
Route::post('/chat', [ChatController::class, 'send'])->name('chat.send');
