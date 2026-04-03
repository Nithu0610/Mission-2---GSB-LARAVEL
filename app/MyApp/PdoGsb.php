<?php
namespace App\MyApp;
use PDO;
use Illuminate\Support\Facades\Config;
class PdoGsb{
        private static $serveur;
        private static $bdd;
        private static $user;
        private static $mdp;
        private  $monPdo;
	
/**
 * crée l'instance de PDO qui sera sollicitée
 * pour toutes les méthodes de la classe
 */				
	public function __construct(){
        
        self::$serveur='mysql:host=' . Config::get('database.connections.mysql.host');
        self::$bdd='dbname=' . Config::get('database.connections.mysql.database');
        self::$user=Config::get('database.connections.mysql.username') ;
        self::$mdp=Config::get('database.connections.mysql.password');	  
        $this->monPdo = new PDO(self::$serveur.';'.self::$bdd, self::$user, self::$mdp); 
		$reqPrepare = $this->monPdo->prepare("SET CHARACTER SET utf8");
		$reqPrepare->execute();
	}
	public function _destruct(){
		$this->monPdo =null;
	}
	

/**
 * Retourne les informations d'un visiteur
 
 * @param $login 
 * @param $mdp
 * @return l'id, le nom et le prénom sous la forme d'un tableau associatif 
*/
	public function getInfosVisiteur($login, $mdp){
		$req = "select visiteur.id as id, visiteur.nom as nom, visiteur.prenom as prenom from visiteur 
        where visiteur.login = :login and visiteur.mdp = :mdp";
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute(array(
			':login' => $login,
			':mdp' => $mdp
		));
		return $reqPrepare->fetch();
	}
	public function getInfosGestionnaire($login, $mdp){
		$req = "select gestionnaire.id as id, gestionnaire.nom as nom, gestionnaire.prenom as prenom from gestionnaire
        where gestionnaire.login = :login and gestionnaire.mdp = :mdp";
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute(array(
			':login' => $login,
			':mdp' => $mdp
		));
		return $reqPrepare->fetch();
	}
	public function authentifierGestionnaire($login, $mdp){
		$loginAttendu = 'gestion';
		$mdpAttendu = '7K5t3';
		if($login !== $loginAttendu || $mdp !== $mdpAttendu){
			return null;
		}
		return array(
			'id' => 'g001',
			'nom' => 'Gestionnaire',
			'prenom' => 'GSB'
		);
	}



/**
 * Retourne sous forme d'un tableau associatif toutes les lignes de frais au forfait
 * concernées par les deux arguments
 
 * @param $idVisiteur 
 * @param $mois sous la forme aaaamm
 * @return l'id, le libelle et la quantité sous la forme d'un tableau associatif 
*/
	public function getLesFraisForfait($idVisiteur, $mois){
		$req = "select fraisforfait.id as idfrais, fraisforfait.libelle as libelle, 
		lignefraisforfait.quantite as quantite from lignefraisforfait inner join fraisforfait 
		on fraisforfait.id = lignefraisforfait.idfraisforfait
		where lignefraisforfait.idvisiteur = :idVisiteur and lignefraisforfait.mois = :mois 
		order by lignefraisforfait.idfraisforfait";	
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute(array(
			':idVisiteur' => $idVisiteur,
			':mois' => $mois
		));
		return $reqPrepare->fetchAll(); 
	}
/**
 * Retourne tous les id de la table FraisForfait
 
 * @return un tableau associatif 
*/
	public function getLesIdFrais(){
		$req = "select fraisforfait.id as idfrais from fraisforfait order by fraisforfait.id";
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute();
		return $reqPrepare->fetchAll();
	}
/**
 * Met à jour la table ligneFraisForfait
 
 * Met à jour la table ligneFraisForfait pour un visiteur et
 * un mois donné en enregistrant les nouveaux montants
 
 * @param $idVisiteur 
 * @param $mois sous la forme aaaamm
 * @param $lesFrais tableau associatif de clé idFrais et de valeur la quantité pour ce frais
 * @return un tableau associatif 
*/
	public function majFraisForfait($idVisiteur, $mois, $lesFrais){
		$lesCles = array_keys($lesFrais);
		$req = "update lignefraisforfait set lignefraisforfait.quantite = :quantite
		where lignefraisforfait.idvisiteur = :idVisiteur and lignefraisforfait.mois = :mois
		and lignefraisforfait.idfraisforfait = :idFrais";
		$reqPrepare = $this->monPdo->prepare($req);
		foreach($lesCles as $unIdFrais){
			$qte = $lesFrais[$unIdFrais];
			$reqPrepare->execute(array(
				':quantite' => $qte,
				':idVisiteur' => $idVisiteur,
				':mois' => $mois,
				':idFrais' => $unIdFrais
			));
		}
		
	}

/**
 * Teste si un visiteur possède une fiche de frais pour le mois passé en argument
 
 * @param $idVisiteur 
 * @param $mois sous la forme aaaamm
 * @return vrai ou faux 
*/	
	public function estPremierFraisMois($idVisiteur,$mois)
	{
		$ok = false;
		$req = "select count(*) as nblignesfrais from fichefrais 
		where fichefrais.mois = :mois and fichefrais.idvisiteur = :idVisiteur";
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute(array(
			':mois' => $mois,
			':idVisiteur' => $idVisiteur
		));
		$laLigne = $reqPrepare->fetch();
		if($laLigne['nblignesfrais'] == 0){
			$ok = true;
		}
		return $ok;
	}
/**
 * Retourne le dernier mois en cours d'un visiteur
 
 * @param $idVisiteur 
 * @return le mois sous la forme aaaamm
*/	
	public function dernierMoisSaisi($idVisiteur){
		$req = "select max(mois) as dernierMois from fichefrais where fichefrais.idvisiteur = :idVisiteur";
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute(array(
			':idVisiteur' => $idVisiteur
		));
		$laLigne = $reqPrepare->fetch();
		$dernierMois = $laLigne['dernierMois'];
		return $dernierMois;
	}
	
/**
 * Crée une nouvelle fiche de frais et les lignes de frais au forfait pour un visiteur et un mois donnés
 
 * récupère le dernier mois en cours de traitement, met à 'CL' son champs idEtat, crée une nouvelle fiche de frais
 * avec un idEtat à 'CR' et crée les lignes de frais forfait de quantités nulles 
 * @param $idVisiteur 
 * @param $mois sous la forme aaaamm
*/
	public function creeNouvellesLignesFrais($idVisiteur,$mois){
		$dernierMois = $this->dernierMoisSaisi($idVisiteur);
		$laDerniereFiche = $this->getLesInfosFicheFrais($idVisiteur,$dernierMois);
		if($laDerniereFiche['idEtat']=='CR'){
				$this->majEtatFicheFrais($idVisiteur, $dernierMois,'CL');
				
		}
		$req = "insert into fichefrais(idvisiteur,mois,nbJustificatifs,montantValide,dateModif,idEtat) 
		values(:idVisiteur,:mois,0,0,now(),'CR')";
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute(array(
			':idVisiteur' => $idVisiteur,
			':mois' => $mois
		));
		$lesIdFrais = $this->getLesIdFrais();
		$reqLigne = "insert into lignefraisforfait(idvisiteur,mois,idFraisForfait,quantite) 
		values(:idVisiteur,:mois,:idFrais,0)";
		$reqPrepareLigne = $this->monPdo->prepare($reqLigne);
		foreach($lesIdFrais as $uneLigneIdFrais){
			$unIdFrais = $uneLigneIdFrais['idfrais'];
			$reqPrepareLigne->execute(array(
				':idVisiteur' => $idVisiteur,
				':mois' => $mois,
				':idFrais' => $unIdFrais
			));
		 }
	}


/**
 * Retourne les mois pour lesquel un visiteur a une fiche de frais   
 
 * @param $idVisiteur 
 * @return un tableau associatif de clé un mois -aaaamm- et de valeurs l'année et le mois correspondant 
*/
	public function getLesMoisDisponibles($idVisiteur){
		$req = "select fichefrais.mois as mois from  fichefrais where fichefrais.idvisiteur = :idVisiteur 
		order by fichefrais.mois desc ";
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute(array(
			':idVisiteur' => $idVisiteur
		));
		$lesMois =array();
		$laLigne = $reqPrepare->fetch();
		while($laLigne != null)	{
			$mois = $laLigne['mois'];
			$numAnnee =substr( $mois,0,4);
			$numMois =substr( $mois,4,2);
			$lesMois["$mois"]=array(
		     "mois"=>"$mois",
		    "numAnnee"  => "$numAnnee",
			"numMois"  => "$numMois"
             );
			$laLigne = $reqPrepare->fetch(); 		
		}
		return $lesMois;
	}
/**
 * Retourne les informations d'une fiche de frais d'un visiteur pour un mois donné
 
 * @param $idVisiteur 
 * @param $mois sous la forme aaaamm
 * @return un tableau avec des champs de jointure entre une fiche de frais et la ligne d'état 
*/	
	public function getLesInfosFicheFrais($idVisiteur,$mois){
		$req = "select fichefrais.idEtat as idEtat, fichefrais.dateModif as dateModif, fichefrais.nbJustificatifs as nbJustificatifs, 
			fichefrais.montantValide as montantValide, etat.libelle as libEtat from  fichefrais inner join etat on fichefrais.idEtat = etat.id 
			where fichefrais.idvisiteur = :idVisiteur and fichefrais.mois = :mois";
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute(array(
			':idVisiteur' => $idVisiteur,
			':mois' => $mois
		));
		return $reqPrepare->fetch();
	}
/**
 * Modifie l'état et la date de modification d'une fiche de frais
 
 * Modifie le champ idEtat et met la date de modif à aujourd'hui
 * @param $idVisiteur 
 * @param $mois sous la forme aaaamm
 */
 
