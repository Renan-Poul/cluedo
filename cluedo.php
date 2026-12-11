<?php
session_start();

$sqlite = new SQLite3("cluedo.db");

// 1. Le joueur choisit son personnage (ex : index.php?perso=Mlle Rose) 
if (isset($_GET['perso'])) {
    $_SESSION['joueur'] = $_GET['perso'];
}

// 2. Tirage aléatoire secret (une seule fois, au début de la partie) 
if (!isset($_SESSION['secret'])) {
    $_SESSION['secret'] = [
        'personnage' => $sqlite->querySingle('SELECT nom_personnage FROM personnages ORDER BY RANDOM() LIMIT 1'),
        'arme'       => $sqlite->querySingle('SELECT nom_arme FROM armes ORDER BY RANDOM() LIMIT 1'),
        'piece'      => $sqlite->querySingle('SELECT nom_piece FROM pieces ORDER BY RANDOM() LIMIT 1'),
    ];
}

// 3. Le joueur débute dans le Hall 
if (!isset($_SESSION['piece'])) {
    $_SESSION['piece'] = 'Hall';
}
$piece = $_SESSION['piece'];

// 4. Liste des personnages pour le choix du joueur 
$persos = $sqlite->query('SELECT nom_personnage FROM personnages');

// 5. Pièces adjacentes à la pièce actuelle 
$sql = 'SELECT adj.id_piece, adj.nom_piece
        FROM pieces
        INNER JOIN portes ON portes.id_piece1 = pieces.id_piece
                          OR portes.id_piece2 = pieces.id_piece
        INNER JOIN pieces AS adj ON adj.id_piece = portes.id_piece1
                                 OR adj.id_piece = portes.id_piece2
        WHERE adj.id_piece != pieces.id_piece
          AND pieces.nom_piece LIKE :piece';

$requete = $sqlite->prepare($sql);
$requete->bindValue(':piece', $piece, SQLITE3_TEXT);
$result = $requete->execute();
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
    <a href="index.php?page=index">Retour</a>
</nav>
<?php
if ($_GET["page"] == "retour")
          {
              include "index.php";
          }
?>
<h1>Cluedo</h1>

<h2>proposition</h2>
<a href="cluedo.php?page=solution">proposition</a>

<?php

 if (!isset($_SESSION['joueur']))  ?>

    <h2>Choisissez votre personnage</h2>
    <?php if (!isset($_SESSION['joueur'])) { ?>

    <h2>Choisissez votre personnage</h2>
<?php foreach (liste($sqlite, 'SELECT nom_personnage FROM personnages') as $nom) { ?>
    <a href="cluedo.php?perso=<?= $nom ?>"><?= $nom ?></a><br>
<?php } ?>

<?php } else { ?>

    <p>Vous jouez : <strong><?= $_SESSION['joueur'] ?></strong></p>

<?php } ?>
<a href="cluedo.php?page=sauvegarde">sauvegarde</a>

<?php
if (isset($_GET['solution']) === 'sauvegarde') {
    
}
?>


</body>
</html>
<?php
$sqlite->close();
