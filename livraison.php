<?php


session_start();
require 'connexion.php';

if (empty($_SESSION['panier']))     { header('Location: panier.php'); exit; }
if (!isset($_SESSION['client_id'])){ header('Location: login.php');  exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_livraison'])) {
    $_SESSION['id_livraison'] = (int)$_POST['id_livraison'];
    header('Location: formulaire.php');
    exit;
}

$livraisons = $conn->query("SELECT * FROM livraisons ORDER BY prix ASC")->fetchAll();

$total_panier = 0;
foreach ($_SESSION['panier'] as $id => $qte) {
    $s = $conn->prepare("SELECT prix FROM produits WHERE id = ?");
    $s->execute(array((int)$id));
    $p = $s->fetch();
    if ($p) $total_panier += $p['prix'] * $qte;
}

$nb_panier = array_sum($_SESSION['panier']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Livraison — Luxora</title>
    <style>
        .livraison-page { max-width:960px;margin:40px auto;padding:0 20px;display:grid;grid-template-columns:1fr 320px;gap:32px;align-items:start; }
        .section-title { font-family:'Cormorant Garamond',serif;font-size:1.4rem;font-weight:700;color:var(--noir);margin-bottom:20px;padding-bottom:12px;border-bottom:2px solid var(--gris-bord);letter-spacing:1px;text-transform:uppercase; }
        .delivery-option { display:block;cursor:pointer;margin-bottom:10px; }
        .delivery-option input[type="radio"] { display:none; }
        .delivery-card { display:flex;align-items:center;gap:16px;padding:18px 20px;border:1.5px solid var(--gris-bord);border-radius:4px;background:#fff;transition:all var(--transition); }
        .delivery-option:hover .delivery-card { border-color:var(--pink-deep);background:var(--gris-soft); }
        .delivery-option input[type="radio"]:checked + .delivery-card { border-color:var(--noir);background:var(--gris-soft);box-shadow:var(--shadow-sm); }
        .radio-circle { width:18px;height:18px;border-radius:50%;border:2px solid #ccc;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:border-color var(--transition); }
        .delivery-option input[type="radio"]:checked + .delivery-card .radio-circle { border-color:var(--noir);background:var(--noir); }
        .radio-dot { width:7px;height:7px;border-radius:50%;background:white;display:none; }
        .delivery-option input[type="radio"]:checked + .delivery-card .radio-dot { display:block; }
        .delivery-type-label { display:inline-block;padding:3px 10px;background:var(--gris-soft);border:1px solid var(--gris-bord);border-radius:2px;font-size:0.7rem;letter-spacing:1px;text-transform:uppercase;color:var(--gris-text);margin-bottom:4px; }
        .delivery-info { flex:1; }
        .delivery-name { font-weight:700;font-size:0.92rem;color:var(--noir);display:block;margin-bottom:3px; }
        .delivery-delay { font-size:0.8rem;color:var(--gris-text); }
        .delivery-price { font-weight:700;font-size:1rem;color:var(--noir);white-space:nowrap; }
        .summary-box { background:#fff;border:1.5px solid var(--gris-bord);border-radius:4px;padding:24px; }
        .summary-row { display:flex;justify-content:space-between;align-items:center;padding:10px 0;font-size:0.9rem;color:var(--gris-text); }
        .summary-row.divider { border-top:1px solid var(--gris-bord);margin-top:6px;padding-top:14px; }
        .summary-total { font-size:1.05rem;font-weight:700;color:var(--noir); }
        .btn-confirm { width:100%;margin-top:20px;background:var(--noir);color:white;border:none;padding:15px;border-radius:2px;cursor:pointer;font-weight:700;font-size:0.9rem;letter-spacing:1.5px;text-transform:uppercase;transition:background var(--transition); }
        .btn-confirm:hover { background:var(--pink-dark); }
        .breadcrumb { display:flex;align-items:center;gap:8px;font-size:0.83rem;color:#aaa;margin-bottom:28px; }
        .breadcrumb .step { color:#aaa; }
        .breadcrumb .step.active { color:var(--noir);font-weight:700; }
        .breadcrumb .sep { color:#ddd; }
        @media (max-width:768px) { .livraison-page { grid-template-columns:1fr; } }
    </style>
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

<div class="livraison-page">

    <div>
        <div class="breadcrumb">
            <span class="step">Panier</span>
            <span class="sep">›</span>
            <span class="step active">Livraison</span>
            <span class="sep">›</span>
            <span class="step">Informations</span>
            <span class="sep">›</span>
            <span class="step">Confirmation</span>
        </div>

        <div class="section-title">Mode de livraison</div>

        <form method="POST" action="livraison.php" id="delivery-form">
            <?php foreach ($livraisons as $i => $lv): ?>
            <label class="delivery-option">
                <input type="radio"
                       name="id_livraison"
                       value="<?php echo $lv['id']; ?>"
                       data-prix="<?php echo $lv['prix']; ?>"
                       <?php echo $i === 0 ? 'checked' : ''; ?>
                       onchange="updateTotal(this)"
                       required>
                <div class="delivery-card">
                    <div class="radio-circle"><div class="radio-dot"></div></div>
                    <div class="delivery-info">
                        <span class="delivery-type-label"><?php echo htmlspecialchars($lv['type']); ?></span>
                        <span class="delivery-name"><?php echo htmlspecialchars($lv['type']); ?></span>
                        <span class="delivery-delay">Délai estimé : <?php echo htmlspecialchars($lv['delai']); ?></span>
                    </div>
                    <div class="delivery-price">
                        <?php echo $lv['prix'] > 0 ? number_format($lv['prix'], 2).' DT' : 'Gratuit'; ?>
                    </div>
                </div>
            </label>
            <?php endforeach; ?>

            <button type="submit" class="btn-confirm">Continuer vers les informations</button>
        </form>
    </div>

    <div class="summary-box">
        <div class="section-title">Résumé</div>

        <?php foreach ($_SESSION['panier'] as $id_prod => $qte):
            $s2 = $conn->prepare("SELECT nom, prix FROM produits WHERE id = ?");
            $s2->execute(array((int)$id_prod));
            $prod = $s2->fetch();
            if (!$prod) continue;
        ?>
        <div class="summary-row" style="font-size:0.85rem;">
            <span><?php echo htmlspecialchars($prod['nom']); ?> &times; <?php echo $qte; ?></span>
            <span><?php echo number_format($prod['prix'] * $qte, 2); ?> DT</span>
        </div>
        <?php endforeach; ?>

        <div class="summary-row divider">
            <span>Sous-total</span>
            <span><?php echo number_format($total_panier, 2); ?> DT</span>
        </div>
        <div class="summary-row">
            <span>Livraison</span>
            <span id="display-shipping">
                <?php
                $first = reset($livraisons);
                echo $first ? number_format($first['prix'], 2).' DT' : '0.00 DT';
                ?>
            </span>
        </div>
        <div class="summary-row divider summary-total">
            <span>Total TTC</span>
            <span id="display-total" data-base="<?php echo $total_panier; ?>">
                <?php
                $init_ship = $first ? $first['prix'] : 0;
                echo number_format($total_panier + $init_ship, 2).' DT';
                ?>
            </span>
        </div>
    </div>

</div>

<footer><p>Luxora — Projet 2LiG3</p></footer>

<script>
function updateTotal(input) {
    var shippingPrice = parseFloat(input.getAttribute('data-prix'));
    var baseTotal     = parseFloat(document.getElementById('display-total').getAttribute('data-base'));
    document.getElementById('display-shipping').innerHTML = shippingPrice.toFixed(2) + ' DT';
    document.getElementById('display-total').innerHTML    = (baseTotal + shippingPrice).toFixed(2) + ' DT';
}
</script>
</body>
</html>
