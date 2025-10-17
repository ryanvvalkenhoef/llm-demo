<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

// GET voor de interface
Route::get('/chatbot', function () {
    return view('chatbot');
});

// POST voor AI-verwerking
Route::post('/chatbot', [ProductController::class, 'handlePrompt']);
