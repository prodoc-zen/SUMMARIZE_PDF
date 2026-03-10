<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\TestAI;
use Illuminate\Support\Facades\Route;   

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-ai', [TestAI::class, 'test']);

Route::get('/upload', function () {
    return view('uploadpdf');
});

Route::post('/upload/pdf', [TestAI::class, 'uploadPDF'])->name('upload.pdf');
