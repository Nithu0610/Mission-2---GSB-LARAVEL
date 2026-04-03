<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use PdoGsb;

class connexionController extends Controller
{
    function connecter(){
        
        return view('connexion')->with('erreurs',null);
    } 
    function valider(Request $request){
        $login = $request['login'];
        $mdp = $request['mdp'];
        $visiteur = PdoGsb::getInfosVisiteur($login,$mdp);
        $Gestionnaire = PdoGsb::authentifierGestionnaire($login,$mdp);
        if(!is_array($Gestionnaire)){
            $Gestionnaire = PdoGsb::getInfosGestionnaire($login,$mdp);
        }
        if(is_array($Gestionnaire)){
            session(['Gestionnaire'=>$Gestionnaire]);
            return view('sommairegestionnaire')->with('Gestionnaire',session('Gestionnaire'));
        }
        if(!is_array($visiteur)){
            $erreurs[] = "Login ou mot de passe incorrect(s)";
            return view('connexion')->with('erreurs',$erreurs);
        }
        else{
            session(['visiteur' => $visiteur]);
            return view('sommaire')->with('visiteur',session('visiteur'));
        }
    } 
    function deconnecter(){
            session(['visiteur' => null]);
            session(['Gestionnaire' => null]);
            return redirect()->route('chemin_connexion');
       
           
    }
       
}
