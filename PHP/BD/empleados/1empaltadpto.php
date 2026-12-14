<?php 


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once "../funcionesGenerales/funciones.php";
    $servername = "localhost";
    $username = "root";
    $password = "";//contraseña casa: vincivinci
    $dbname = "empleados";

    #utilizar siempre POO (sirve para todas las bases de datos)


    try {
        $nombre = limpiar($_POST["nombre"]);

        //1. Conexión
        //creamos objeto de conexión PDO,
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $conn->beginTransaction();

        $stmt1 = $conn->prepare("SELECT count(*) FROM departamento");
        $stmt1->execute();
        $num = $stmt1->fetchColumn();//para sacar la columna actual, en este caso solo es un valor. Si quisiera usar FETCH_ASSOC tendria que crear un alias
        $cod="D".str_pad($num+1, 3, '0',STR_PAD_LEFT);
        
        //2. prepare sql and bind parameters
        $stmt2 = $conn->prepare("INSERT INTO departamento (cod_dpto,nombre_dpto) 
        						VALUES ('$cod',:nom_dpto)");//COMILLAS PORQUE ES STRING
        //decido no poner bind con $cod porque es un valor que yo cree, pero podria hacerlo
        $stmt2->bindParam(':nom_dpto', $nom_dpto);

        // insert a row
        $nom_dpto = $nombre;
        $stmt2->execute();//ejecuta la consulta con los valores enlazados

        $conn->commit();

        echo "Se ha insertado correctamente";
    }
    catch(PDOException $e)
    {
        echo "Error:". $e->getMessage();
    }
    $conn = null;

}

?>
<HTML>
<HEAD> <TITLE> FORMULARIO BASE </TITLE>
</HEAD>
<BODY>

<form name='alta' action=1empaltadpto.php method='post'>

<label for="nombre">Nombre:</label>
<input id="nombre" name='nombre' type='text' size=15><br>


<input type="submit" value="Alta departamento">

</FORM>
</BODY>
</HTML>
