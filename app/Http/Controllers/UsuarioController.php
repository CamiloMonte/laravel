<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;




class UsuarioController extends Controller
{
    public function index()
    {
        $products = DB::select('SELECT * FROM usuarios');
        return response()->json(["response" => $products ]);
    }
}
