<?php
// Logique de traitement du formulaire
$message_envoye = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération sécurisée des données
    $nom = htmlspecialchars($_POST['nom'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');

    // Simulation d'envoi (Ici tu pourrais ajouter la fonction mail() ou une requête SQL)
    if (!empty($nom) && !empty($email) && !empty($message)) {
        $message_envoye = true;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactez-nous</title>
    <style>
        /* CSS Simple et Professionnel */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        h2 { color: #333; margin-bottom: 20px; }
        input, textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box; /* Évite que l'input dépasse */
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        button:hover { background-color: #0056b3; }
        .success-msg {
            color: #28a745;
            background: #d4edda;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .back-link {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>

<div class="container">
    <?php if ($message_envoye): ?>
        <div class="success-msg">
            <strong>Succès !</strong><br>
            Votre message a été envoyé.
        </div>
        <p>Merci <strong><?php echo $nom; ?></strong>, nous vous répondrons bientôt.</p>
        <a href="contact.php" class="back-link">Envoyer un autre message</a>

    <?php else: ?>
        <h2>Contactez-nous</h2>
        <form action="contact.php" method="POST">
            <input type="text" name="nom" placeholder="Votre Nom" required>
            <input type="email" name="email" placeholder="Votre Email" required>
            <textarea name="message" rows="5" placeholder="Votre Message" required></textarea>
            <button type="submit">Envoyer le message</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>