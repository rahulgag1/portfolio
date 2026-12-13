<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        return view('home.index');
    }

    public function index_light(){
        return view('home.index-light');
    }

    public function index_one_page(){
        return view('home.index-one-page');
    }

    public function index_one_page_light(){
        return view('home.index-one-page-light');
    }
}