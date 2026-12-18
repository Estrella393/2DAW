<?php
function crearConn(){
    $servername = "localhost";
    $username = "root";
    $password = "";//casa: vincivinci  inst:""
    $dbname = "empleados";
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $conn;
}

function commit($conn){
    $conn->commit();
}

function rollBack($conn){
    if ($conn != null && $conn->inTransaction()) {
        $conn->rollBack();
    }
}


function crearInfoDesplegable($select,$conn){
    //o estop o pasarlo como parametro, pero no se puede quedar null
    $stmt = $conn->prepare($select);
    $stmt->execute();
    $desplegable = $stmt->fetchAll(PDO::FETCH_ASSOC);//Con PDO::FETCH_BOTH:$datos[0]['cod_dpto'], $datos[0]['nom_dpto'] 
    return $desplegable; 
}

function crearDesplegable($desplegable, $valor, $texto=null){
    if($texto==null){
        foreach ($desplegable as $dato) {
                $value= $dato[$valor];
                echo "<option value=".$value.">" .$value." </option>";
        }
    }
    else{
        foreach ($desplegable as $dato) {
                $value= $dato[$valor];
                $contenido= $dato[$texto];
                echo "<option value=".$value.">" .$contenido." </option>";
        }
    }

}


?>