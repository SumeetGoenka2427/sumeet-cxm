<?php

namespace App\Http\Controllers\AI;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AIController extends Controller
{
    public function index(){
        return view("ai.landing");
    }

    public function newChat(){
        return view("ai.new-chat");
    }

    public function nextChat(){
        return view("ai.next-chat");
    }
}
