<?php
// ===============================
//  PROYECTO: LAS CABRAS DE SATURNO
// ===============================
//
// Contexto: La colonia Capra Majoris, en los anillos de Saturno,
// ha sido impactada por bolas de queso ardiente procedentes del
// cinturón de Meteorquesos. Este programa ayudará a los técnicos
// a analizar los daños y calcular las pérdidas (y ganancias).
//
// Simbología del mapa ($capraMajoris):
// "0" -> terreno rocoso
// "~" -> atmósfera de metano
// "C" -> zona habitada (corrales de cabras)
//
// Los impactos se almacenan en el array $impacts
// como coordenadas [fila, columna].
//
// =========================================
// MAPA ORIGINAL DE CAPRA MAJORIS
// =========================================

$capraMajoris = [
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', 'C', '0', 'C', '0', '0', 'C', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '0', 'C', '0', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'C', 'C', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'C', '0', '0', 'C', 'C', 'C', '0', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '0', '0', '0', 'C', '0', 'C', 'C', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', 'C', '0', '0', '~'],
    ['~', '~', '~', '~', '~', '~', '0', '0', 'C', '0', '0', '0', 'C', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~'],
    ['~', '~', '~', '~', '~', '0', '0', 'C', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~'],
    ['~', '~', '~', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~'],
    ['~', '0', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', 'C', '0', '0', '0', '0', '0', 'C', '0', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', '0', 'C', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', 'C', 'C', 'C', '0', '0', 'C', '0', '0', '0', '~', '~', '~'],
    ['~', '~', '~', '~', '0', 'C', 'C', '0', '0', 'C', '0', '0', '0', 'C', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '0', 'C', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', 'C', '0', '0', '0', '0', '0', 'C', '0', 'C', '0', '0', '0', '~'],
    ['~', '~', '~', '0', 'C', '0', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', 'C', '0', '0', 'C', '0', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '0', '0', '0', '0', 'C', '0', '0', '0', '0', 'C', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~']
];

// Coordenadas [fila, columna] de los impactos de queso
$impacts = [
    [20, 4],
    [2, 13],
    [13, 12],
    [3, 17],
    [2, 13],
    [5, 19],
    [6, 18],
    [5, 2],
    [20, 13],
    [9, 7],
    [5, 9],
    [15, 16],
    [16, 13],
    [16, 9],
    [16, 0],
    [3, 19],
    [19, 8],
    [1, 16],
    [18, 4],
    [21, 23],
    [7, 17],
    [22, 15],
    [21, 6],
    [14, 8],
    [12, 23],
    [7, 7],
    [22, 4],
    [3, 21],
    [2, 3],
    [8, 11],
    [0, 4],
    [7, 21],
    [11, 4],
    [7, 15],
    [6, 17],
    [5, 19],
    [4, 19],
    [4, 7],
    [23, 21],
    [15, 20],
    [2, 9],
    [21, 2],
    [1, 13],
    [7, 10],
    [21, 5],
    [13, 17],
    [2, 14],
    [11, 14],
    [22, 17],
    [18, 22],
    [2, 23],
    [3, 1],
    [18, 6],
    [17, 12],
    [18, 18],
    [20, 2],
    [3, 14],
    [11, 21],
    [6, 5],
    [6, 2],
    [12, 23],
    [18, 18],
    [21, 6],
    [10, 12],
    [5, 4],
    [16, 19],
    [8, 10],
    [12, 21],
    [15, 1],
    [20, 14],
    [3, 20],
    [6, 19],
    [20, 13],
    [15, 4],
    [10, 2],
    [5, 16],
    [20, 1],
    [12, 13],
    [11, 5],
    [12, 14],
    [8, 3],
    [6, 8],
    [19, 7],
    [16, 9],
    [13, 20],
    [3, 5],
    [1, 0],
    [20, 14],
    [12, 21],
    [12, 16],
    [15, 7],
    [9, 1],
    [1, 18],
    [20, 6],
    [8, 6],
    [22, 1],
    [10, 22],
    [19, 19],
    [7, 16],
    [8, 8]
];


// =========================================
// ESCRIBE AQUÍ LA DEFINICIÓN DE LAS FUNCIONES
// =========================================



//////////////////EJERCICIO 1///////////////////////

    function mostrarMapa($mapa){

        foreach ($mapa as $fila) {
            
            foreach ($fila as $campo) {
                echo $campo;
            }

            echo "<br>";
        }

        return $mapa;
    }

//////////////////EJERCICIO 2///////////////////////


    function habitadasAfectadas($mapa, $impactos){

        foreach ($impactos as $impacto) {
            $x= $impacto[0];
            $y= $impacto[1];

            if ($mapa[$x][$y] == "C") {
                $mapa[$x][$y] = "Q";
            }
        }

        return $mapa;
    }


//////////////////EJERCICIO 3///////////////////////

    function numCabrasAfectadas($mapa){

        $contadorQuesificados= 0;
        $cabrasPorZona = 3000;

        foreach ($mapa as $fila) {
            
            foreach ($fila as $campo) {
                if ($campo == "Q"){
                    $contadorQuesificados++;
                }
            }
        }

        $totalCabrasAfect= $contadorQuesificados * $cabrasPorZona;
        $litrosDesodorante= $totalCabrasAfect * 0.01;

        $numLitrosCabras=[];
        $numLitrosCabras[0]=$totalCabrasAfect;
        $numLitrosCabras[1]=$litrosDesodorante;


        return $numLitrosCabras;

    }

//////////////////EJERCICIO 4///////////////////////

function mapaDañosTotales($mapa, $impactos) {

    foreach ($impactos as $impacto) {

        $x = $impacto[0];
        $y = $impacto[1]; 


        if ($mapa[$x][$y] == "0") {
            $mapa[$x][$y] = "X"; 

        } elseif ($mapa[$x][$y] == "~") {
            $mapa[$x][$y] = "S"; 
        }

    }

    return $mapa;
}


//////////////////EJERCICIO 5///////////////////////

    function costesDaño($mapa){

        $coste=0;

        foreach ($mapa as $fila) {

            foreach ($fila as $campo){

                if ($campo == "X") {

                    $coste= $coste + 75000;

                } elseif ($campo == "Q") {

                    $coste= $coste + 250000;
                }
            }
        }

        return $coste;
    }

//////////////////EJERCICIO 6.1///////////////////////

    function atmosferaPresente($mapa){

        $contadorAtmosfera= 0;

        foreach ($mapa as $fila) {
            
            foreach ($fila as $campo) {
                
                if ($campo == "~" || $campo == "S") {
                    
                    $contadorAtmosfera++;

                }
            }

        }

        return $contadorAtmosfera;
    }


//////////////////EJERCICIO 6.2///////////////////////

    function atmosferaAfectada($mapa){

        $contadorAtmAfectada= 0;

        foreach ($mapa as $fila){

            foreach ($fila as $campo) {
                
                if ($campo == "S") {
                    
                    $contadorAtmAfectada++;

                }
            }
        }

        return $contadorAtmAfectada;
    }
    

//////////////////EJERCICIO 7///////////////////////

    function recaudacionPeces($mapa){

        $totalPecesAtm= 1000;
        $precioKg= 7;

        $totalAtm= atmosferaPresente($mapa);
        $atmAfectada= atmosferaAfectada($mapa);

        $pecesPorCampo= ($totalPecesAtm * 1000) / $totalAtm;
        $recaudacionPeces= $atmAfectada * $pecesPorCampo * $precioKg;

        return $recaudacionPeces;

    }







// =========================================
// ESCRIBE AQUÍ TU PROGRAMA PRINCIPAL
// =========================================

//////////////////EJERCICIO 1///////////////////////
    echo "<h2>🌌Mapa original de Capra Majoris</h2>";
    mostrarMapa($capraMajoris);
    echo "<br>";

//////////////////EJERCICIO 2///////////////////////
    echo "<h2>💥Corrales quesificados</h2>";
    $mapaModificado=habitadasAfectadas($capraMajoris, $impacts);
    mostrarMapa($mapaModificado);
    echo "<br>";

//////////////////EJERCICIO 3///////////////////////
    $cabAfectadasYDesodorante =numCabrasAfectadas($mapaModificado);
    echo "🐐 Cabras afectadas: " . "<strong>$cabAfectadasYDesodorante[0]</strong> <br>";
    echo "🧴 Litros de desodorante anticheddar: " . "<strong>$cabAfectadasYDesodorante[1] L</strong> <br>";


//////////////////EJERCICIO 4///////////////////////
    $mapaFinal= mapaDañosTotales($mapaModificado, $impacts);
    echo "<h2>🔧 Mapa de daños totales</h2>";
    mostrarMapa($mapaFinal);
    echo "<br>";

//////////////////EJERCICIO 5///////////////////////
    $costeTotal= costesDaño($mapaFinal);
    echo "💸 Coste total de limpieza: <strong>" . number_format($costeTotal ,0, ',', '.') . " €</strong>";
    echo "<br>";

//////////////////EJERCICIO 7///////////////////////
    $totalRecaudacion= recaudacionPeces($mapaFinal);
    $costeTotal =costesDaño($mapaFinal);
    $diferencia = $costeTotal - $totalRecaudacion;
    echo "🐟 Recaudación ONG Cocineros Cósmicos: <strong>" . number_format($totalRecaudacion, 0, ',', '.') . " €</strong><br>";
    echo "🧾 <strong> Daños netos estimados: </strong>" . number_format($diferencia, 0, ',' , '.') . " €";
?>