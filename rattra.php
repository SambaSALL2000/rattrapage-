<?php
header('Content-Type: application/json');

$corps   = file_get_contents('php://input');
$donnees = json_decode($corps, true);

if ($donnees === null) {
    echo json_encode(['succes' => false, 'message' => 'Données invalides.']);
    exit;
}

$numero      = isset($donnees['numero'])      ? htmlspecialchars(trim($donnees['numero']))      : '';
$client      = isset($donnees['client'])      ? htmlspecialchars(trim($donnees['client']))      : '';
$telephone   = isset($donnees['telephone'])   ? htmlspecialchars(trim($donnees['telephone']))   : '';
$description = isset($donnees['description']) ? htmlspecialchars(trim($donnees['description'])) : '';
$statut      = isset($donnees['statut'])      ? htmlspecialchars(trim($donnees['statut']))      : '';

$erreurs = [];
if (empty($numero))      $erreurs[] = 'Numéro obligatoire.';
if (empty($client))      $erreurs[] = 'Client obligatoire.';
if (empty($telephone))   $erreurs[] = 'Téléphone obligatoire.';
if (empty($description)) $erreurs[] = 'Description obligatoire.';

$statutsValides = ['En attente', 'En cours', 'Livré'];
if (!in_array($statut, $statutsValides)) $erreurs[] = 'Statut invalide.';

if (!empty($erreurs)) {
    echo json_encode(['succes' => false, 'message' => implode(' ', $erreurs)]);
    exit;
}

$fichier = 'colis.json';

if (file_exists($fichier)) {
    $tousColis = json_decode(file_get_contents($fichier), true);
    if (!is_array($tousColis)) $tousColis = [];
} else {
    $tousColis = [];
}

foreach ($tousColis as $c) {
    if (strtolower($c['numero']) === strtolower($numero)) {
        echo json_encode(['succes' => false, 'message' => 'Ce numéro de suivi existe déjà !']);
        exit;
    }
}

$nouveauColis = [
    'id'          => count($tousColis) + 1,
    'numero'      => $numero,
    'client'      => $client,
    'telephone'   => $telephone,
    'description' => $description,
    'statut'      => $statut,
    'date'        => date('d/m/Y H:i')
];

$tousColis[] = $nouveauColis;
file_put_contents($fichier, json_encode($tousColis, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode([
    'succes'  => true,
    'message' => 'Colis enregistré avec succès !',
    'numero'  => $numero
]);
?>
