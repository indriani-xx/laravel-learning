<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CobaController extends Controller
{
    // 
    public function hello()
    {
        echo "HALOOOO DUNIAAAAAAAAAAAA";
    }

    public function keluhkesah()
    {
        echo "HALOOOO DUNIAAAAAAAAAAAA";
        echo 'Jujurrrrrrrr kok aku pusing yaaaaa?? kerjaan perasaan banyak bangetttt. Tuu lah kau indri pas libur gak mau di cicill sekarang kejar lah tuuu wleeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeee';
    }

    public function index()
    {
        return view('musik');
    }

     public function homepage()
    {
        return view('welcome');
    }

     public function mobilepage()
    {
        return view('mobile');
    }

       public function moviepage()
    {
        return view('movie');
    }

    public function indez()
        {
            $IndriModels = IndriModel::all();
            return view('welcome', compact('IndriModels'));
        }
}
