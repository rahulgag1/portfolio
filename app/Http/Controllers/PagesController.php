<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function about(){
        return view('pages.about');
    }

    public function projects(){
        return view('pages.projects');
    }

    public function project_details(){
        return view('pages.project-details');
    }

    public function services(){
        return view('pages.services');
    }

    public function services_details(){
        return view('pages.services-details');
    }

    public function blog(){
        return view('pages.blog');
    }

    public function blog_details(){
        return view('pages.blog-details');
    }

    public function contact(){
        return view('pages.contact');
    }
}