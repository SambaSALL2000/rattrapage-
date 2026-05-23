<?php
$fichier = 'colis.json';

if (file_exists($fichier)) {
    $colis = json_decode(file_get_contents($fichier), true);
    if (!is_array($colis)) $colis = [];
} else {
    $colis = [];
}

$total   = count($colis);
$attente = count(array_filter($colis, fn($c) => $c['statut'] === 'En attente'));
$encours = count(array_filter($colis, fn($c) => $c['statut'] === 'En cours'));
$livre   = count(array_filter($colis, fn($c) => $c['statut'] === 'Livré'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des colis</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <nav>
    <div class="nav-logo">TransportExpress</div>
    <div class="nav-liens">
      <a href="index.html"> Ajouter un colis</a>
      <a href="liste.php" class="actif">Liste des colis</a>
    </div>
  </nav>

  <div class="page">

    <div class="en-tete" style="margin-bottom:1.5rem">
      <h1>Liste des colis</h1>
      <p>Tous les colis enregistrés dans le système.</p>
    </div>

    <div class="stats">
      <div class="stat-carte">
        <div class="nombre"><?= $total ?></div>
        <div class="label">Total colis</div>
      </div>
      <div class="stat-carte orange">
        <div class="nombre"><?= $attente ?></div>
        <div class="label">En attente</div>
      </div>
      <div class="stat-carte bleu">
        <div class="nombre"><?= $encours ?></div>
        <div class="label">En cours</div>
      </div>
      <div class="stat-carte vert">
        <div class="nombre"><?= $livre ?></div>
        <div class="label">Livrés</div>
      </div>
    </div>

    <div class="barre">
      <input
        type="text"
        id="recherche"
        placeholder="Rechercher par numéro de suivi ou téléphone..."
        onkeyup="rechercher()"
      >
      <select id="filtreStatut" onchange="rechercher()">
        <option value="">Tous les statuts</option>
        <option value="En attente">En attente</option>
        <option value="En cours">En cours</option>
        <option value="Livré">Livré</option>
      </select>
    </div>

    <div class="tableau-wrapper">
      <?php if (empty($colis)): ?>
        <div class="vide">
          Aucun colis enregistré.<br>
          <a href="index.html">Ajouter le premier colis →</a>
        </div>
      <?php else: ?>
        <table id="tableau">
          <thead>
            <tr>
              <th>N° Suivi</th>
              <th>Client</th>
              <th>Téléphone</th>
              <th>Description</th>
              <th>Date</th>
              <th>Statut</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach (array_reverse($colis) as $c):
              if ($c['statut'] === 'En attente') $classe = 'badge-orange';
              elseif ($c['statut'] === 'En cours') $classe = 'badge-bleu';
              else $classe = 'badge-vert';
            ?>
            <tr
              data-numero="<?= strtolower($c['numero']) ?>"
              data-telephone="<?= $c['telephone'] ?>"
              data-statut="<?= $c['statut'] ?>"
            >
              <td><strong><?= htmlspecialchars($c['numero']) ?></strong></td>
              <td><?= htmlspecialchars($c['client']) ?></td>
              <td><?= htmlspecialchars($c['telephone']) ?></td>
              <td class="description-courte"><?= htmlspecialchars($c['description']) ?></td>
              <td><?= $c['date'] ?></td>
              <td><span class="badge <?= $classe ?>"><?= htmlspecialchars($c['statut']) ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <div class="compteur-resultats" id="compteurResultats">
          <?= $total ?> colis au total
        </div>
      <?php endif; ?>
    </div>
  </div>

  <script>
    function rechercher() {
      const texte  = document.getElementById('recherche').value.toLowerCase().trim();
      const statut = document.getElementById('filtreStatut').value;
      const lignes = document.querySelectorAll('#tableau tbody tr');
      let nb = 0;

      lignes.forEach(function(ligne) {
        const numero    = ligne.dataset.numero;
        const telephone = ligne.dataset.telephone;
        const lStatut   = ligne.dataset.statut;

        const okTexte  = texte === '' || numero.includes(texte) || telephone.includes(texte);
        const okStatut = statut === '' || lStatut === statut;

        if (okTexte && okStatut) {
          ligne.style.display = '';
          nb++;
        } else {
          ligne.style.display = 'none';
        }
      });

      document.getElementById('compteurResultats').textContent =
        nb + ' colis trouvé' + (nb > 1 ? 's' : '');
    }
  </script>

</body>
</html>
