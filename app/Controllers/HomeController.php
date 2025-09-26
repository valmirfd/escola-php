<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    private const VIEWS_DIRECTORY = 'Home/';




    public function index(): string
    {
        $data = [
            'title' => 'Dashboard'
        ];

        return view('Home/index', $data);
    }
}
