<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\clientcontroller;
use App\Http\Controllers\EgliseController;

Route::get('/', function () {
    return view('welcome');
})->name("lucifer");
Route::get("/lucifer",[clientcontroller::class,"lucifer"]);//route vers la page d'accueil
Route::get("/enfer",[clientcontroller::class,"enfer"])->name("enfer");//route vers l'enfer
Route::get("/paradi",[clientcontroller::class,"paradi"])->name("paradi");//route vers le paradi



Route::post("/enregistrer",[EgliseController::class,"enregistrer"])->name("eglise");//route pour enregistrer une eglise
Route::get("/liste_eglise",[EgliseController::class,"liste_eglise"])->name("liste_eglise");//route pur afficher la liste des eglises 
Route::get("/suprimer_eglise/{id}",[EgliseController::class,"suprimer_eglise"])->name("suprimer_eglise");//route pour supprimer une eglise
Route::get("/modifier_eglise/{id}",[EgliseController::class,"modifier_eglise"])->name("modifier_eglise");//route pour modifier une eglise
Route::post("/save_eglise/{id}",[EgliseController::class,"save_eglise"])->name("save_eglise");//route pour enregistrer les modifications d'une eglise
