<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Cluedo</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="color.css"> 
</head>
<body>


	<?php
    echo "<h1>Cluedo</h1>";
        
    echo "<h2>regle</h2>";
    echo "<p>Le Cluedo est un jeu de déduction dans lequel les joueurs doivent découvrir qui a commis un
            meurtre, avec quelle arme, et dans quelle pièce du manoir. <br>
            Le but est de parcourir les différentes pièces, émettre des hypothèses sur l'identité du meurtrier, l'arme utilisée, et
            l'endroit où le crime a été commis. <br>
            À chaque tour, le joueur formule des hypothèses et reçoit des indices pour affiner ses suppositions. <br>
            Le joueur remporte la partie s’il devine correctement la combinaison (personnage, arme, pièce).</p>";

    echo "<p>Pour commencer la par sellectionné jouer.<br> 
            Puis Sélectionné le personnage que vous allez jouer, quand il sera sélectionner vous commencer automatiquement la parti.<br>
            Quand vous serais dans la partir vous commencerais par le Hall, vous pouvez naviger en cliquant sur le pièce qui s'affiche en dessous Aller Dans.<br>
            Pour formuler des Hypothèse, sélection le personnages et l'Arme, la pièce ne peut pas être sélectionner vous devait vous trouver dedans pour trouvers le lieu du meurtre.<br>
            Une fois l'hypothèse formuler en dessous de Cluedo, un message s'affichera si l'Hypothèse est corecte ou incorrecte.<br>
            Si c'est incorrecte on vous affichera se qui incorrecter, intention si il n'affiche une seul des hypothèse est faux.<p>";



        if ($_GET["page"] == "Commencer")
          {
              include "cluedo.php";
          } 
		
        ?>

<br> <br> <br>
<nav>
 <a href="cluedo.php?page=cluedo">jouer</a>
</nav>
</body>
</html>
