<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\saisonM;
use App\Models\alimentM;

class saisonC extends Controller
{
    public function index()
    {
        return view('indexV');
    }

    public function choixsaison()
    {
        $enregAll = saisonM::all();
        return view('formchoixsaisonV', ['enregAll'=>$enregAll]);
    }

   public function alimentparsais($idSais)
{
    $lasaison = saisonM::where('idSais', $idSais)->first();

    $lesaliments = alimentM::join('aliment_saison', 'aliment.idAl', '=', 'aliment_saison.idAl')
        ->where('aliment_saison.idSais', $idSais)
        ->get();

    return view('detailsaison', [
        'lasaison' => $lasaison,
        'lesaliments' => $lesaliments
    ]);
}


}
