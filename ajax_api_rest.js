async function EnvoyerAPIREST()
{
    // Vérifier si les 4 éléments HTML existent et mettre une valeur par défaut
    var input_trame_dmx = "7F7F7F7F7F";
    if(document.getElementById("input_trame_dmx") != null)
        input_trame_dmx = document.getElementById("input_trame_dmx").value;

    var input_adresseip = "172.20.21.184";
    console.log("INPUT ADRESSE IP : " + document.getElementById("input_adresseip"));
    if(document.getElementById("input_adresseip") != null)
        input_adresseip = document.getElementById("input_adresseip").value;

    var input_univers = "14";
    if(document.getElementById("input_univers") != null)
        input_univers = document.getElementById("input_univers").value;

    var input_canal = "1";
    if(document.getElementById("input_canal") != null)
        input_canal = document.getElementById("input_canal").value;



    // Préparation des informations à envoyer à l'API REST : 1) l'URL de l'API REST (url_api_rest), 2) la méthode HTTP (methode), 3) les données à envoyer (donnees)
    var url_api_rest = "/M02SW/API_REST/api_rest_dmx.php";
    var methode = "PUT";
    var entete =  { 'Authorization': 'Bearer 8430a8314ab415f22739671589ce8c859d0f61d11dfe2abe650baf49e09f194c', 'Content-Type': 'application/json'};
    var donnees = { univers: input_univers, adresseip: input_adresseip, canal:input_canal, valeur: input_trame_dmx };
 
    // Création de l'objet Request contenant toutes les 3 informations précédentes
    const request = new Request(url_api_rest, { method: methode, headers: entete, body: JSON.stringify(donnees)});

    // Envoi de la requête avec la fonction fetch() et récupèration de l'entête de la réponse
    const entete_reponse_http = await fetch(request);
    // console.log("HTTP " + entete_reponse_http.status + " " + entete_reponse_http.statusText);
    // Récupèration du corps de la réponse au format JSON
    const corps_reponse_http = await entete_reponse_http.json();
    // console.log(corps_reponse_http);
   
}

function TrameValide()
{
    var input_trame_dmx = document.getElementById("input_trame_dmx").value;
    if(input_trame_dmx.length % 2 == 0)
    {
        document.getElementById("span_longueur").className = "vert";
    }
    else
    {
        document.getElementById("span_longueur").className = "rouge";
    }




    var queDeLHexa = true;

    for(var i = 0; i < input_trame_dmx.length; i++)
    {
        if(!((input_trame_dmx[i] >= '0' && input_trame_dmx[i] <= '9') ||
             (input_trame_dmx[i] >= 'A' && input_trame_dmx[i] <= 'F')))
        {
            queDeLHexa = false;
        }
    }

    if(queDeLHexa == true)
    {
        document.getElementById("span_hexa").className = "vert";
    }
    else
    {
        document.getElementById("span_hexa").className = "rouge";
    }
}

function ChangerInputTrameDMX() 
{
    var range_canal1 = document.getElementById("range_canal1").value;
    var range_canal1_hexa = Number(range_canal1).toString(16).toUpperCase().padStart(2,'0');
    document.getElementById("input_trame_dmx").value = range_canal1_hexa;

    var range_canal2 = document.getElementById("range_canal2").value;
    var range_canal2_hexa = Number(range_canal2).toString(16).toUpperCase().padStart(2,'0');
    document.getElementById("input_trame_dmx").value = range_canal2_hexa;

    var range_canal3 = document.getElementById("range_canal3").value;
    var range_canal3_hexa = Number(range_canal3).toString(16).toUpperCase().padStart(2,'0');
    document.getElementById("input_trame_dmx").value = range_canal3_hexa;

    var range_canal4 = document.getElementById("range_canal4").value;
    var range_canal4_hexa = Number(range_canal4).toString(16).toUpperCase().padStart(2,'0');
    document.getElementById("input_trame_dmx").value = range_canal4_hexa;

    var range_canal5 = document.getElementById("range_canal5").value;
    var range_canal5_hexa = Number(range_canal5).toString(16).toUpperCase().padStart(2,'0');
    document.getElementById("input_trame_dmx").value = range_canal5_hexa;

    document.getElementById("input_trame_dmx").value = range_canal1_hexa + range_canal2_hexa + range_canal3_hexa + range_canal4_hexa + range_canal5_hexa;
}

function FullOn{
    document.getElementById("range_canal1").value = 255;
    document.getElementById("range_canal2").value = 255;
    document.getElementById("range_canal3").value = 255;
    document.getElementById("range_canal4").value = 255;
    document.getElementById("range_canal5").value = 255;
}

function FullOff{
    document.getElementById("range_canal1").value = 0;
    document.getElementById("range_canal2").value = 0;
    document.getElementById("range_canal3").value = 0;
    document.getElementById("range_canal4").value = 0;
    document.getElementById("range_canal5").value = 0;
}

function TrameValide(){

    var trame = documentgetElementbyId("input_trame_DMX").value;
        if(trame.length %2==0)
        {
            document.getElementbyId("span_longeur").className="vert";
        }
        else{
                document.getElementbyId("span_longeur").className="rouge"
            }



}
