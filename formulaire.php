<?php


session_start();
require 'connexion.php';

if (empty($_SESSION['panier']))       { header('Location: panier.php');   exit; }
if (!isset($_SESSION['client_id']))   { header('Location: login.php');     exit; }
if (!isset($_SESSION['id_livraison'])){ header('Location: livraison.php'); exit; }

$total_panier = 0;
foreach ($_SESSION['panier'] as $id => $qte) {
    $s = $conn->prepare("SELECT prix FROM produits WHERE id = ?");
    $s->execute(array((int)$id));
    $p = $s->fetch();
    if ($p) $total_panier += $p['prix'] * $qte;
}

$stmt_liv = $conn->prepare("SELECT * FROM livraisons WHERE id = ?");
$stmt_liv->execute(array((int)$_SESSION['id_livraison']));
$livraison = $stmt_liv->fetch();
$frais_liv  = $livraison ? $livraison['prix'] : 0;
$total_final = $total_panier + $frais_liv;

$nb_panier = !empty($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vos informations — Luxora</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-page { max-width:980px;margin:40px auto;padding:0 20px;display:grid;grid-template-columns:1fr 320px;gap:32px;align-items:start; }
        .breadcrumb { display:flex;align-items:center;gap:8px;font-size:0.83rem;color:#aaa;margin-bottom:28px; }
        .breadcrumb .step { color:#aaa; }
        .breadcrumb .step.active { color:var(--noir);font-weight:700; }
        .breadcrumb .sep { color:#ddd; }
        .section-title { font-family:'Cormorant Garamond',serif;font-size:1.4rem;font-weight:700;color:var(--noir);margin-bottom:20px;padding-bottom:12px;border-bottom:2px solid var(--gris-bord);letter-spacing:1px;text-transform:uppercase; }
        .form-card-custom { background:#fff;border:1.5px solid var(--gris-bord);border-radius:4px;padding:28px; }
        .field-row { display:grid;grid-template-columns:1fr 1fr;gap:16px; }
        .field-group { margin-bottom:18px; }
        .field-group label { display:block;font-size:0.73rem;font-weight:700;color:#666;text-transform:uppercase;letter-spacing:1px;margin-bottom:7px; }
        .field-group input { width:100%;padding:11px 14px;border:1.5px solid var(--gris-bord);border-radius:4px;font-family:'Jost',sans-serif;font-size:0.92rem;color:var(--noir);background:var(--gris-soft);outline:none;box-sizing:border-box;transition:border-color var(--transition),background var(--transition); }
        .field-group input:focus { border-color:var(--pink-deep);background:#fff; }
        .recap-livraison { display:flex;align-items:center;gap:12px;padding:14px 16px;background:var(--gris-soft);border:1.5px solid var(--gris-bord);border-radius:4px;margin-bottom:20px; }
        .recap-livraison .lv-name { font-weight:700;font-size:0.9rem;color:var(--noir); }
        .recap-livraison .lv-delay { font-size:0.8rem;color:var(--gris-text); }
        .recap-livraison .lv-price { margin-left:auto;font-weight:700;color:var(--pink-deep); }
        .recap-livraison a { font-size:0.78rem;color:var(--gris-text);text-decoration:underline;margin-left:8px; }
        .btn-confirm { width:100%;margin-top:8px;background:var(--noir);color:white;border:none;padding:15px;border-radius:2px;cursor:pointer;font-weight:700;font-size:0.9rem;letter-spacing:1.5px;text-transform:uppercase;transition:background var(--transition); }
        .btn-confirm:hover { background:var(--pink-dark); }
        .summary-box { background:#fff;border:1.5px solid var(--gris-bord);border-radius:4px;padding:24px;position:sticky;top:90px; }
        .summary-row { display:flex;justify-content:space-between;align-items:center;padding:9px 0;font-size:0.9rem;color:var(--gris-text); }
        .summary-row.divider { border-top:1px solid var(--gris-bord);margin-top:6px;padding-top:14px; }
        .summary-total { font-size:1.05rem;font-weight:700;color:var(--noir); }
        .error-msg { font-size:0.78rem;color:#e53e3e;margin-top:4px;display:none; }
        @media (max-width:768px) { .form-page { grid-template-columns:1fr; } .field-row { grid-template-columns:1fr; } }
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

<div class="form-page">

    <div>
        <div class="breadcrumb">
            <span class="step">Panier</span>
            <span class="sep">›</span>
            <span class="step">Livraison</span>
            <span class="sep">›</span>
            <span class="step active">Vos informations</span>
            <span class="sep">›</span>
            <span class="step">Confirmation</span>
        </div>

        <div class="section-title">Informations de livraison</div>

        <?php if ($livraison): ?>
        <div class="recap-livraison">
            <div>
                <div class="lv-name"><?php echo htmlspecialchars($livraison['type']); ?></div>
                <div class="lv-delay">Délai : <?php echo htmlspecialchars($livraison['delai']); ?></div>
            </div>
            <div class="lv-price"><?php echo number_format($livraison['prix'], 2); ?> DT</div>
            <a href="livraison.php">Modifier</a>
        </div>
        <?php endif; ?>

        <form method="POST" action="valider.php" id="form-commande" novalidate>
            <input type="hidden" name="id_livraison" value="<?php echo (int)$_SESSION['id_livraison']; ?>">

            <div class="form-card-custom">
                <div class="field-row">
                    <div class="field-group">
                        <label>Nom *</label>
                        <input type="text" id="nom" name="nom" placeholder="Ben Salah" required
                               value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>">
                        <div class="error-msg" id="err-nom">Veuillez saisir votre nom.</div>
                    </div>
                    <div class="field-group">
                        <label>Prénom *</label>
                        <input type="text" id="prenom" name="prenom" placeholder="Ali" required
                               value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ''; ?>">
                        <div class="error-msg" id="err-prenom">Veuillez saisir votre prénom.</div>
                    </div>
                </div>

                <div class="field-group">
                    <label>Numéro de téléphone *</label>
                    <input type="tel" id="telephone" name="telephone" placeholder="55 123 456" required
                           value="<?php echo isset($_POST['telephone']) ? htmlspecialchars($_POST['telephone']) : ''; ?>">
                    <div class="error-msg" id="err-telephone">Veuillez saisir votre numéro.</div>
                </div>

                <div class="field-row">
                    <div class="field-group">
                        <label>Ville *</label>
                        <input type="text" id="ville" name="ville" placeholder="Tunis" required
                               value="<?php echo isset($_POST['ville']) ? htmlspecialchars($_POST['ville']) : ''; ?>">
                        <div class="error-msg" id="err-ville">Veuillez saisir votre ville.</div>
                    </div>
                    <div class="field-group">
                        <label>Code postal *</label>
                        <input type="text" id="cp" name="cp" placeholder="1000" required maxlength="10"
                               value="<?php echo isset($_POST['cp']) ? htmlspecialchars($_POST['cp']) : ''; ?>">
                        <div class="error-msg" id="err-cp">Veuillez saisir votre code postal.</div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-confirm" id="btn-submit">Confirmer la commande</button>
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
        <div class="summary-row" style="font-size:0.84rem;">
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
            <span><?php echo number_format($frais_liv, 2); ?> DT</span>
        </div>
        <div class="summary-row divider summary-total">
            <span>Total TTC</span>
            <span><?php echo number_format($total_final, 2); ?> DT</span>
        </div>
    </div>

</div>

<footer><p>Luxora — Projet 2LiG3</p></footer>

<script>
document.getElementById('form-commande').addEventListener('submit', function(e) {
    var fields = ['nom','prenom','telephone','ville','cp'];
    var valid = true;
    for (var i = 0; i < fields.length; i++) {
        var f     = fields[i];
        var input = document.getElementById(f);
        var err   = document.getElementById('err-' + f);
        if (!input.value.trim()) {
            input.style.borderColor = '#e53e3e';
            err.style.display = 'block';
            valid = false;
        } else {
            input.style.borderColor = '';
            err.style.display = 'none';
        }
    }
    if (!valid) {
        e.preventDefault();
    } else {
        var btn = document.getElementById('btn-submit');
        btn.disabled = true;
        btn.innerHTML = 'Traitement en cours...';
    }
});
</script>

</body>
</html>
