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
        
   

        $stmt = $conn->prepare("SELECT nombre FROM empleado emp,emple_depart trabajo
        WHERE emp.dni=trabajo.dni AND trabajo.cod_dpto = :cod_dpto AND trabajo.fecha_fin IS NULL");               
        
        $stmt->bindParam(':cod_dpto_sql', $seleccionDpto_sql);
        $seleccionDpto_sql = $seleccionDpto;

        $stmt->execute();

        $stmt->setFetchMode(PDO::FETCH_ASSOC);
	    $resultado=$stmt->fetchAll();
        
	    foreach($resultado as $fila) {
            echo "Empleado: " .$fila["nombre"]."<br>";
        }

        
        }
}
catch(PDOException $e)
{
    rollBack($conn);
    echo "Error:". $e->getMessage();
}
if ($conn!=){//por si no se llegara a hacer la conexion  if (isset($conn))
    $conn = null;
}




?>

<HTML>
<HEAD> <TITLE> FORMULARIO BASE </TITLE>
</HEAD>
<BODY>
    <form name='alta' action=4emplistadpto.php method='post'>

         <label for="dpto">Elige el nuevo departamento:</label>
        <select id="dpto" name="dpto">
        <?php 
        crearDesplegable($desplegable2,"cod_dpto","nombre_dpto");
        ?>
        </select>

        <input type="submit" value="Listado de empleados departamento">

    </FORM>
</BODY>
</HTML>


