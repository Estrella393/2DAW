<?php 
//lo mismo de formularios iniciales pero cambiando la base de datos por empleados
// SHOW COLUMNS FROM empleado;
require_once "../funcionesGenerales/funciones.php";
require_once "../funcionesGenerales/funcionesConexion.php";

try {
    $conn=crearConn();
    
    //desplegables
    $desplegable1=crearInfoDesplegable("SELECT dni FROM empleado",$conn);
    $desplegable2=crearInfoDesplegable("SELECT cod_dpto, nombre_dpto FROM departamento", $conn);
       
    

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $seleccionDpto = limpiar($_POST["dpto"]);
        $seleccionDNI = limpiar($_POST["dni"]);

        /*$conn->beginTransaction();//mejor dentro del if, asi solo se abre cuando hago POST
        
       

 


        $conn->commit();

        echo "Se ha insertado correctamente";*/

        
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

        <label for="dpto">Elige el empleado:</label>
        <select id="dpto" name="dni">
        <?php 
        crearDesplegable($desplegable1,"dni" );
        /*
        foreach ($desplegable1 as $dato) {
            $dni= $dato['dni'];
            echo "<option value=".$dato['dni'].">" .$dato['dni']." </option>";
        }*/?>
        </select>


        
        <label for="dpto">Elige el nuevo departamento:</label>
        <select id="dpto" name="dpto">
        <?php 
        crearDesplegable($desplegable2,"cod_dpto","nombre_dpto");
        /*foreach ($desplegable2 as $dato) {
            $cod= $dato['cod_dpto'];
            echo "<option value=$cod>" .$dato['nombre_dpto']." </option>";
        }*/?>
        </select>

       

        <input type="submit" value="Alta empleado en otro departamento">

    </FORM>
</BODY>
</HTML>


