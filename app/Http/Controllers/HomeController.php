<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public Function index()
    {
        return view('home');
    }
      public Function blog()
    {
        return view('blog');
    }
      public Function contact()
    {
        return view('contact');
    }
        public Function about()
        {
            return view('about');
        }
        public Function products()
        {
            return view('products');
        }
}
