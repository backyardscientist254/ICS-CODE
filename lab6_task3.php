
<?php

/* =========================
   EXERCISE A - GRADE LOOKUP TABLE
   ========================= */

echo "<h2>Exercise A - JKUAT Grade Lookup Table</h2>";

$grade_remarks = [
    "A" => ["label" => "Excellent", "min" => 70, "gpa" => 4.0],
    "B" => ["label" => "Good", "min" => 60, "gpa" => 3.0],
    "C" => ["label" => "Average", "min" => 50, "gpa" => 2.0],
    "D" => ["label" => "Pass", "min" => 40, "gpa" => 1.0],
    "E" => ["label" => "Fail", "min" => 0,  "gpa" => 0.0]
];

echo "<p><strong>Grade Table:</strong><br>";
foreach ($grade_remarks as $grade => $info) {
    echo "Grade $grade → {$info['label']} | Min: {$info['min']} | GPA: {$info['gpa']}<br>";
}
echo "</p>";


/* =========================
   EXERCISE B - UNIT DIRECTORY
   ========================= */

echo "<h2>Exercise B - Unit Code Directory</h2>";

$units = [
    "ICS 2371" => ["name" => "Digital Electronics", "credits" => 3, "lecturer" => "Dr. Mwangi"],
    "ICS 2372" => ["name" => "Data Structures", "credits" => 4, "lecturer" => "Prof. Otieno"],
    "ICS 2373" => ["name" => "Operating Systems", "credits" => 3, "lecturer" => "Dr. Wanjiku"],
    "ICS 2374" => ["name" => "Database Systems", "credits" => 3, "lecturer" => "Dr. Kiptoo"],
    "ICS 2375" => ["name" => "Computer Networks", "credits" => 4, "lecturer" => "Prof. Njeri"]
];

// Check non-existent code
$check_code = "ICS 9999";
echo "<p>";
if (array_key_exists($check_code, $units)) {
    echo "$check_code exists<br>";
} else {
    echo "$check_code does NOT exist<br>";
}

// Print all keys
echo "<br><strong>All Unit Codes:</strong><br>";
$keys = array_keys($units);
foreach ($keys as $key) {
    echo $key . "<br>";
}

// Compute total credits
$totalCredits = 0;
foreach ($units as $unit) {
    $totalCredits += $unit["credits"];
}
echo "<br>Total Credits = $totalCredits</p>";


/* =========================
   EXERCISE C - FREQUENCY TABLE
   ========================= */

echo "<h2>Exercise C - Frequency Table</h2>";

$exam_scores = [72, 45, 88, 55, 63, 88, 72, 91, 45, 63, 72, 55, 88, 63, 72];

$freq = [];

// Build frequency table
foreach ($exam_scores as $score) {
    if (isset($freq[$score])) {
        $freq[$score]++;
    } else {
        $freq[$score] = 1;
    }
}

// Sort by score
ksort($freq);

// Print frequencies
echo "<p>";
foreach ($freq as $score => $count) {
    echo "Score $score appears $count times<br>";
}
echo "</p>";

// Find mode
$mode = null;
$maxCount = 0;

foreach ($freq as $score => $count) {
    if ($count > $maxCount) {
        $maxCount = $count;
        $mode = $score;
    }
}

echo "<p><strong>Mode:</strong> $mode (appears $maxCount times)</p>";


/* =========================
   EXERCISE D - PHONE DIRECTORY INVERSION
   ========================= */

echo "<h2>Exercise D - Phone Directory Inversion</h2>";

$directory = [
    "Alice" => "0712345678",
    "Brian" => "0723456789",
    "Carol" => "0734567890"
];

// Invert directory
$inverted = array_flip($directory);

// Lookup
$search_number = "0723456789";

echo "<p>";
if (isset($inverted[$search_number])) {
    echo "Number $search_number belongs to " . $inverted[$search_number];
} else {
    echo "Number not found";
}
echo "</p>";

/*
When is array_flip() unsafe?
- When values are NOT unique (duplicates will overwrite keys)
- When values are not valid as keys (e.g., arrays/objects)
*/

?>

