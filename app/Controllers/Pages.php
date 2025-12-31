<?php

namespace App\Controllers;

class Pages extends BaseController
{
     public function index()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function portfolio()
    {
        return view('portfolio');
    }

      public function contact()
    {
        return view('contact');
    }

    // Services
   public function residentialInteriors()
    {
        return view('services/residential-interiors');
    }
    public function officeInteriors()
    {
return view('services/office-interiors');    }

   public function commercialInterior()
{
    return view('services/commercial-interiors'); // make sure this view exists
}

public function turnkeySolutions()
{
    return view('services/turnkey-solutions'); // your view file
}

}
