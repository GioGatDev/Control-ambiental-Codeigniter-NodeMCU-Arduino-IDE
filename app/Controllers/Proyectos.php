<?php

namespace App\Controllers;

class Proyectos extends BaseController
{
    public function index(): string
    {
        return view('welcome_message', [
            'pageTitle' => 'Proyectos',
        ]);
    }
}