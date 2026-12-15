
<?php

/*ESTRUCTURA ARRAY :
cada jugador tendrá
cartas
resultado
premio
*/
function limpiar($dato)
{
	$dato = trim($dato);
	$dato = stripslashes($dato);
	$dato = htmlspecialchars($dato);
	return $dato;
}



function myException($exception) {
    echo "Excepción capturada: " . $exception->getMessage();
}
set_exception_handler("myException");



function crearBaraja(){
    $cartas=["1","J","K","Q"];
    $palos=["C","D","P","T"];
    

    $baraja=[];
    foreach ($cartas as $carta){
        foreach ($palos as $palo){
            for ($i=1;$i<=2;$i++){
                $baraja[]=$carta.$palo.$i. ".PNG";
            }
        }
    }
    return $baraja;
} 


function repartir($baraja, $arrayJugadores){
    shuffle($baraja);
    $i=0;
    $arrayJugadoresCartas=[];
    foreach($arrayJugadores as $jugador){//solo para que se repita 4 veces, ya que no utilizo $jugador
        $i++;
        $repartidas=[];
        for ($j=0; $j<4; $j++){
            $elegida=array_pop($baraja);
            $repartidas[]=$elegida;
        }
       
        $arrayJugadoresCartas['jugador'.$i]=[
            "cartas"=>$repartidas
            ];
            //NO $arrayJugadoresCartas['jugador'.$i] = $repartidas;
    }
    return  $arrayJugadoresCartas;
}
function resultado($array){//las 4 cartas de cada jugador 
$cartas=[];
        foreach($array as $valor){
            $cartas[]=substr($valor,0,1);//quito el número y el .png
        }

        if ($cartas[0] == $cartas[1] &&
    $cartas[1] == $cartas[2] &&
    $cartas[2] == $cartas[3]){//php compara individualmente, devuleve boolean si sale:($cartas[0]==$cartas[1]==$cartas[2]==$cartas[3])
            return "Poker";
        }
        if (($cartas[0] == $cartas[1] && $cartas[1] == $cartas[2]) ||
        ($cartas[0] == $cartas[1] && $cartas[1] == $cartas[3]) ||
        ($cartas[0] == $cartas[2] && $cartas[2] == $cartas[3]) ||
        ($cartas[1] == $cartas[2] && $cartas[2] == $cartas[3])){//NO: ($cartas[0]||$cartas[1]==$cartas[2]||$cartas[3])
            return "Trío";
            }

        if (
        ($cartas[0] == $cartas[1] && $cartas[2] == $cartas[3]) ||
        ($cartas[0] == $cartas[2] && $cartas[1] == $cartas[3]) ||
        ($cartas[0] == $cartas[3] && $cartas[1] == $cartas[2])){
            return "Doble pareja";
        }//primero esto, ya que en "Doble pareja" incluye "Pareja"

        
        if ($cartas[0] == $cartas[1] ||
        $cartas[0] == $cartas[2] ||
        $cartas[0] == $cartas[3] ||
        $cartas[1] == $cartas[2] ||
        $cartas[1] == $cartas[3] ||
        $cartas[2] == $cartas[3]){
            return"Pareja";
        }
        return "Nada";
        //si no estra en ninguno devuleve null

}//OTRA FORMA: array_count_values($cartas) cuenta repeticiones y ordenar con sort()
function jugar($arrayJugadoresCartas){
    foreach($arrayJugadoresCartas as $clave=>$jugador){
        $resultado = resultado($jugador["cartas"]);
        //recordar poner el nombre del array asociativo$resultado=resultado($arrayJugadoresCartas);
        $arrayJugadoresCartas[$clave] = [
        'cartas' => $jugador['cartas'],
        'resultado' => $resultado
        ];

    }
    return $arrayJugadoresCartas;
}

function calcularPremio($arrayJugadoresCartas, $apuesta){
$jugadores=jugar($arrayJugadoresCartas);
$premioTotal = 0;//calculo el premio entre todos, para eso voy sumando con +=
foreach ($jugadores as $clave=>$jugador){
    if ($jugadores[$clave]["resultado"]=="Poker"){
        $premioTotal+=$apuesta;
    }
    else if ($jugadores[$clave]["resultado"]=="Trío"){
        $premioTotal+=0.7*$apuesta;
    }
    else if ($jugadores[$clave]["resultado"]=="Doble pareja"){
        $premioTotal+=0.7*$apuesta;
    }
    else if ($jugadores[$clave]["resultado"]=="Pareja"){
        $premioTotal+=0.7*$apuesta;
    }
    else{
        $premio=0;
    }
}
return $premioTotal;
}
/*foreach ($arrayJugadoresCartasPuntuacion as $jugador){//o:as $jugador => $datos y acceder con $datos['puntuacion']
   foreach ($jugador['puntuacion'] as $puntuaciones) { */



function calcularPremioIndividual($arrayJugadoresCartas,$apuesta) {
$premioTotal=calcularPremio($arrayJugadoresCartas, $apuesta) ;   
$numGanadores = 0;
$premioIndividual = 0;
$arrayCompleto = [];
foreach ($arrayJugadoresCartas as $clave => $jugador){
    if ($jugador['resultado']!="Nada")  {
        $numGanadores++;
        $arrayJugadoresCartas[$clave]["ganador"] = true;
    }
    else {
        $arrayJugadoresCartas[$clave]['ganador'] = false;
    }
}
if ($numGanadores>0) {//sino, se queda como esta inicializada en 0
    $premioIndividual = $premioTotal/$numGanadores;
}
foreach ($arrayJugadoresCartas as $jugador => $datos) {
$premio = 0;
    if ($datos['ganador']) {
        $premio = $premioIndividual;
    }
    $arrayCompleto[$jugador] = [
        'cartas' => $datos['cartas'],
        'resultado' => $datos['resultado'],
        'ganador' => $datos['ganador'],
        'premio' => $premio
        ];
}
return $arrayCompleto;
} 

/*NOTA FUNCION ISSET 
$var = "Hello";
if (isset($var)) {
    echo "Variable is set."; // Output: Variable is set.
}
$var = null;
if (!isset($var)) {
    echo "Variable is not set."; // Output: Variable is not set.
}
$arr = ['key' => 'value'];
if (isset($arr['key'])) {
    echo "Array element exists."; // Output: Array element exists.
}
unset($arr['key']);
if (!isset($arr['key'])) {
    echo "Array element removed."; // Output: Array element removed.
}


*/

?>
