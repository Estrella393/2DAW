<?php 

require_once "../../funcionesGenerales/funciones.php";




if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$cod = limpiar($_POST["cod"]);
	$nombre = limpiar($_POST["nombre"]);

	##MySQLi Procedural
    $servername = "localhost";
    $username = "root";
    $password = "";
	$dbname = "empresa";
    // Create connection
    $conn = mysqli_connect($servername, $username, $password, $dbname);
    // Check connection
    if (!$conn) {
    	die("Error de conexión: " . mysqli_connect_error());
    }
    $sql = "INSERT INTO departamento(cod_dpto,nom_dpto)
    VALUES ('$cod', '$nombre')";//poner comillas en los varchar pq si no piensa que es una columna
    if (mysqli_query($conn, $sql)) {
    	echo "Se ha añadido el departamento ";
    } else {
    	echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }



    mysqli_close($conn);

    	


    
}