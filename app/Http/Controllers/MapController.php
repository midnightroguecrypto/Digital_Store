<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class MapController extends Controller
{
public function __construct()
{
    $this->middleware(function ($request, $next) {
        if (Auth::check() && Auth::user()->ban == 1) {
            Auth::logout();
            return redirect()->route('banned');
        }
        return $next($request);
    });
}

    public function map(){
        return view("map");
    }
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string'],
            'phone' => ['required', 'regex:/^(\+?[1-9]\d{1,14})$/'],
            'email' => ['required', 'email'],
            'message' => ['nullable', 'string']
        ], [
            'name.required' => 'Имя обязательно для заполнения!',
            'phone.required' => 'Телефон обязателен для заполнения!',
            'phone.regex' => 'Телефон введен в неправильном формате!',
            'email.email' => 'Некорректный E-mail!',
            'email.required' => 'E-mail обязателен для заполнения!'
        ]);
    }
    
}