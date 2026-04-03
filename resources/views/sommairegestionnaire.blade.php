@extends ('modeles/visiteur')
    @section('menu')
<div id="menuGauche">
            <div id="infosUtil">
             </div>  
               <ul id="menuList">
                   <li >
                    <strong>Bonjour {{ $Gestionnaire['nom'] . ' ' . $Gestionnaire['prenom'] }}</strong>
                      </li>
                  <li class="smenu">
                     <a href="{{ route('chemin_productionEtats')}}" title="Produire états de frais ">Saisie fiche de frais</a>
                  </li>
                  <li class="smenu">
                    <a href="{{ route('chemin_deconnexion') }}" title="Se déconnecter">Déconnexion</a>
                  </li>
                </ul>
        </div>
    @endsection 
 