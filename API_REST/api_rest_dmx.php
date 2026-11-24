<?php
// La réponse de l'API REST sera au format JSON

include_once "authentification_par_token.php";
authentification_par_token();


header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
//? header("Access-Control-Max-Age: 86400"); // Cache préflight

$type_requete = $_SERVER["REQUEST_METHOD"];


if($type_requete == "POST" || $type_requete == "PUT")
{	 
	$donneesRecues_json=file_get_contents("php://input");
	$donnees=json_decode($donneesRecues_json,true);
	// On vérifie que toutes les données attendues sont présentes :
	if(!isset($donnees["adresseip"])) {
		echo '{"etat":"erreur","description":"Le champ adresseip n\'a pas été fourni dans les données json. Il doit contenir l\'adresse IP de l\'ENTTEC "}'; 
        http_response_code(400);
		die();
	}
	if(!isset($donnees["univers"])) {
		echo '{"etat":"erreur","description":"Le champ univers n\'a pas été fourni dans les données json. Il doit contenir la valeur de l\'univers."}'; 
        http_response_code(400);
		die();
	}
	if(!isset($donnees["canal"])) {
		echo '{"etat":"erreur","description":"Le champ canal n\'a pas été fourni dans les données json. Il doit contenir le numéro du canal de départ."}'; 
        http_response_code(400);
		die();
	}
	if(!isset($donnees["valeur"])) { 
		echo '{"etat":"erreur","description":"Le champ valeur n\'a pas été fourni dans les données json. Il doit contenir les données à envoyer en hexadécimal."}'; 
        http_response_code(400);
		die();
	}
	
	$sock = socket_create (AF_INET, SOCK_DGRAM, 0 );//
    if($sock!=null)
    {   
		//echo '<p>Creation de la socket : OK</p>';
		$trameEnttec=array();
		$trameEnttec[0]=0x41;$trameEnttec[1]=0x72;$trameEnttec[2]=0x74;$trameEnttec[3]=0x2d;
		$trameEnttec[4]=0x4e;$trameEnttec[5]=0x65;$trameEnttec[6]=0x74;$trameEnttec[7]=0x00;
		$trameEnttec[8]=0x00;$trameEnttec[9]=0x50;$trameEnttec[10]=0x00;$trameEnttec[11]=0x0e;
		$trameEnttec[12]=0x00;$trameEnttec[13]=0x00;
		$trameEnttec[14]=$donnees['univers']; //univers
		$trameEnttec[15]=0x00;$trameEnttec[16]=0x02;$trameEnttec[17]=0x00;
		for($i=18;$i<530;$i++) $trameEnttec[$i]=0;
		
		$adDMX=$donnees['canal'];

		$trameEnttec[18+$adDMX-1]=hexdec(substr($donnees['valeur'],0,2));
		$trameEnttec[19+$adDMX-1]=hexdec(substr($donnees['valeur'],2,2));
		$trameEnttec[20+$adDMX-1]=hexdec(substr($donnees['valeur'],4,2));
		$trameEnttec[21+$adDMX-1]=hexdec(substr($donnees['valeur'],6,2));
		$trameEnttec[22+$adDMX-1]=hexdec(substr($donnees['valeur'],8,2));
		$trameEnttec[23+$adDMX-1]=hexdec(substr($donnees['valeur'],10,2));
		$trameEnttec[24+$adDMX-1]=hexdec(substr($donnees['valeur'],12,2));
		$trameEnttec[25+$adDMX-1]=hexdec(substr($donnees['valeur'],14,2));
		$trameEnttec[26+$adDMX-1]=hexdec(substr($donnees['valeur'],16,2));
		$trameEnttec[27+$adDMX-1]=hexdec(substr($donnees['valeur'],18,2));
		
		$chaine='';
		foreach($trameEnttec as $valeur) {
			$chaine.= chr($valeur);
		}

		//echo '<p>Message a envoyé : '.$donnees['valeur'].'</p>';
		//echo '<p>Longueur du message a envoyé : '.strlen($donnees['valeur']).'</p>';
		//echo '<p>'.$chaine.'</p>';
		$nbOctetsEmis = socket_sendto($sock, $chaine, strlen($chaine), 0, $donnees["adresseip"], 6454);
		//$nbOctetsEmis = socket_sendto($sock, $chaine, strlen($chaine), 0, "192.168.1.36", 6454);
        //echo '<p>nombre d octets emis : '.$nbOctetsEmis.'</p>';
		echo '{"etat":"ok"}';
        //fclose($sock);
    }
	else {
        http_response_code(404);
		echo '{"etat":"erreur","description":"Erreur lors de la création de la socket."}';
	}
}
else {
    http_response_code(400);
	echo '{"etat":"erreur","description":"La méthode ' . $type_requete . ' n\'est pas supportée."}';
}
?>