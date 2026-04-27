<?php

/* =========================
   DATASET (DEFAULT - SET A)
   ========================= */

$grid_data = [
  "Zone A" => ["Morning"=>320, "Afternoon"=>450, "Night"=>280],
  "Zone B" => ["Morning"=>410, "Afternoon"=>520, "Night"=>390],
  "Zone C" => ["Morning"=>180, "Afternoon"=>260, "Night"=>150],
  "Zone D" => ["Morning"=>550, "Afternoon"=>630, "Night"=>480],
];

$threshold = 500;

/* =========================
   STEP 1 - DAILY TOTAL PER ZONE
   ========================= */

echo "<h2>Step 1 - Daily Totals per Zone</h2>";

$zone_totals = [];

foreach ($grid_data as $zone => $periods) {
    $total = 0;
    foreach ($periods as $period => $value) {
        $total += $value;
    }
    $zone_totals[$zone] = $total;
    echo "$zone total = $total kWh<br>";
}

/* =========================
   STEP 2 - PERIOD TOTALS
   ========================= */

echo "<h2>Step 2 - Period Totals</h2>";

$period_totals = ["Morning"=>0, "Afternoon"=>0, "Night"=>0];

foreach ($grid_data as $zone => $periods) {
    foreach ($periods as $period => $value) {
        $period_totals[$period] += $value;
    }
}

foreach ($period_totals as $period => $total) {
    echo "$period total = $total kWh<br>";
}

/* =========================
   STEP 3 - PEAK DEMAND ALERT
   ========================= */

echo "<h2>Step 3 - Peak Demand Table</h2>";

echo "<table border='1' cellpadding='6'>
<tr><th>Zone</th><th>Morning</th><th>Afternoon</th><th>Night</th></tr>";

foreach ($grid_data as $zone => $periods) {
    echo "<tr><td>$zone</td>";
    foreach ($periods as $period => $value) {
        $status = ($value > $threshold) ? "PEAK DEMAND" : "Normal";
        echo "<td>$value<br><small>$status</small></td>";
    }
    echo "</tr>";
}
echo "</table>";

/* =========================
   STEP 4 - HIGHEST & LOWEST ZONE
   ========================= */

echo "<h2>Step 4 - Highest & Lowest Consumption</h2>";

$maxZone = "";
$minZone = "";
$maxVal = null;
$minVal = null;

foreach ($zone_totals as $zone => $total) {
    if ($maxVal === null || $total > $maxVal) {
        $maxVal = $total;
        $maxZone = $zone;
    }
    if ($minVal === null || $total < $minVal) {
        $minVal = $total;
        $minZone = $zone;
    }
}

echo "Highest: $maxZone ($maxVal kWh)<br>";
echo "Lowest: $minZone ($minVal kWh)<br>";


/* =========================
   STEP 5 - EFFICIENCY REPORT
   ========================= */

echo "<h2>Step 5 - Efficiency Report</h2>";

// Compute average
$sum = 0;
$count = 0;

foreach ($zone_totals as $total) {
    $sum += $total;
    $count++;
}

$average = $sum / $count;
echo "Average consumption = $average kWh<br><br>";

// Above/Below average
foreach ($zone_totals as $zone => $total) {
    $status = ($total >= $average) ? "Above Average" : "Below Average";
    echo "$zone → $total ($status)<br>";
}

// Ranking
echo "<h3>Zone Ranking (High to Low)</h3>";

arsort($zone_totals);

foreach ($zone_totals as $zone => $total) {
    echo "$zone → $total kWh<br>";
}


/* =========================
   TEST DATA SETS (COMMENT TO SWITCH)
   ========================= */

/*
// SET B
$grid_data = [
  "Zone A" => ["Morning"=>200, "Afternoon"=>300, "Night"=>200],
  "Zone B" => ["Morning"=>200, "Afternoon"=>300, "Night"=>200],
  "Zone C" => ["Morning"=>200, "Afternoon"=>300, "Night"=>200],
  "Zone D" => ["Morning"=>200, "Afternoon"=>300, "Night"=>200],
];

// SET C
$grid_data = [
  "Zone A" => ["Morning"=>600, "Afternoon"=>600, "Night"=>600],
  "Zone B" => ["Morning"=>600, "Afternoon"=>600, "Night"=>600],
  "Zone C" => ["Morning"=>600, "Afternoon"=>600, "Night"=>600],
  "Zone D" => ["Morning"=>600, "Afternoon"=>600, "Night"=>600],
];
*/

?>
