<?php

/* =========================
   MATRIX DECLARATION
   ========================= */

$matrixA = [
    [1,2,3],
    [4,5,6],
    [7,8,9]
];

$matrixB = [
    [9,8,7],
    [6,5,4],
    [3,2,1]
];

/* =========================
   EXERCISE A - NESTED FOREACH
   ========================= */

echo "<h2>Exercise A - Nested foreach Traversal</h2>";

foreach ($matrixA as $i => $row) {
    foreach ($row as $j => $value) {
        echo "[$i][$j]=$value ";
    }
    echo "<br>";
}

echo "<p><strong>Grid Format:</strong><br>";
foreach ($matrixA as $row) {
    foreach ($row as $value) {
        echo $value . " ";
    }
    echo "<br>";
}
echo "</p>";


/* =========================
   EXERCISE B - NESTED FOR LOOP
   ========================= */

echo "<h2>Exercise B - Nested for Loop Traversal</h2>";

for ($i = 0; $i < count($matrixA); $i++) {
    for ($j = 0; $j < count($matrixA[$i]); $j++) {
        echo "[$i][$j]=" . $matrixA[$i][$j] . " ";
    }
    echo "<br>";
}

echo "<p><strong>Grid Format:</strong><br>";
for ($i = 0; $i < count($matrixA); $i++) {
    for ($j = 0; $j < count($matrixA[$i]); $j++) {
        echo $matrixA[$i][$j] . " ";
    }
    echo "<br>";
}
echo "</p>";


/* =========================
   EXERCISE C - MATRIX ADDITION
   ========================= */

echo "<h2>Exercise C - Matrix Addition</h2>";

$matrixC = [];
$totalSum = 0;

for ($i = 0; $i < count($matrixA); $i++) {
    for ($j = 0; $j < count($matrixA[$i]); $j++) {
        $matrixC[$i][$j] = $matrixA[$i][$j] + $matrixB[$i][$j];
        $totalSum += $matrixC[$i][$j];
    }
}

// Print result
echo "<p><strong>Matrix C (A + B):</strong><br>";
for ($i = 0; $i < count($matrixC); $i++) {
    for ($j = 0; $j < count($matrixC[$i]); $j++) {
        echo $matrixC[$i][$j] . " ";
    }
    echo "<br>";
}
echo "</p>";

echo "<p>Total sum of elements = $totalSum</p>";


/* =========================
   EXERCISE D - MATRIX TRANSPOSE
   ========================= */

echo "<h2>Exercise D - Matrix Transpose</h2>";

$transposed = [];

for ($i = 0; $i < count($matrixA); $i++) {
    for ($j = 0; $j < count($matrixA[$i]); $j++) {
        $transposed[$j][$i] = $matrixA[$i][$j];
    }
}

// Print original
echo "<p><strong>Original Matrix:</strong><br>";
for ($i = 0; $i < count($matrixA); $i++) {
    for ($j = 0; $j < count($matrixA[$i]); $j++) {
        echo $matrixA[$i][$j] . " ";
    }
    echo "<br>";
}
echo "</p>";

// Print transpose
echo "<p><strong>Transposed Matrix:</strong><br>";
for ($i = 0; $i < count($transposed); $i++) {
    for ($j = 0; $j < count($transposed[$i]); $j++) {
        echo $transposed[$i][$j] . " ";
    }
    echo "<br>";
}
echo "</p>";

echo "<p>Answer: Transpose of an M×N matrix is N×M.</p>";


/* =========================
   EXERCISE E - ROW & COLUMN STATS
   ========================= */

echo "<h2>Exercise E - Row & Column Statistics</h2>";

$rows = count($matrixA);
$cols = count($matrixA[0]);

// Row sums
echo "<p><strong>Row Sums:</strong><br>";
for ($i = 0; $i < $rows; $i++) {
    $rowSum = 0;
    for ($j = 0; $j < $cols; $j++) {
        $rowSum += $matrixA[$i][$j];
    }
    echo "Row $i sum = $rowSum<br>";
}
echo "</p>";

// Column sums
echo "<p><strong>Column Sums:</strong><br>";
for ($j = 0; $j < $cols; $j++) {
    $colSum = 0;
    for ($i = 0; $i < $rows; $i++) {
        $colSum += $matrixA[$i][$j];
    }
    echo "Column $j sum = $colSum<br>";
}
echo "</p>";

// Max and Min
$max = $matrixA[0][0];
$min = $matrixA[0][0];
$maxPos = [0,0];
$minPos = [0,0];

for ($i = 0; $i < $rows; $i++) {
    for ($j = 0; $j < $cols; $j++) {
        if ($matrixA[$i][$j] > $max) {
            $max = $matrixA[$i][$j];
            $maxPos = [$i,$j];
        }
        if ($matrixA[$i][$j] < $min) {
            $min = $matrixA[$i][$j];
            $minPos = [$i,$j];
        }
    }
}

echo "<p><strong>Max Value:</strong> $max at position [" . $maxPos[0] . "][" . $maxPos[1] . "]<br>";
echo "<strong>Min Value:</strong> $min at position [" . $minPos[0] . "][" . $minPos[1] . "]</p>";

?>
