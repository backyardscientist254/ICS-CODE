<?php
echo "<h2>Operator Precedence Explorer</h2>";
echo "<hr>";

// Expression 1
$result1 = 2 + 3 * 4 - 1;
echo "Expr 1: 2 + 3 * 4 - 1 = " . $result1 . "<br>";

// Expression 2 — right-associative **
$result2 = 2 ** 3 ** 2;
echo "Expr 2: 2 ** 3 ** 2 = " . $result2 . "<br>";

// Expression 3
$result3 = 10 / 2 + 3 * 4 % 5;
echo "Expr 3: 10 / 2 + 3 * 4 % 5 = " . $result3 . "<br>";

// Expression 4
$result4 = (int)(7 / 2) + 0.5;
echo "Expr 4: (int)(7/2) + 0.5 = " . $result4 . "<br>";

// Expression 5 — pre vs post increment
$a = 5; $b = 3;
$result5 = $a++ + ++$b;
echo "Expr 5: \$a++ + ++\$b (a=5, b=3) = " . $result5 . "<br>";
echo "After:  a=" . $a . "  b=" . $b . "<br>";

// Expression 6 — type juggling with strings
echo "<br><strong>Type Juggling:</strong><br>";

$r6a = "5" + 3;
echo "'5' + 3 = " . $r6a . "<br>";

// PHP 8 throws a warning + error for non-numeric strings — using @ to catch gracefully
$r6b = @("5 mangoes" + 3);
echo "'5 mangoes' + 3 = " . $r6b . " (warning: non-numeric string, leading digits extracted)<br>";

// 'mangoes' — no numeric part, treated as 0
$r6c = (int)"mangoes" + 3;
echo "'mangoes' + 3 = " . $r6c . " (non-numeric string cast to 0)<br>";

// Expression 3 modified with parentheses
$result3b = (10 / (2 + 3)) * (4 % 5);
echo "<br><strong>Expr 3 with parentheses:</strong><br>";
echo "Original:  10 / 2 + 3 * 4 %% 5 = " . $result3 . "<br>";
echo "Modified: (10 / (2 + 3)) * (4 %% 5) = " . $result3b . "<br>";