<?php
header('Content-Type: application/json; charset=utf-8');

// charger les variable depuis " chut cest un secret " 
function loadEnv($path = '.env') {
    if (!file_exists($path)) {
        error_log("Erreur: Fichier .env introuvable");
        return [];
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $env = [];

    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $env[trim($key)] = trim($value);
        }
    }

    return $env;
}

$env = loadEnv('.env');

$mailgun_domain    = $env['MAILGUN_DOMAIN']  ?? '';
$mailgun_api_key   = $env['MAILGUN_API_KEY'] ?? '';
$mailgun_region    = $env['MAILGUN_REGION']  ?? 'api.mailgun.net';
$email_destinataire = $env['EMAIL_DEST']     ?? '';

if (empty($mailgun_domain) || empty($mailgun_api_key) || empty($email_destinataire)) {
    echo json_encode(['success' => false, 'message' => 'Configuration manquante. Créez le fichier .env']);
    exit;
}

// petit honey pot anti spam 
if (!empty($_POST['honeypot'])) {
    error_log("Bot détecté - Honeypot rempli");
    echo json_encode(['success' => false, 'message' => 'Requête invalide']);
    exit;
}

//post
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// recup et nettoyage 
$prenom      = htmlspecialchars(trim($_POST['prenom']      ?? ''), ENT_QUOTES, 'UTF-8');
$nom         = htmlspecialchars(trim($_POST['nom']         ?? ''), ENT_QUOTES, 'UTF-8');
$email       = filter_var(trim($_POST['email']             ?? ''), FILTER_SANITIZE_EMAIL);
$type_projet = htmlspecialchars(trim($_POST['type_projet'] ?? ''), ENT_QUOTES, 'UTF-8');
$description = htmlspecialchars(trim($_POST['description'] ?? ''), ENT_QUOTES, 'UTF-8');

//validation serveur 
$erreurs = [];

// prénom 2-30 caractères alphabétiques 
if (
    strlen($prenom) < 2 ||
    strlen($prenom) > 30 ||
    !preg_match('/^[A-Za-zÀ-ÖØ-öø-ÿ\s\-\']+$/u', $prenom)
) {
    $erreurs[] = "Prénom invalide";
}

// nom  2-40 caractères alphabétiques 
if (
    strlen($nom) < 2 ||
    strlen($nom) > 40 ||
    !preg_match('/^[A-Za-zÀ-ÖØ-öø-ÿ\s\-\']+$/u', $nom)
) {
    $erreurs[] = "Nom invalide";
}

// email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = "Email invalide";
}

// type de projet : valeurs autorisé ,liste blanche
$types_valides = [
    'Site vitrine — Formule Essentiel (590€ + 49€/mois)',
    'Site vitrine — Formule Pro (990€ + 89€/mois)',
    'E-commerce — Formule Business (1490€ + 149€/mois)',
    'Intervention ponctuelle',
    'Autre / Je ne sais pas encore',
];
if (empty($type_projet) || !in_array($type_projet, $types_valides)) {
    $erreurs[] = "Type de projet invalide";
}

// description  20 à 1000 caractères
if (strlen($description) < 20 || strlen($description) > 1000) {
    $erreurs[] = "Description invalide (entre 20 et 1000 caractères)";
}

// si erreurs = retourner
if (!empty($erreurs)) {
    echo json_encode([
        'success' => false,
        'message' => 'Données invalides : ' . implode(', ', $erreurs)
    ]);
    exit;
}

// cretaion du beau message par email 
$sujet = "🚀 Nouveau projet ZCODE : {$type_projet} — {$prenom} {$nom}";

$message_html = "
<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #1a73e8 0%, #185FA5 100%); color: white; padding: 30px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 22px; font-weight: 600; }
        .content { padding: 30px 20px; background: #fafafa; }
        .field { margin: 15px 0; padding: 15px; background: white; border-radius: 8px; border-left: 4px solid #1a73e8; }
        .label { font-weight: 600; color: #1a73e8; display: block; margin-bottom: 5px; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
        .value { color: #333; font-size: 15px; line-height: 1.6; }
        .footer { background: #0d1117; color: #8b949e; text-align: center; padding: 20px; font-size: 12px; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h1>🚀 Nouvelle demande de projet</h1>
            <p style='margin:8px 0 0;opacity:0.85;font-size:14px'>Z Code Digital Solutions</p>
        </div>
        <div class='content'>
            <div class='field'>
                <span class='label'>👤 Client</span>
                <div class='value'>{$prenom} {$nom}</div>
            </div>
            <div class='field'>
                <span class='label'>📧 Email</span>
                <div class='value'><a href='mailto:{$email}' style='color:#1a73e8;text-decoration:none'>{$email}</a></div>
            </div>
            <div class='field'>
                <span class='label'>💼 Type de projet</span>
                <div class='value'>{$type_projet}</div>
            </div>
            <div class='field'>
                <span class='label'>📝 Description</span>
                <div class='value'>" . nl2br($description) . "</div>
            </div>
        </div>
        <div class='footer'>
            <p>Email envoyé automatiquement depuis zcode-digital-solutions.fr</p>
            <p style='margin:4px 0 0'>© " . date('Y') . " Z Code Digital Solutions — Lylia</p>
        </div>
    </div>
</body>
</html>
";

$message_texte = "
🚀 NOUVELLE DEMANDE DE PROJET ZCODE

CLIENT
Nom : {$prenom} {$nom}
Email : {$email}

PROJET
Type : {$type_projet}

DESCRIPTION
{$description}

---
Envoyé depuis zcode-digital-solutions.fr
";

// anvoie via api
$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL            => "https://{$mailgun_region}/v3/{$mailgun_domain}/messages",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_USERPWD        => "api:{$mailgun_api_key}",
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => [
        'from'     => "ZCODE Contact <mailgun@{$mailgun_domain}>",
        'to'       => $email_destinataire,
        'subject'  => $sujet,
        'html'     => $message_html,
        'text'     => $message_texte,
        'h:Reply-To' => $email
    ]
]);

$response  = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);
curl_close($ch);

// reponse si ok 
if ($http_code === 200) {
    error_log("Email envoyé avec succès pour : {$email}");
    echo json_encode([
        'success' => true,
        'message' => 'Votre message a été envoyé avec succès ! Je vous répondrai sous 24 heures maximum.'
    ]);
} else {
    error_log("Erreur Mailgun (HTTP {$http_code}) : {$curl_error} — Response: {$response}");
    echo json_encode([
        'success' => false,
        'message' => 'Une erreur est survenue lors de l\'envoi. Contactez-moi directement par email.'
    ]);
}