<?php 


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once "../../funcionesGenerales/funciones.php";
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "empresa";

    #utilizar siempre POO (sirve para todas las bases de datos)


    try {
        $cod = limpiar($_POST["cod"]);
        $nombre = limpiar($_POST["nombre"]);

        //1. Conexión
        //creamos objeto de conexión PDO,
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        //cambiar atributo para que si falla lance una exception (que ira posteriormente al catch)
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $conn->beginTransaction();

        //2. prepare sql and bind parameters
        //primeramte sin valores
        $stmt = $conn->prepare("INSERT INTO departamento (cod_dpto,nom_dpto) 
        						VALUES (:cod_dpto,:nom_dpto)");//puntos solo en el nombre del marcador
        $stmt->bindParam(':cod_dpto', $cod_dpto);
        $stmt->bindParam(':nom_dpto', $nom_dpto);

        // insert a row
        //aqui es donde añadimos los valores
        $cod_dpto = $cod;
        $nom_dpto = $nombre;
        $stmt->execute();//ejecuta la consulta con los valores enlazados

        $conn->commit();

        echo "New records created successfully";
    }
    catch(PDOException $e)
    {
        echo "Error:". $e->getMessage();
    }
    $conn = null;

}



