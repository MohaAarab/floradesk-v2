
<?php

session_start();

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/src/plantes.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}


$token = $_POST['csrf_token'] ?? '';

if (
    !is_string($token) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    http_response_code(403);
    exit("Requête non autorisée.");
}

// Validation
$id = filter_var(
    $_POST['id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($id === false || $id <= 0) {

    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Identifiant de plante invalide.'
    ];

    header("Location: index.php");
    exit;
}

// Suppression
$result = deletePlant($pdo, $id);

switch ($result) {

    case 'success':
        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'La plante a été supprimée avec succès.'
        ];
        break;

    case 'ordered':
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Impossible de supprimer cette plante : elle a déjà été commandée.'
        ];
        break;

    case 'not_found':
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Cette plante est introuvable.'
        ];
        break;

    case 'constraint':
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Impossible de supprimer cette plante : elle est liée à des données existantes.'
        ];
        break;

    default:
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Une erreur est survenue lors de la suppression.'
        ];
        break;
}

header("Location: index.php");
exit;
