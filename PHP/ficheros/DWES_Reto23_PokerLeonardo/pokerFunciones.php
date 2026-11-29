
<?php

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
            return "Trio";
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
        

}//OTRA FORMA: array_count_values($cartas) cuenta repeticiones y ordenar con sort()
function jugar($arrayJugadoresCartas){
    foreach($arrayJugadoresCartas as $clave=>$jugador){
        $resultado = resultado($jugador["cartas"]);//recordar poner el nombre del array asociativo$resultado=resultado($arrayJugadoresCartas);
        $arrayJugadoresCartas[$clave]["resultado"] = $resultado;

    }
    return $arrayJugadoresCartas;
}



?>