	public function majEtatFicheFrais($idVisiteur,$mois,$etat){
		$req = "update ficheFrais set idEtat = :etat, dateModif = now() 
		where fichefrais.idvisiteur = :idVisiteur and fichefrais.mois = :mois";
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute(array(
			':idVisiteur' => $idVisiteur,
			':mois' => $mois,
			':etat' => $etat
		));
	}

	public function getFraisVisiteurParAnnee($idVisiteur, $annee){
		$req = "select fichefrais.mois as mois, fichefrais.montantValide as montantValide, fichefrais.nbJustificatifs as nbJustificatifs, 
		fichefrais.dateModif as dateModif, etat.libelle as libEtat from fichefrais 
		inner join etat on fichefrais.idEtat = etat.id 
		where fichefrais.idVisiteur = :idVisiteur and fichefrais.mois like :annee 
		order by fichefrais.mois";
		$reqPrepare = $this->monPdo->prepare($req);                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           
		$reqPrepare->execute(array(
			':idVisiteur' => $idVisiteur,
			':annee' => $annee . '%'
		));
		return $reqPrepare->fetchAll();
	}

	public function getFraisForfaitParMoisVisiteur($idVisiteur, $mois){
		$req = "select fraisforfait.id as idFrais, fraisforfait.libelle as libelle, lignefraisforfait.quantite as quantite, 
		fraisforfait.montant as montant, (lignefraisforfait.quantite * fraisforfait.montant) as total 
		from lignefraisforfait inner join fraisforfait 
		on fraisforfait.id = lignefraisforfait.idFraisForfait 
		where lignefraisforfait.idVisiteur = :idVisiteur and lignefraisforfait.mois = :mois 
		order by lignefraisforfait.idFraisForfait";
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute(array(
			':idVisiteur' => $idVisiteur,
			':mois' => $mois
		));
		return $reqPrepare->fetchAll();
	}

