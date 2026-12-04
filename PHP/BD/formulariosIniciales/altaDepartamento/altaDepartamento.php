<?php 


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once "../../funcionesGenerales/funciones.php";

    #utilizar siempre POO (sirve para todas las bases de datos)


    $servername = “localhost”;
    $username = “root”;
    $password = “”;
    $dbname = “empresa”;

    try {
        $cod = limpiar($_POST[“cod”]);
        $nombre = limpiar($_POST[“nombre”]);

        //1. Conexión
        $conn = new PDO(“mysql:host=$servername;dbname=$dbname”, $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->beginTransaction();
        //2. prepare sql and bind parameters
        $stmt = $conn->prepare("INSERT INTO departamento (cod_dpto,nom_dpto) 
        						VALUES (:cod_dpto,:nom_dpto)");
        $stmt->bindParam(':cod_dpto', $cod_dpto);
        $stmt->bindParam(':nom_dpto', $nom_dpto);

        // insert a row
        $cod_dpto = $cod;
        $nom_dpto = $nombre
        $stmt->execute();

        $conn->commit();

        echo "New records created successfully";
    }
    catch(PDOException $e)
    {
        echo “Error: “ . $e->getMessage();
    }
    $conn = null;

}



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