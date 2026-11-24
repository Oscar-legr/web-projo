<?php

/**************************************************************************************************
 * GESTION DE L'AUTHENTIFICATION PAR TOKEN
 * 
 * La requete pour obtenir un token est la suivante :
 *      POST url_api_rest.php?token 
 *          {"nom" : "le_nom_de_l_utilisateur"} 
 * 
 * -> La réponse est 
 *      {"token" : "le_token"}     
 *              si tout va bien
 *      {"erreur" : "Le format du corps du message n'est pas correct."} 
 *              si le format du corps de la requête ne contient pas le champs nom
 *      {"erreur" : "Cet utilisateur existe déjà"} si l'utilisateur est déjà crée
 *              si l'utilisateur existe déjà
 * 
 * Pour accéder aux services de l'API REST, il faut ensuite renseigner le champ d'entête
 *      Authorization : Bearer le_token
 * 
 * 
 * **************************************************************************/


function authentification_par_token()
{
    header('Content-Type: application/json');
    $type_requete = $_SERVER["REQUEST_METHOD"];

    // S'il s'agit d'une requete demandant un token
    if($type_requete == "GET" && isset($_GET["token"]))  // Pour récupérer le token d'un identifiant connu
    {
        $autorise = false;
        $json_tokens = file_get_contents(".tokens.json");
        $les_tokens = json_decode($json_tokens, true);
        foreach($les_tokens as $un_token)
        {
            if($un_token["nom"] == $_GET["token"])
            {	
                http_response_code(401);
                echo json_encode(['token' => $un_token["token"]]);
                exit;
            }
        }
        http_response_code(401);
        echo json_encode(['erreur' => 'L\'utilisateur n\'existe pas.']);
        exit;
    }

    if($type_requete == "POST" && isset($_GET["token"]))  // Pour récupérer le token d'un identifiant connu
    {
        $autorise = false;
        $donnees_json = file_get_contents("php://input");
        $donnees = json_decode($donnees_json, true);
        if(isset($donnees["nom"])) // si le "nom" est bien passé dans le corps du message
        {
            // On vérifie que le nom ne soit pas déjà utilisé par un autre utilisateur.
            $json_tokens = file_get_contents(".tokens.json");
            if($json_tokens == false) $json_tokens = ""; //  si le fichier n'existe pas, on crée un tableau vide
            $les_tokens = json_decode($json_tokens, true);
            if($les_tokens == null) $les_tokens = [];  
            $est_utilise = false;
            foreach($les_tokens as $un_token)
            {
                if($un_token["nom"] == $donnees["nom"])
                {
                    $est_utilise = true;
                }
            }
            if ($est_utilise == true)
            {
                http_response_code(401);
                echo json_encode(['erreur' => 'Cet utilisateur existe déjà.']);
                exit;			
            }
            // Création d'un nouveau token
            $bytes = random_bytes(32); // 64 bytes = 512 bits
            // Convert to hexadecimal string (128 characters long)
            $token =  bin2hex($bytes);
            // Ajout du nouvel utilisateur
            $les_tokens[] = ['nom' =>  $donnees["nom"], 'token' => $token];
            // Enregistrement dans le fichier des tokens
            file_put_contents(".tokens.json", json_encode($les_tokens));
            http_response_code(200);
            // Envoi du nouveau token en réponse
            echo json_encode(['token' => $token]);
            exit;
        }
        http_response_code(401);
        echo json_encode(['erreur' => 'Le format du corps du message n\'est pas correct.']);
        exit;			
    }

    // 1. Lecture du champ Authorization de l'entête HTTP. Cela nécessite l'ajout de la ligne suivante dans le fichier .htaccess : SetEnvIf Authorization "(.*)" HTTP_AUTHORIZATION=$1
    $authorization = $_SERVER['HTTP_AUTHORIZATION'];

    // 2. Extraire le token de "Bearer <token>"
    $token = '';
    if (preg_match('/Bearer\s(\S+)/', $authorization, $matches)) {
        $token = $matches[1];
    }

    // 3. Valider le token : On récupère la liste de tous les token dans le fichier .tokens.json et on regarde si le token reçu est dans catte liste
    $autorise = false;
    $json_tokens = file_get_contents(".tokens.json");
    $les_tokens = json_decode($json_tokens, true);
    foreach($les_tokens as $un_token)
    {
        if($un_token["token"] == $token)
        {	
            $autorise = true;
        }
    }
    if($autorise == false)
    {
        http_response_code(401);
        echo json_encode(['erreur' => 'Non autorisé: Le token est manquant ou incorrect']);
        exit;
    }
}

/************* Fin de la gestion du token ******************/
