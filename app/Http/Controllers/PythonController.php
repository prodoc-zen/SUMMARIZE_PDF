<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

class PythonController extends Controller
{
    //
    public function index()
    {
        $response = Http::get('http://127.0.0.1:8001/test');
        $data = $response->json();

        
    }
}
