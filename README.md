# cluedo
/

<?php
        echo "<h1>Cluedo</h1>";
        $piece = 'Salle de billard';

        $sqlite = new SQLite3("cluedo.db")

        

        $sql = 'SELECT adj.id_piece, adj.nom_piece FROM pieces INNER JOIN portes ON portes.id_piece1=pieces.id_piece OR portes.id_piece2=pieces.id_piece 
	INNER JOIN pieces AS adj ON portes.id_piece1=adj.id_piece OR portes.id_piece2=adj.id_piece WHERE adj.id_piece!=pieces.id_piece AND pieces.nom_piece LIKE :piece';

    
    $requete = $sqlite -> prepare($sql);	
	$requete -> bindValue(':piece', $piece, SQLITE3_TEXT);

    $result = $requete -> execute();

    $per = 'SELECT peronnages.nom_personnage FROM personnages ORDER BY RAND() LIMIT 1';
    
    $requete = $perite -> prepare($per);	
	$requete -> bindValue(':personnages', $personnages, PERITE3_TEXT);

    $result = $requete -> execute();

    $arm = 'SELECT armes.nom_arme FROM armes ORDER BY RAND() LIMIT 1';

    $requete = $perite -> prepare($arm);	
	$requete -> bindValue(':armes', $armes, ARMITE3_TEXT);

    $result = $requete -> execute();
    
 
	while($adj = $result -> fetchArray(SQLITE3_ASSOC)) {
		echo '<li>'.$adj['nom_piece']." (id : {$adj['id_piece']})</li>";
	}

		
	
        

        echo "<br> <br><br><br><br><br><br>";
         if ($_GET["page"] == "retour")
          {
              include "index.php";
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

    <a href="index.php?page=index">retourr</a>
<nav>

</body>
</html>
<?php
$sqlite -> close();		
