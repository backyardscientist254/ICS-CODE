<?php

/* =========================
   EXERCISE A — 3×3 MATRIX
   ========================= */

echo "<h2>Exercise A - 3×3 Matrix Declaration</h2>";

// Declare 3×3 matrix
$grid = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];

// Print full matrix
echo "<p><strong>Original Grid:</strong><br>";
print_r($grid);
echo "</p>";

// Access specific elements
echo "<p>Accessed Elements:<br>";
echo "\$grid[0][2] = " . $grid[0][2] . "<br>";
echo "\$grid[1][1] = " . $grid[1][1] . "<br>";
echo "\$grid[2][0] = " . $grid[2][0] . "</p>";

// Modify middle element
$grid[1][1] = 99;

echo "<p><strong>Updated Grid:</strong><br>";
print_r($grid);
echo "</p>";

// Count rows and columns
echo "<p>count(\$grid) = " . count($grid) . " (rows)<br>";
echo "count(\$grid[0]) = " . count($grid[0]) . " (columns)</p>";


/* =========================
   EXERCISE B — 2D INDEXED
   ========================= */

echo "<h2>Exercise B - 2D Indexed: Class Records</h2>";

// Declare class records
$class = [
    ["Alex Mwangi", "EN2021/001", 8, 75],
    ["Dylan Otieno", "EN2021/002", 7, 68],
    ["Carol Wanjiku", "EN2021/003", 9, 82],
    ["David Maina", "EN2021/004", 6, 64],
    ["Eve Njeri", "EN2021/005", 10, 91]
];

// Access specific data
echo "<p>Student 3 Name: " . $class[2][0] . "<br>";
echo "Student 5 Exam Score: " . $class[4][3] . "</p>";

// Modify CAT score of student 2
$class[1][2] = 9;

echo "<p><strong>Updated Class Records:</strong><br>";
print_r($class);
echo "</p>";


/* =========================
   EXERCISE C — ASSOCIATIVE 2D
   ========================= */

echo "<h2>Exercise C - Associative 2D Array</h2>";

// Associative array version
$students = [
    ["name" => "Alex Mwangi", "reg" => "EN2021/001", "cat" => 8, "exam" => 75],
    ["name" => "Dylan Otieno", "reg" => "EN2021/002", "cat" => 9, "exam" => 68],
    ["name" => "Carol Wanjiku", "reg" => "EN2021/003", "cat" => 9, "exam" => 82],
    ["name" => "David Maina", "reg" => "EN2021/004", "cat" => 6, "exam" => 64],
    ["name" => "Eve Njeri", "reg" => "EN2021/005", "cat" => 10, "exam" => 91]
];

// Access values
echo "<p>Student 1 Name: " . $students[0]["name"] . "<br>";
echo "Student 3 Exam: " . $students[2]["exam"] . "</p>";

// Add total marks
for ($i = 0; $i < count($students); $i++) {
    $students[$i]["total"] = $students[$i]["cat"] + $students[$i]["exam"];
}

echo "<p><strong>Students with Total:</strong><br>";
print_r($students);
echo "</p>";


/* =========================
   EXERCISE D -  CONCEPTUAL
   ========================= */

echo "<h2>Exercise D — Conceptual Questions</h2>";

/*
Difference between $arr[1][2] and $arr["name"]["city"]?
- Indexed vs associative access (position vs key names)

Why prefer associative 2D arrays?
- Readability, maintainability, fewer indexing errors

For a 3×4 matrix:
- count($grid) → 3 (rows)
- count($grid[0]) → 4 (columns)
*/

echo "<p>Conceptual answers are included as comments in the code.</p>";

?>



