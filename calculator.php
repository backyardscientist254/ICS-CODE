<?php
$a = 47;
$b = 6;

echo "<h2>Two-Operand Calculator: a=$a, b=$b</h2>";
echo "<hr>";

// ── Arithmetic Operations ──

$sum        = $a + $b;
$difference = $a - $b;
$product    = $a * $b;
$division   = $a / $b;
$int_div    = intdiv($a, $b);
$modulus    = $a % $b;
$power      = $a ** $b;
$sqrt_a     = sqrt($a);
$absolute   = abs($a - $b * 10);
$rounded    = round($a / 5) * 5;

echo "Sum:              $sum (" . gettype($sum) . ")<br>";
echo "Difference:       $difference (" . gettype($difference) . ")<br>";
echo "Product:          $product (" . gettype($product) . ")<br>";
echo "Division:         " . number_format($division,4) . " (" . gettype($division) . ")<br>";
echo "Integer Division: $int_div (" . gettype($int_div) . ")<br>";
echo "Modulus:          $modulus (" . gettype($modulus) . ")<br>";
echo "Power (a**b):     $power (" . gettype($power) . ")<br>";
echo "Square Root of a: " . round($sqrt_a,4) . " (" . gettype($sqrt_a) . ")<br>";
echo "Absolute (a-b*10):$absolute (" . gettype($absolute) . ")<br>";
echo "Rounded to 5:     $rounded (" . gettype($rounded) . ")<br>";

// ── Compound Assignment Operators ──

echo "<h3>Compound Assignment Chain</h3>";
$x = 100;
echo "Start: $x<br>";
$x += 25;  echo "After +=25:  $x<br>";
$x -= 10;  echo "After -=10:  $x<br>";
$x *= 2;   echo "After *=2:   $x<br>";
$x /= 3;   echo "After /=3:   $x<br>";
$x **= 2;  echo "After **=2:  $x<br>";
$x %= 100; echo "After %=100: $x<br>";

// ── Pre- and Post-Increment/Decrement ──


echo "<h3>Increment / Decrement</h3>";

$counter = 10;
echo "Initial counter: $counter<br>";
echo "Post-increment (counter++): " . $counter++ . "<br>";
echo "Counter after post-increment: $counter<br>";
echo "Pre-increment (++counter): " . ++$counter . "<br>";
echo "Post-decrement (counter--): " . $counter-- . "<br>";
echo "Pre-decrement (--counter): " . --$counter . "<br>";
