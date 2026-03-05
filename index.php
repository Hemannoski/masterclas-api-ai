<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WEB APP API AI</title>
</head>

<body>

    <h1>Discutez avec CHAT GPT</h1>
    
    
    <?php
    session_start();    

    /**
     * Appelle l'API Gemini de manière sécurisée
     */
    function callGemini($message) {
        // Récupération sécurisée de la clé via variable d'environnement
        $apiKey = getenv('GEMINI_API_KEY'); 
        
        if (!$apiKey) {
            return json_encode(["error" => "Clé API non configurée"]);
        }

        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

        $data = [
            "contents" => [
                ["parts" => [["text" => $message]]]
            ]
        ];

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        
        // Sécurité cURL : vérifier le certificat SSL
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

        $response = curl_exec($ch);
        $error = curl_error($ch);

        return $error ? json_encode(["error" => $error]) : $response;
    }

    // Traitement du formulaire
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["message"], $_POST["ok"])) {
        
        // 1. Nettoyage basique de l'entrée
        $message = trim(strip_tags($_POST["message"]));

        if (!empty($message)) {
            $response = callGemini($message);
            $result = json_decode($response, true);

            if (isset($result["candidates"][0]["content"]["parts"][0]["text"])) {
                $aiText = $result["candidates"][0]["content"]["parts"][0]["text"];
                
                // 2. Protection XSS : On échappe les caractères HTML avant l'affichage
                echo "<h3>Réponse :</h3>";
                echo "<div style='white-space: pre-wrap;'>" . htmlspecialchars($aiText, ENT_QUOTES, 'UTF-8') . "</div>";
            } else {
                echo "Erreur lors de l'appel à l'API.";
            }
        }
    }
?>

<!-- Formulaire simple -->
<form method="post">
    <textarea name="message" placeholder="Posez votre question..."></textarea><br>
    <button type="submit" name="ok">Envoyer</button>
</form>


</body>

</html>