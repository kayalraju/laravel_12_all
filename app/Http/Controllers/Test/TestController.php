<?php

namespace App\Http\Controllers\Test;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TestController extends Controller
{
    
    public function index()
    {
        $user= [
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ];
        //dd($user);
        return view('test',compact('user'));
    }
    
    public function test2()
    {
        return view('test2');
    }
}
