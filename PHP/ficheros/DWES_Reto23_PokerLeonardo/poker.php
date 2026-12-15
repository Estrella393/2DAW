<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Resultado de la partida — Siete y Media</title>
<link rel="stylesheet" href="./bootstrap.min.css">
</head>

<body>
<main class="shell">
<header class="banner"><h1>Poker</h1><p>Reto 2.2 · Resultado de la partida</p></header>
<section class="panel">
	
	<h2>Resulado</h2>
    <?php
    require "pokerFunciones.php";


    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre1=limpiar($_POST["nombre1"]);
    $nombre2=limpiar($_POST["nombre2"]);
    $nombre3=limpiar($_POST["nombre3"]);
    $nombre4=limpiar($_POST["nombre4"]);
    $bote=limpiar($_POST["bote"]);
    
    
    $baraja=crearBaraja();
    //var_dump($baraja);

    $jugadores=[$nombre1, $nombre2, $nombre3, $nombre4];

    $repartidas=repartir($baraja, $jugadores);

   // var_dump($repartidas);
    $partida=jugar($repartidas);

    var_dump($partida);
    echo "<br>";
    $arrayCompleto=calcularPremioIndividual($partida,$bote);

    var_dump($arrayCompleto);






    }






?>
</main>
</body>
</html>