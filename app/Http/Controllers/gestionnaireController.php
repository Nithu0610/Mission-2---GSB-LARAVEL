<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use PdoGsb;

class gestionnaireController extends Controller
{
    public function afficherProductionEtats(){
        // Securite: acces reserve au gestionnaire connecte.
        if(session('Gestionnaire') == null){
            return view('connexion')->with('erreurs', null);
        }

        $gestionnaire = session('Gestionnaire');
        $visiteurs = PdoGsb::getVisiteurs();
        $annees = PdoGsb::getAnneesDisponibles();
        $lesMois = PdoGsb::getMoisDisponiblesTous();
        $typesFrais = PdoGsb::getTypesFraisForfait();

        return view('etatFraisGestion')
            ->with('Gestionnaire', $gestionnaire)
            ->with('visiteurs', $visiteurs)
            ->with('annees', $annees)
            ->with('lesMois', $lesMois)
            ->with('typesFrais', $typesFrais)
            ->with('typeRecherche', null)
            ->with('resultats', array())
            ->with('selection', array())
            ->with('xml', null)
            ->with('message', null)
            ->with('erreurs', array());
    }

    public function rechercherProductionEtats(Request $request){
        // Securite: acces reserve au gestionnaire connecte.
        if(session('Gestionnaire') == null){
            return view('connexion')->with('erreurs', null);
        }

        $gestionnaire = session('Gestionnaire');
        $visiteurs = PdoGsb::getVisiteurs();
        $annees = PdoGsb::getAnneesDisponibles();
        $lesMois = PdoGsb::getMoisDisponiblesTous();
        $typesFrais = PdoGsb::getTypesFraisForfait();

        $typeRecherche = $request->input('action');
        $resultats = array();
        $selection = array();
        $message = null;
        $erreurs = array();

        // Rapports
        if($typeRecherche === 'visiteur_annee'){
            $idVisiteur = $request->input('idVisiteur');
            $annee = $request->input('annee');
            $selection = array('idVisiteur' => $idVisiteur, 'annee' => $annee);
            $resultats = PdoGsb::getFraisVisiteurParAnnee($idVisiteur, $annee);
        }
        if($typeRecherche === 'visiteur_mois'){
            $idVisiteur = $request->input('idVisiteurMois');
            $mois = $request->input('mois');
            $selection = array('idVisiteurMois' => $idVisiteur, 'mois' => $mois);
            $resultats = PdoGsb::getFraisForfaitParMoisVisiteur($idVisiteur, $mois);
        }
        if($typeRecherche === 'type_frais'){
            $idFraisForfait = $request->input('idFraisForfait');
            $selection = array('idFraisForfait' => $idFraisForfait);
            $resultats = PdoGsb::getMontantsParMoisEtVisiteurPourType($idFraisForfait);
        }

        // Gestion visiteurs
        if($typeRecherche === 'visiteur_ajout'){
            $data = $this->buildVisiteurData($request);
            if($this->validerVisiteur($data, $erreurs)){
                $ok = PdoGsb::ajouterVisiteur($data);
                if($ok){
                    $message = 'Visiteur ajoute.';
                } else {
                    $erreurs[] = 'Ajout impossible.';
                }
            }
        }

        if($typeRecherche === 'visiteur_modif'){
            $idVisiteur = $request->input('idVisiteurModif');
            $data = $this->buildVisiteurData($request);
            $data['id'] = $idVisiteur;
            if($this->validerVisiteur($data, $erreurs)){
                $ok = PdoGsb::modifierVisiteur($idVisiteur, $data);
                if($ok){
                    $message = 'Visiteur modifie.';
                } else {
                    $erreurs[] = 'Modification impossible.';
                }
            }
        }

        $xml = null;
        // Export XML des resultats affiches
        if($request->input('export') === 'xml'){
            $xml = $this->exporterResultatsXml($resultats, $typeRecherche);
        }

        $visiteurs = PdoGsb::getVisiteurs();

        return view('etatFraisGestion')
            ->with('Gestionnaire', $gestionnaire)
            ->with('visiteurs', $visiteurs)
            ->with('annees', $annees)
            ->with('lesMois', $lesMois)
            ->with('typesFrais', $typesFrais)
            ->with('typeRecherche', $typeRecherche)
            ->with('resultats', $resultats)
            ->with('selection', $selection)
            ->with('xml', $xml)
            ->with('message', $message)
            ->with('erreurs', $erreurs);
    }

    private function exporterResultatsXml($resultats, $typeRecherche){
        $racine = new \SimpleXMLElement('<resultats></resultats>');
        $racine->addChild('typeRecherche', $typeRecherche);
        $liste = $racine->addChild('lignes');

        foreach($resultats as $ligne){
            $item = $liste->addChild('ligne');
            foreach($ligne as $cle => $valeur){
                $item->addChild($cle, (string) $valeur);
            }
        }

        return $racine->asXML();
    }

    private function buildVisiteurData(Request $request){
        return array(
            'id' => trim($request->input('id')),
            'nom' => trim($request->input('nom')),
            'prenom' => trim($request->input('prenom')),
            'login' => trim($request->input('login')),
            'mdp' => trim($request->input('mdp')),
            'adresse' => trim($request->input('adresse')),
            'cp' => trim($request->input('cp')),
            'ville' => trim($request->input('ville')),
            'dateEmbauche' => trim($request->input('dateEmbauche'))
        );
    }

    private function validerVisiteur($data, &$erreurs){
        if($data['id'] === '' || $data['nom'] === '' || $data['prenom'] === '' || $data['login'] === '' || $data['mdp'] === '' || $data['adresse'] === '' || $data['cp'] === '' || $data['ville'] === '' || $data['dateEmbauche'] === ''){
            $erreurs[] = 'Tous les champs visiteur sont obligatoires.';
            return false;
        }
        return true;
    }
}
