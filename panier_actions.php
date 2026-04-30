<?php


session_start();
require 'connexion.php';

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
$id     = isset($_REQUEST['id'])     ? (int)$_REQUEST['id'] : 0;
$from   = isset($_GET['from'])       ? $_GET['from']        : '';

switch ($action) {
    case 'ajouter':
        if ($id > 0) {
            if (!isset($_SESSION['panier'])) {
                $_SESSION['panier'] = array();
            }
            if (isset($_SESSION['panier'][$id])) {
                $_SESSION['panier'][$id]++;
            } else {
                $_SESSION['panier'][$id] = 1;
            }
        }
        if ($from === 'produit') {
            header('Location: produit.php?id=' . $id . '&ajout=ok');
        } else {
            header('Location: index.php?ajout=ok');
        }
        exit;

    case 'modifier':
        $qte = isset($_POST['quantite']) ? (int)$_POST['quantite'] : 1;
        if ($id > 0 && $qte > 0) {
            $_SESSION['panier'][$id] = $qte;
        } elseif ($id > 0 && $qte <= 0) {
            unset($_SESSION['panier'][$id]);
        }
        header('Location: panier.php');
        exit;

    case 'supprimer':
        if ($id > 0) unset($_SESSION['panier'][$id]);
        header('Location: panier.php');
        exit;

    case 'vider':
        $_SESSION['panier'] = array();
        header('Location: panier.php');
        exit;
}
