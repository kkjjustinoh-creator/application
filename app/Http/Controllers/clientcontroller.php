<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class clientcontroller extends Controller
{
    
    public function lucifer(){
      return view("papa");
    }
    public function paradi() {
        return view("paradi");
        }
         public function enfer() {
        return view("enfer");
        }
        
}
