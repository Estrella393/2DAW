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
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    //desplegable
    $stmt = $conn->prepare("SELECT cod_dpto, nombre_dpto FROM departamento");
    $stmt->execute();
    //tiene que ir obligatoriamente despues de excute, ya que utilizo los datos del "prepare" que solo ejecutara si pongo execute
    $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);//me da array de arrays cuyas claves son los nombres de las columnas. Con PDO::FETCH_BOTH:$datos[0]['cod_dpto'], $datos[0]['nom_dpto']  
        
    

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $seleccionDpto = limpiar($_POST["dpto"]);//aqui se usa el name, no el id
        $seleccionDNI = limpiar($_POST["dni"]);

        $conn->beginTransaction();//mejor dentro del if, asi solo se abre cuando hago POST
        
       

 
        $stmt3->execute();

        $conn->commit();

        echo "Se ha insertado correctamente";

        
        }
}
catch(PDOException $e)
{
    if ($conn != null && $conn->inTransaction()) {
        $conn->rollBack();
    }
    echo "Error:". $e->getMessage();
}
$conn = null;



?>

<HTML>
<HEAD> <TITLE> FORMULARIO BASE </TITLE>
</HEAD>
<BODY>
    <form name='alta' action=3empcambiodpto.php method='post'>

        
        <label for="dpto">Elige un departamento:</label>
        <select id="dpto" name="opciones">
        <?php 
        foreach ($datos as $dato) {
            $cod= $dato['cod_dpto'];
            echo "<option value=$cod>" .$dato['nombre_dpto']." </option>";
        }?>
        </select>

       

        <input type="submit" value="Alta empleado en otro departamento">

    </FORM>
</BODY>
</HTML>


