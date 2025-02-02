<?php

namespace App\Http\Controllers\Loja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LojaController extends Controller
{
    public function index(){
        return view('lojas.index');
    }

    public function produtos(){
        return view('lojas.produto');
    }

    public function gestores(){
        return view('lojas.gestore');
    }
}