	public function getMontantsParMoisEtVisiteurPourType($idFraisForfait){
		$req = "select visiteur.id as idVisiteur, visiteur.nom as nom, visiteur.prenom as prenom, 
		lignefraisforfait.mois as mois, lignefraisforfait.quantite as quantite, fraisforfait.libelle as libelle, 
		fraisforfait.montant as montant, (lignefraisforfait.quantite * fraisforfait.montant) as total 
		from lignefraisforfait 
		inner join visiteur on visiteur.id = lignefraisforfait.idVisiteur 
		inner join fraisforfait on fraisforfait.id = lignefraisforfait.idFraisForfait 
		where lignefraisforfait.idFraisForfait = :idFraisForfait 
		order by lignefraisforfait.mois desc, visiteur.nom";
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute(array(
			':idFraisForfait' => $idFraisForfait
		));
		return $reqPrepare->fetchAll();
	}

	public function getVisiteurs(){
		$req = "select visiteur.id as id, visiteur.nom as nom, visiteur.prenom as prenom from visiteur order by visiteur.nom, visiteur.prenom";
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute();
		return $reqPrepare->fetchAll();
	}

	public function getAnneesDisponibles(){
		$req = "select distinct substring(fichefrais.mois, 1, 4) as annee from fichefrais order by annee desc";
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute();
		return $reqPrepare->fetchAll();
	}

