<?php 
//lo mismo de formularios iniciales pero cambiando la base de datos por empleados
// SHOW COLUMNS FROM empleado;
require_once "../funcionesGenerales/funciones.php";
$servername = "localhost";
$username = "root";
$password = "vincivinci";
$dbname = "empleados";

try {
    //1. Conexión
    //creamos objeto de conexión PDO,
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    //desplegable
    
    $stmt = $conn->prepare("SELECT cod_dpto, nombre_dpto FROM departamento");
    var_dump($conn->inTransaction());
    $stmt->execute();
    var_dump($conn->inTransaction());
    var_dump($conn->getAttribute(PDO::ATTR_AUTOCOMMIT));
var_dump($conn->inTransaction());
    //tiene que ir obligatoriamente despues de excute, ya que utilizo los datos del "prepare" que solo ejecutara si pongo execute
    $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);//me da array de arrays cuyas claves son los nombres de las columnas. Con PDO::FETCH_BOTH:$datos[0]['cod_dpto'], $datos[0]['nom_dpto']  

    

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
       
        $dni = limpiar($_POST["dni"]);
        $nombre = limpiar($_POST["nombre"]);
        $ape1 = limpiar($_POST["ape1"]);
        $fechaNac = limpiar($_POST["fechaNac"]);
        $salario = limpiar($_POST["salario"]);

        $seleccionDpto = limpiar($_POST["opciones"]);//aqui se usa el name, no el id
        $fechaAlta = limpiar($_POST["fechaAlta"]);

        $conn->beginTransaction();//mejor dentro del if, asi solo se abre cuando hago POST
     
        

        //insertar
        $stmt2 = $conn->prepare("INSERT INTO empleado (dni, nombre, apellidos, salario, fecha_nac)
        						VALUES (:dni_sql, :nombre_sql, :ape1_sql, :salario_sql, :fechaNac_sql)");
 
        $stmt2->bindParam(':dni_sql', $dni_sql);
        $stmt2->bindParam(':nombre_sql', $nombre_sql);
        $stmt2->bindParam(':ape1_sql', $ape1_sql);
        $stmt2->bindParam(':fechaNac_sql', $fechaNac_sql);
        $stmt2->bindParam(':salario_sql', $salario_sql);

        //SHOW COLUMNS FROM emple_depart;
        $stmt3 = $conn->prepare("INSERT INTO emple_depart (dni, cod_dpto, fecha_ini,fecha_fin)
                                VALUES (:dni_sql,:cod_dpto_sql, :fechaAlta_sql, null)");                        

        $stmt3->bindParam(':cod_dpto_sql', $cod_dpto_sql);
        $stmt3->bindParam(':dni_sql', $dni_sql);
        $stmt3->bindParam(':fechaAlta_sql', $fechaAlta_sql);


        // insertar
        $dni_sql = $dni;
        $nombre_sql = $nombre;
        $ape1_sql = $ape1;
        $fechaNac_sql = $fechaNac;
        $salario_sql = $salario;

        $cod_dpto_sql= $seleccionDpto;
        $fechaAlta_sql = $fechaAlta;//no pongo de nuveo dni

        $stmt2->execute();
        $stmt3->execute();

        $conn->commit();

        echo "Se ha insertado correctamente";

        
        }
}
catch(PDOException $e)
{
    if ($conn != null && $conn->inTransaction()) {//necesario pq Excepción capturada: There is no active transaction
        //o isset($conn)
        $conn->rollBack();
    }
    echo "Error:". $e->getMessage()."<br>";
    echo "Línea: ".$e->getLine(). " en ".$e->getFile(). "<br>";
}
$conn = null;//posible mejora: meterlo dentro de un if (isset($conn) por si la conexión no se llega a producir



?>

<HTML>
<HEAD> <TITLE> FORMULARIO BASE </TITLE>
</HEAD>
<BODY>
    <form name='alta' action=2empaltaemp.php method='post'>

        <label for="dni">DNI:</label>
        <input id='dni' name='dni' type='text' size=15><br>

        <label for="nombre">Nombre:</label>
        <input id='nombre' name='nombre' type='text' size=15><br>

        <label for="ape1">Primer apellido:</label>
        <input id='ape1' name='ape1' type='text' size=15><br>

        <label for="fechaNac">Fecha de nacimiento: </label><!--por defecto es formato  AAAA-MM-DD -->
        <input id='fechaNac' name='fechaNac' type="date" size=15><br>

        <label for="salario">Salario: </label>
        <input id='salario' name='salario' type="number" size=15><br>

        <label for="dpto">Elige un departamento:</label>
        <select id="dpto" name="opciones">
        <?php 
        foreach ($datos as $dato) {
            $cod= $dato['cod_dpto'];
            echo "<option value=$cod>" .$dato['nombre_dpto']." </option>";
        }?>
        </select>

        <label for="fechaAlta">Fecha de alta: </label><!--por defecto es formato  AAAA-MM-DD -->
        <input name='fechaAlta' type="date" size=15><br>


        <input type="submit" value="Alta empleado">

    </FORM>
</BODY>
</HTML>


