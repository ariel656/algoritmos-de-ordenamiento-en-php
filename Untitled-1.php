<?php
// =====================================================================
// ALGORITMOS DE ORDENAMIENTO EN PHP
// - Bubble Sort: ordena números (descendente)
// - Merge Sort: ordena palabras alfabéticamente
// - Insertion Sort: ordena nombres alfabéticamente
// =====================================================================

echo "=========================================\n";
echo "  ALGORITMOS DE ORDENAMIENTO EN PHP\n";
echo "=========================================\n\n";

// ---------------------------------------------------------------------
// 1. BUBBLE SORT - Ordenar números de forma descendente
// ---------------------------------------------------------------------
echo "1️⃣ BUBBLE SORT (Números, orden descendente)\n";

function bubbleSortDescendente(&$array) {
    $n = count($array);
    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($array[$j] < $array[$j + 1]) {
                // Intercambio de valores
                $temp = $array[$j];
                $array[$j] = $array[$j + 1];
                $array[$j + 1] = $temp;
            }
        }
    }
}

$numeros = [5, -2, 9, 1, -2, 5, 0, -10];

echo "Antes de ordenar:\n";
print_r($numeros);

bubbleSortDescendente($numeros);

echo "Después de ordenar (descendente):\n";
print_r($numeros);

echo "\n";

// ---------------------------------------------------------------------
// 2. MERGE SORT - Ordenar palabras alfabéticamente
// ---------------------------------------------------------------------
echo "2️⃣ MERGE SORT (Palabras, orden alfabético)\n";

function mergeSort($array) {
    if (count($array) <= 1) {
        return $array;
    }

    $medio = intval(count($array) / 2);
    $izquierda = array_slice($array, 0, $medio);
    $derecha = array_slice($array, $medio);

    $izquierda = mergeSort($izquierda);
    $derecha = mergeSort($derecha);

    return merge($izquierda, $derecha);
}

function merge($izquierda, $derecha) {
    $resultado = [];

    while (count($izquierda) > 0 && count($derecha) > 0) {
        // Comparación ignorando mayúsculas y minúsculas
        if (strtolower($izquierda[0]) <= strtolower($derecha[0])) {
            $resultado[] = array_shift($izquierda);
        } else {
            $resultado[] = array_shift($derecha);
        }
    }

    return array_merge($resultado, $izquierda, $derecha);
}

$palabras = ["pera", "Manzana", "banana", "kiwi", "aguacate", "Banana"];

echo "Antes de ordenar:\n";
print_r($palabras);

$palabrasOrdenadas = mergeSort($palabras);

echo "Después de ordenar (alfabéticamente):\n";
print_r($palabrasOrdenadas);

echo "\n";

// ---------------------------------------------------------------------
// 3. INSERTION SORT - Ordenar nombres alfabéticamente
// ---------------------------------------------------------------------
echo "3️⃣ INSERTION SORT (Nombres, orden alfabético)\n";

function insertionSort(&$array) {
    $n = count($array);
    for ($i = 1; $i < $n; $i++) {
        $actual = $array[$i];
        $j = $i - 1;

        // Comparación ignorando mayúsculas/minúsculas
        while ($j >= 0 && strtolower($array[$j]) > strtolower($actual)) {
            $array[$j + 1] = $array[$j];
            $j--;
        }

        $array[$j + 1] = $actual;
    }
}

$nombres = ["Carlos", "ana", "Pedro", "maria", "Luis", "Ana"];

echo "Antes de ordenar:\n";
print_r($nombres);

insertionSort($nombres);

echo "Después de ordenar (alfabéticamente):\n";
print_r($nombres);

echo "\n";
echo "=========================================\n";
echo "    FIN DEL PROGRAMA DE ORDENAMIENTO\n";
echo "=========================================\n";
?>
