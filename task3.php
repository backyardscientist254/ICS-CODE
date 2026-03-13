<?php
// ── Score Input ──
$score1 = 7;
$score2 = 6;
$score3 = 5;
$score4 = 8;
$score5 = 4;

// ── Calculations ──
$total      = $score1 + $score2 + $score3 + $score4 + $score5;
$average    = $total / 5;
$percentage = ($total / 100) * 100;   // out of 100

// ── Grade Classification ──
if ($percentage >= 70) {
    $grade = 'A';
    $classification = 'Distinction';
} elseif ($percentage >= 60) {
    $grade = 'B';
    $classification = 'Credit';
} elseif ($percentage >= 50) {
    $grade = 'C';
    $classification = 'Pass';
} elseif ($percentage >= 40) {
    $grade = 'D';
    $classification = 'Marginal Pass';
} else {
    $grade = 'E';
    $classification = 'Fail';
}

// ── Display Results Card ──
echo "<div style='font-family:Arial;max-width:400px;border:2px solid #2E75B6;
       border-radius:8px;padding:20px;margin:40px auto;'>";
echo "<h2 style='color:#1F3864;text-align:center;'>Student Results Card</h2>";
echo "<hr style='border-color:#2E75B6'>";
echo "<p><b>Scores:</b> $score1, $score2, $score3, $score4, $score5</p>";
echo "<p><b>Total:</b> {$total} / 100</p>";
echo "<p><b>Average:</b> {$average} / 20</p>";
echo "<p><b>Percentage:</b> {$percentage}%</p>";
echo "<p style='font-size:1.3em;color:#2E75B6;'>
       <b>Grade: {$grade} — {$classification}</b></p>";
echo "</div>";
