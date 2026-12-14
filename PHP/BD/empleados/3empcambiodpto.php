<?php 
//lo mismo de formularios iniciales pero cambiando la base de datos por empleados
// SHOW COLUMNS FROM empleado;
require_once "../funcionesGenerales/funciones.php";
require_once "../funcionesGenerales/funcionesConexion.php";

try {
    $conn=crearConn();
    
    //desplegables
    $desplegable1=crearInfoDesplegable("SELECT dni FROM empleado",$conn);//devuelven el value , nunca el texto visible
    $desplegable2=crearInfoDesplegable("SELECT cod_dpto, nombre_dpto FROM departamento", $conn);
       
    

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $seleccionDpto = limpiar($_POST["dpto"]);
        $seleccionDNI = limpiar($_POST["dni"]);
        $fechaHoy = date("Y-m-d");//FORMATO BD: YYYY-DD-
        

        $conn->beginTransaction();

        $stmt = $conn->prepare("UPDATE emple_depart SET fecha_fin= :fechaAlta_sql
        WHERE dni=:dni_sql");   //si cambiara varias veces de departamento deberia añadir AND fecha_fin IS NULL para que no se cambie en todos los antiguos departamentos                     

        $stmt->bindParam(':dni_sql', $seleccionDNI_sql);
        $stmt->bindParam(':fechaAlta_sql', $fechaHoy_sql);

        $seleccionDNI_sql = $seleccionDNI;
        $fechaHoy_sql = $fechaHoy;
    
        $stmt->execute();

        
        $stmt2 = $conn->prepare("INSERT INTO emple_depart (dni, cod_dpto, fecha_ini,fecha_fin)
                               VALUES (:dni_sql,:cod_dpto_sql, :fechaAlta_sql, null)");                        

        $stmt2->bindParam(':cod_dpto_sql', $seleccionDpto_sql);
        $stmt2->bindParam(':dni_sql', $seleccionDNI_sql);
        $stmt2->bindParam(':fechaAlta_sql', $fechaHoy_sql);

        
        // insertar
        $seleccionDpto_sql = $seleccionDpto;
        $seleccionDNI_sql = $seleccionDNI;
        $fechaHoy_sql = $fechaHoy;
    

        $stmt2->execute();
        commit($conn);

        echo "Se ha insertado correctamente";

        
        }
}
catch(PDOException $e)
{
    rollBack($conn);
    echo "Error:". $e->getMessage();
}
if (isset($conn)){//por si no se llegara a hacer la conexion
    $conn = null;
}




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


