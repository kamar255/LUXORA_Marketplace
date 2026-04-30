<?php
session_start();
require 'connexion.php';


if (isset($_SESSION['client_id'])) {
    header("Location: index.php");
    exit;
}

$erreur = "";
$succes = "";
$mode   = "login";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    if (isset($_POST['login'])) {
        $mode  = "login";
       
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $mdp   = isset($_POST['mdp']) ? $_POST['mdp'] : '';

        if (empty($email) || empty($mdp)) {
            $erreur = "Veuillez remplir tous les champs.";
        } else {
            $stmt = $conn->prepare("SELECT * FROM clients WHERE email = ?");
            $stmt->execute(array($email)); 
            $user = $stmt->fetch();

            if ($user && password_verify($mdp, $user['mot_de_passe'])) {
                if (!isset($_SESSION['client_id'])) {
                    unset($_SESSION['panier']);
                }
                $_SESSION['client_id']  = $user['id'];
                $_SESSION['client_nom'] = $user['nom'];
                header("Location: index.php");
                exit;
            } else {
                $erreur = "Email ou mot de passe incorrect.";
            }
        }
    }

    elseif (isset($_POST['register'])) {
        $mode  = "register";
        $nom   = isset($_POST['nom']) ? trim($_POST['nom']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $mdp   = isset($_POST['mdp']) ? $_POST['mdp'] : '';

        if (empty($nom) || empty($email) || empty($mdp)) {
            $erreur = "Tous les champs sont obligatoires.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur = "Adresse email invalide.";
        } elseif (strlen($mdp) < 6) {
            $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
        } else {
            $check = $conn->prepare("SELECT id FROM clients WHERE email = ?");
            $check->execute(array($email));

            if ($check->fetch()) {
                $erreur = "Cet email est déjà utilisé.";
            } else {
                $hash = password_hash($mdp, PASSWORD_DEFAULT);

                $ins = $conn->prepare(
                    "INSERT INTO clients (nom, email, mot_de_passe) VALUES (?, ?, ?)"
                );

                if ($ins->execute(array($nom, $email, $hash))) {
                    $succes = "Compte créé avec succès. Connectez-vous.";
                    $mode   = "login";
                } else {
                    $erreur = "Erreur lors de l'inscription. Réessayez.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Luxora</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background:var(--cream);display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:100vh;margin:0; }
        .login-logo { font-family:'Cormorant Garamond',serif;font-size:2.2rem;font-weight:700;color:var(--noir);letter-spacing:3px;text-transform:uppercase;text-decoration:none;margin-bottom:6px;display:block;text-align:center; }
        .login-logo span { color:var(--pink-deep); }
        .login-tagline { font-size:0.68rem;letter-spacing:4px;text-transform:uppercase;color:var(--gris-text);text-align:center;margin-bottom:28px; }
        .auth-card { background:#fff;border:1.5px solid var(--gris-bord);width:100%;max-width:400px;padding:36px;box-shadow:var(--shadow-md); }
        .auth-tabs { display:flex;border-bottom:2px solid var(--gris-bord);margin-bottom:28px; }
        .auth-tab { flex:1;text-align:center;padding:11px 0;font-size:0.78rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;cursor:pointer;border:none;background:transparent;color:var(--gris-text);transition:all var(--transition);border-bottom:2px solid transparent;margin-bottom:-2px; }
        .auth-tab.active { color:var(--noir);border-bottom-color:var(--noir); }
        .auth-form { display:none; }
        .auth-form.visible { display:block; }
        .auth-form h2 { font-family:'Cormorant Garamond',serif;font-size:1.6rem;font-weight:700;color:var(--noir);margin-bottom:6px;letter-spacing:1px; }
        .auth-form .subtitle { font-size:0.82rem;color:var(--gris-text);margin-bottom:22px; }
        .field { margin-bottom:14px; }
        .field label { display:block;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--gris-text);margin-bottom:6px; }
        .field input { width:100%;padding:11px 14px;border:1.5px solid var(--gris-bord);border-radius:2px;font-family:'Jost',sans-serif;font-size:0.92rem;color:var(--noir);background:var(--gris-soft);outline:none;box-sizing:border-box;transition:border-color var(--transition),background var(--transition); }
        .field input:focus { border-color:var(--pink-deep);background:#fff; }
        .forgot { display:block;text-align:right;font-size:0.78rem;color:var(--gris-text);text-decoration:none;margin-top:-8px;margin-bottom:18px; }
        .btn-auth { width:100%;padding:13px;background:var(--noir);color:#fff;border:none;border-radius:2px;font-family:'Jost',sans-serif;font-size:0.85rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;cursor:pointer;margin-top:6px;transition:background var(--transition); }
        .btn-auth:hover { background:var(--pink-dark); }
        .auth-switch { text-align:center;font-size:0.82rem;color:var(--gris-text);margin-top:18px; }
        .auth-switch a { color:var(--pink-deep);font-weight:600;text-decoration:none;cursor:pointer; }
        .msg-erreur { background:#fef2f2;color:#991b1b;border-left:3px solid #dc2626;padding:10px 14px;border-radius:2px;font-size:0.84rem;margin-bottom:16px; }
        .msg-succes { background:#f0fdf4;color:#166534;border-left:3px solid #16a34a;padding:10px 14px;border-radius:2px;font-size:0.84rem;margin-bottom:16px; }
        .password-hint { font-size:0.72rem;color:var(--gris-text);margin-top:4px; }
    </style>
</head>
<body>

    <a href="index.php" class="login-logo">Lux<span>ora</span></a>
    <p class="login-tagline">Le beau à portée de clic</p>

    <div class="auth-card">
        <div class="auth-tabs">
            <button class="auth-tab <?php echo $mode === 'login' ? 'active' : ''; ?>" onclick="switchTab('login')" type="button">Connexion</button>
            <button class="auth-tab <?php echo $mode === 'register' ? 'active' : ''; ?>" onclick="switchTab('register')" type="button">Inscription</button>
        </div>

        <!-- CONNEXION -->
        <div class="auth-form <?php echo $mode === 'login' ? 'visible' : ''; ?>" id="form-login">
            <h2>Bon retour</h2>
            <p class="subtitle">Connectez-vous à votre compte Luxora</p>

            <?php if ($succes): ?>
                <div class="msg-succes"><?php echo htmlspecialchars($succes); ?></div>
            <?php endif; ?>
            <?php if ($erreur && isset($_POST['login'])): ?>
                <div class="msg-erreur"><?php echo htmlspecialchars($erreur); ?></div>
            <?php endif; ?>

            <form method="POST" autocomplete="on">
                <input type="hidden" name="login" value="1">
                <div class="field">
                    <label>Adresse email</label>
                    <input type="email" name="email" placeholder="exemple@email.com" required
                           autocomplete="email"
                           value="<?php echo (isset($_POST['email']) && isset($_POST['login'])) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                <div class="field">
                    <label>Mot de passe</label>
                    <input type="password" name="mdp" placeholder="••••••••" required autocomplete="current-password">
                </div>
                <a href="#" class="forgot">Mot de passe oublié ?</a>
                <button type="submit" class="btn-auth">Se connecter</button>
            </form>
            <p class="auth-switch">Pas encore de compte ? <a onclick="switchTab('register')">Créer un compte</a></p>
        </div>

        <!-- INSCRIPTION -->
        <div class="auth-form <?php echo $mode === 'register' ? 'visible' : ''; ?>" id="form-register">
            <h2>Créer un compte</h2>
            <p class="subtitle">Rejoignez la communauté Luxora</p>

            <?php if ($erreur && isset($_POST['register'])): ?>
                <div class="msg-erreur"><?php echo htmlspecialchars($erreur); ?></div>
            <?php endif; ?>

            <form method="POST" autocomplete="on">
                <input type="hidden" name="register" value="1">
                <div class="field">
                    <label>Nom complet</label>
                    <input type="text" name="nom" placeholder="Ali Ben Salah" required
                           autocomplete="name"
                           value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>">
                </div>
                <div class="field">
                    <label>Adresse email</label>
                    <input type="email" name="email" placeholder="exemple@email.com" required
                           autocomplete="email"
                           value="<?php echo (isset($_POST['email']) && isset($_POST['register'])) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                <div class="field">
                    <label>Mot de passe</label>
                    <input type="password" name="mdp" placeholder="••••••••" required
                           autocomplete="new-password" minlength="6">
                    <p class="password-hint">Minimum 6 caractères</p>
                </div>
                <button type="submit" class="btn-auth" style="margin-top:14px;">Créer mon compte</button>
            </form>
            <p class="auth-switch">Déjà un compte ? <a onclick="switchTab('login')">Se connecter</a></p>
        </div>
    </div>

<script>
function switchTab(tab) {
    var tabs = document.querySelectorAll('.auth-tab');
    tabs[0].className = 'auth-tab' + (tab === 'login'    ? ' active' : '');
    tabs[1].className = 'auth-tab' + (tab === 'register' ? ' active' : '');
    document.getElementById('form-login').className    = 'auth-form' + (tab === 'login'    ? ' visible' : '');
    document.getElementById('form-register').className = 'auth-form' + (tab === 'register' ? ' visible' : '');
}
</script>

</body>
</html>

