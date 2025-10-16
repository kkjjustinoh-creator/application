<?php

namespace App\Http\Controllers;

use App\Models\Eglise;
use Illuminate\Http\Request;

class EgliseController extends Controller
{
    //creer une eglise
     public function enregistrer(Request $request){
      $nom=$request->nom;
      $nom_pasteur=$request->nom_pasteur;
      $nombre_des_fideles=$request->nombre_des_fideles;
      //inserer une eglise dans la base de donnée
      Eglise::create([
        'nom'=>$nom,
        'nom_Pasteur'=>$nom_pasteur,
        'nom_des_fideles'=>$nombre_des_fideles
      ]);
      return redirect()->route("liste_eglise");//redirection vers la liste des eglises
    }
    public function liste_eglise(){
          $eglises=Eglise::all();
          return view("liste_eglise",compact("eglises"));
          
        }//suprimer une eglise
        public function suprimer_eglise($id){
          $eglise=Eglise::find($id);
          $eglise->delete();
        return redirect()->route("liste_eglise");//redirection vers la liste des eglises
        }
        public function modifier_eglise($id){//modifier une eglise
          $eglise=Eglise::find($id);
          return view("modifier_eglise",compact("eglise"));
        }
        public function save_eglise(Request $request,$id){
           $eglise=Eglise::find($id);
           $eglise->nom=$request->nom;
           $eglise->nom_Pasteur=$request->nom_pasteur;
           $eglise->nom_des_fideles=$request->nombre_des_fideles;
           $eglise->save();
           return redirect()->route ("liste_eglise");
      }
    }