<?php


session_start();
require 'connexion.php';

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = array();
}

$lignes = array();
$total  = 0;

if (!empty($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $id_produit => $quantite) {
        $stmt = $conn->prepare("
            SELECT p.*, c.nom AS categorie_nom
            FROM produits p
            JOIN categories c ON p.id_categorie = c.id
            WHERE p.id = ?
        ");
        $stmt->execute(array((int)$id_produit));
        $produit = $stmt->fetch();

        if ($produit) {
            $sous_total = $produit['prix'] * $quantite;
            $total     += $sous_total;
            $lignes[]   = array(
                'produit'    => $produit,
                'quantite'   => $quantite,
                'sous_total' => $sous_total,
            );
        }
    }
}

$nb_articles = !empty($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0;
$nb_panier   = $nb_articles;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mon Panier — Luxora</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="site-nav">
  <div class="nav-left">
    <a href="index.php" class="nav-logo">Lux<span>ora</span></a>
    <a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF'])==='index.php' ? 'active' : ''; ?>">Accueil</a>
    <?php if (isset($_SESSION['client_id'])): ?>
      <a href="historique.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF'])==='historique.php' ? 'active' : ''; ?>">Mes commandes</a>
    <?php endif; ?>
  </div>
  <div class="nav-right">
    <?php if (isset($_SESSION['client_id'])): ?>
      <span class="nav-user"><?php echo htmlspecialchars($_SESSION['client_nom']); ?></span>
      <a href="logout.php" class="nav-logout">Déconnexion</a>
    <?php else: ?>
      <a href="login.php" class="nav-link">Connexion</a>
    <?php endif; ?>
    <?php $_nb_nav = !empty($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0; ?>
    <a href="panier.php" class="nav-cart">
      Panier
      <?php if ($_nb_nav > 0): ?>
        <span class="badge-nav"><?php echo $_nb_nav; ?></span>
      <?php endif; ?>
    </a>
  </div>
</nav>

<div class="container">
  <div class="page-titre">
    <h2>Mon Panier</h2>
    <p><?php echo $nb_articles; ?> article(s) sélectionné(s)</p>
  </div>

  <?php if (empty($lignes)): ?>
    <div style="text-align:center;padding:60px;">
      <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.8rem;margin-bottom:12px;">Votre panier est vide</h3>
      <p style="color:var(--gris-text);margin-bottom:24px;">Parcourez notre catalogue pour ajouter des articles.</p>
      <a href="index.php" class="btn btn-primary">Retour à l'accueil</a>
    </div>
  <?php else: ?>
    <table class="panier-table">
      <thead>
        <tr>
          <th>Produit</th>
          <th>Prix unitaire</th>
          <th>Quantité</th>
          <th>Total</th>
          <th>Supprimer</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lignes as $l): ?>
          <tr>
            <td>
              <strong><?php echo htmlspecialchars($l['produit']['nom']); ?></strong>
              <br><span style="font-size:0.8rem;color:var(--gris-text);"><?php echo htmlspecialchars($l['produit']['categorie_nom']); ?></span>
            </td>
            <td><?php echo number_format($l['produit']['prix'], 2); ?> DT</td>
            <td>
              <form method="POST" action="panier_actions.php" style="display:flex;align-items:center;gap:6px;">
                <input type="hidden" name="action" value="modifier">
                <input type="hidden" name="id" value="<?php echo $l['produit']['id']; ?>">
                <input type="number" name="quantite" value="<?php echo $l['quantite']; ?>" min="1" style="width:55px;padding:5px;border:1.5px solid var(--gris-bord);border-radius:4px;">
                <button type="submit" class="btn-sm">Mettre à jour</button>
              </form>
            </td>
            <td><strong><?php echo number_format($l['sous_total'], 2); ?> DT</strong></td>
            <td>
              <a href="panier_actions.php?action=supprimer&id=<?php echo $l['produit']['id']; ?>"
                 style="text-decoration:none;font-size:0.82rem;color:var(--gris-text);border:1px solid var(--gris-bord);padding:4px 10px;border-radius:2px;display:inline-block;transition:all var(--transition);"
                 onmouseover="this.style.borderColor='#dc2626';this.style.color='#dc2626';"
                 onmouseout="this.style.borderColor='var(--gris-bord)';this.style.color='var(--gris-text)';">
                Retirer
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="total-box" style="margin-top:30px;float:right;width:350px;">
      <div class="ligne grand-total">
        <span>Total TTC</span>
        <span><?php echo number_format($total, 2); ?> DT</span>
      </div>
      <a href="<?php echo isset($_SESSION['client_id']) ? 'livraison.php' : 'login.php'; ?>"
         class="btn btn-primary" style="width:100%;display:block;text-align:center;margin-top:15px;text-decoration:none;">
        Passer à la livraison
      </a>
    </div>
    <div style="clear:both;"></div>
  <?php endif; ?>
</div>

<footer>
  <p>Luxora — Projet 2LiG3</p>
</footer>

</body>
</html>
