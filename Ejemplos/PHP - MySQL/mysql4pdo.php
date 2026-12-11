<?php
/*SELECTs - mysql PDO*/
/*el metodo mas importante*/
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "empresa";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $conn->prepare("SELECT cod_dpto, nom_dpto FROM departamento");
    $stmt->execute();

    // set the resulting array to associative
     $stmt->setFetchMode(PDO::FETCH_ASSOC);
	 $resultado=$stmt->fetchAll();
	 foreach($resultado as $row) {
        echo "Codigo dpto: " . $row["cod_dpto"]. " - Nombre: " . $row["nom_dpto"]. "<br>";
        $dep=$row["cod_dpto"];
        $stmt2 = $conn->prepare("SELECT empleado FROM departamento_empleado WHERE cod_dpto=$dep");
         $stmt2->setFetchMode(PDO::FETCH_ASSOC);
        $resultado2=$stmt2->fetchAll();
        foreach($resultado2 as $row2) {
            echo "Empleado: " . $row2["empleado"]. "<br>";
        }
     }


    
}
catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
$conn = null;

?>
