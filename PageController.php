<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return '<h1>Главная страница</h1>';
    }

    public function hello(string $name = 'гость')
    {
        return 'Привет, ' . $name . '!';
    }

    public function show(string $id)
    {
        return 'Страница пользователя №' . $id;
    }
}
