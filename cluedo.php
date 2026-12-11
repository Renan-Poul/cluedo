<?php
session_start();

$sqlite = new SQLite3("cluedo.db");

$page = '';
if (isset($_GET['page'])) {
    $page = $_GET['page'];
}
$message = '';

// 0. Retour ou nouvelle partie : on réinitialise tout (personnage compris)
if ($page == 'retour') {
    session_destroy();
    header('Location: cluedo.php');
    exit;
}


function liste($sqlite, $sql) {
    $res = $sqlite->query($sql);
    $tab = [];
    while ($ligne = $res->fetchArray(SQLITE3_NUM)) {
        $tab[] = $ligne[0];
    }
    return $tab;
}


function adjacentes($sqlite, $piece) {
    $sql = 'SELECT adj.nom_piece
            FROM pieces
            INNER JOIN portes ON portes.id_piece1 = pieces.id_piece
                              OR portes.id_piece2 = pieces.id_piece
            INNER JOIN pieces AS adj ON adj.id_piece = portes.id_piece1
                                     OR adj.id_piece = portes.id_piece2
            WHERE adj.id_piece != pieces.id_piece
              AND pieces.nom_piece = :piece';
    $requete = $sqlite->prepare($sql);
    $requete->bindValue(':piece', $piece, SQLITE3_TEXT);
    $res = $requete->execute();
    $tab = [];
    while ($ligne = $res->fetchArray(SQLITE3_NUM)) {
        $tab[] = $ligne[0];
    }
    return $tab;
}

// 1. Le joueur choisit son personnage (ex : cluedo.php?perso=Mlle Rose)
if (isset($_GET['perso'])) {
    $_SESSION['joueur'] = $_GET['perso'];
}

// Tirage 
if (!isset($_SESSION['secret'])) {
    $_SESSION['secret'] = [
        'personnage' => $sqlite->querySingle('SELECT nom_personnage FROM personnages ORDER BY RANDOM() LIMIT 1'),
        'arme'       => $sqlite->querySingle('SELECT nom_arme FROM armes ORDER BY RANDOM() LIMIT 1'),
        'piece'      => $sqlite->querySingle('SELECT nom_piece FROM pieces ORDER BY RANDOM() LIMIT 1'),
    ];
}

// Debut
if (!isset($_SESSION['piece'])) {
    $_SESSION['piece'] = 'Hall';
    $_SESSION['visites'] = ['Hall'];   
    $_SESSION['nb_hyp'] = 0;           
}

// Déplacement
if (isset($_GET['aller'])) {
    if (in_array($_GET['aller'], adjacentes($sqlite, $_SESSION['piece']))) {
        $_SESSION['piece'] = $_GET['aller'];
        if (!in_array($_GET['aller'], $_SESSION['visites'])) {
            $_SESSION['visites'][] = $_GET['aller'];
        }
    } else {
        $message = "Déplacement impossible : pas de porte vers cette pièce.";
    }
}
$piece = $_SESSION['piece'];

// Hypothèse
if (isset($_SESSION['joueur']) && isset($_POST['personnage']) && isset($_POST['arme'])) {

    if (isset($_SESSION['derniere_hyp']) && $_SESSION['derniere_hyp'] == $piece) {
        $message = "Vous ne pouvez pas faire deux hypothèses de suite dans la même pièce.";
    } else {
        $_SESSION['piece_hyp'] = $piece;
        $_SESSION['nb_hyp']++;
        $secret = $_SESSION['secret'];

        if ($_POST['personnage'] == $secret['personnage']
            && $_POST['arme'] == $secret['arme']
            && $_POST['piece_hyp'] == $secret['piece']) {
            $_SESSION['gagne'] = true;
        } else {
            // On liste les éléments faux, puis on en choisit un au hasard
            $faux = [];
            if ($_POST['personnage'] != $secret['personnage']) { $faux[] = "le personnage " . $_POST['personnage']; }
            if ($_POST['arme'] != $secret['arme'])             { $faux[] = "l'arme " . $_POST['arme']; }
            if ($_POST['piece_hyp'] != $secret['piece'])       { $faux[] = "la pièce " . $_POST['piece_hyp']; }
            $message = "Hypothèse incorrecte : " . $faux[array_rand($faux)] . " est faux.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Cluedo</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="color.css">
</head>
<body>
<nav>
    <a href="cluedo.php?page=retour">Retour</a>
</nav>
<?php
if ($_GET["page"] == "retour")
          {
              include "index.php";
          }   
        ?>
 <nav>
 
 <a href="index.php?page=index">Quitter</a>
</nav>
<h1>Cluedo</h1>

<?php if ($message != '') { ?>
    <p><strong><?= $message ?></strong></p>
<?php } ?>

<?php if (!isset($_SESSION['joueur'])) { ?>

    <h2>Choisissez votre personnage</h2>
    <?php foreach (liste($sqlite, 'SELECT nom_personnage FROM personnages') as $nom) { ?>
        <a href="cluedo.php?perso=<?= $nom ?>"><?= $nom ?></a><br>
    <?php } ?>

<?php } elseif (isset($_SESSION['gagne'])) { ?>

    <h2>Fin de la partie : vous avez gagné !</h2>
    <p>Combinaison correcte :
        <?= $_SESSION['secret']['personnage'] ?>,
        <?= $_SESSION['secret']['arme'] ?>,
        <?= $_SESSION['secret']['piece'] ?>
    </p>
    <p>Pièces visitées : <?= count($_SESSION['visites']) ?></p>
    <p>Hypothèses réalisées : <?= $_SESSION['nb_hyp'] ?></p>
    <a href="cluedo.php?page=retour">Recommencer une nouvelle partie</a>

<?php } else { ?>

    <p>Vous jouez : <strong><?= $_SESSION['joueur'] ?></strong></p>
    <p>Vous êtes dans la pièce : <strong><?= $piece ?></strong></p>

    <h2>Aller dans</h2>
    <?php foreach (adjacentes($sqlite, $piece) as $nom) { ?>
        <a href="cluedo.php?aller=<?= $nom ?>"><?= $nom ?></a><br>
    <?php } ?>

    <h2>Hypothèse</h2>
    <form method="post" action="cluedo.php">
        Personnage :
        <select name="personnage">
            <?php foreach (liste($sqlite, 'SELECT nom_personnage FROM personnages') as $nom) { ?>
                <option><?= $nom ?></option>
            <?php } ?>
        </select>
        Arme :
        <select name="arme">
            <?php foreach (liste($sqlite, 'SELECT nom_arme FROM armes') as $nom) { ?>
                <option><?= $nom ?></option>
            <?php } ?>
        </select>
        Pièce :
        <input type="text" name="piece_hyp" value="<?= $piece ?>" readonly>
        <button type="submit">Proposer</button>
    </form>

<?php } ?>

</body>
</html>
<?php
$sqlite->close();