	public function getMoisDisponiblesTous(){
		$req = "select distinct fichefrais.mois as mois from fichefrais order by fichefrais.mois desc";
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute();
		$lesMois = array();
		$laLigne = $reqPrepare->fetch();
		while($laLigne != null){
			$mois = $laLigne['mois'];
			$numAnnee = substr($mois, 0, 4);
			$numMois = substr($mois, 4, 2);
			$lesMois[] = array(
				'mois' => $mois,
				'numAnnee' => $numAnnee,
				'numMois' => $numMois
			);
			$laLigne = $reqPrepare->fetch();
		}
		return $lesMois;
	}

	public function getTypesFraisForfait(){
		$req = "select fraisforfait.id as id, fraisforfait.libelle as libelle from fraisforfait order by fraisforfait.id";
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute();
		return $reqPrepare->fetchAll();
	}

	public function getVisiteurById($idVisiteur){
		// Recuperer un visiteur pour pre-remplir un formulaire.
		$req = "select visiteur.id as id, visiteur.nom as nom, visiteur.prenom as prenom, visiteur.login as login, 
		visiteur.mdp as mdp, visiteur.adresse as adresse, visiteur.cp as cp, visiteur.ville as ville, visiteur.dateEmbauche as dateEmbauche 
		from visiteur where visiteur.id = :idVisiteur";
		$reqPrepare = $this->monPdo->prepare($req);
		$reqPrepare->execute(array(
			':idVisiteur' => $idVisiteur
		));
		return $reqPrepare->fetch();
	}

	public function ajouterVisiteur($data){
		// Insertion complete d un visiteur.
		$req = "insert into visiteur(id, nom, prenom, login, mdp, adresse, cp, ville, dateEmbauche)
		values(:id, :nom, :prenom, :login, :mdp, :adresse, :cp, :ville, :dateEmbauche)";
		$reqPrepare = $this->monPdo->prepare($req);
		return $reqPrepare->execute(array(
			':id' => $data['id'],
			':nom' => $data['nom'],
			':prenom' => $data['prenom'],
			':login' => $data['login'],
			':mdp' => $data['mdp'],
			':adresse' => $data['adresse'],
			':cp' => $data['cp'],
			':ville' => $data['ville'],
			':dateEmbauche' => $data['dateEmbauche']
		));
	}

	public function modifierVisiteur($idVisiteur, $data){
		// Mise a jour d un visiteur existant.
		$req = "update visiteur set nom = :nom, prenom = :prenom, login = :login, mdp = :mdp, 
		adresse = :adresse, cp = :cp, ville = :ville, dateEmbauche = :dateEmbauche 
		where id = :id";
		$reqPrepare = $this->monPdo->prepare($req);
		return $reqPrepare->execute(array(
			':nom' => $data['nom'],
			':prenom' => $data['prenom'],
			':login' => $data['login'],
			':mdp' => $data['mdp'],
			':adresse' => $data['adresse'],
			':cp' => $data['cp'],
			':ville' => $data['ville'],
			':dateEmbauche' => $data['dateEmbauche'],
			':id' => $idVisiteur
		));
	}





}
