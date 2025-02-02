<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    public function index(){
        return view('admin.index');
    }

    public function create(){}

    public function update(){}

    public function show(){}

    public function destroy(){}

    public function user(){
        return view('admin.user');
    }

    public function loja(){
        return view('admin.loja');
    }
}
