<?php
/*
 * Activity #3: Grade Evaluator
 * Description: A simple PHP script that evaluates grades stored in a variable.
 */
$tapang_ctwa      = 88;
$tapang_sts   = 90;
$tapang_dsa   = 85;
$tapang_nstp  = 84;
$tapang_rwl        = 88;

$tapang_average = ($tapang_ctwa + $tapang_sts + $tapang_dsa + $tapang_nstp + $tapang_rwl) / 5;

if ($tapang_average >= 74.5) {
    $tapang_remarks = "Passed";
} else {
    $tapang_remarks = "Failed";
}

if ($tapang_average >= 90) {
    $tapang_letterGrade = "A";
} elseif ($tapang_average >= 80) {
    $tapang_letterGrade = "B";
} elseif ($tapang_average >= 70) {
    $tapang_letterGrade = "C";
} elseif ($tapang_average >= 60) {
    $tapang_letterGrade = "D";
} else {
    $tapang_letterGrade = "F";
}

echo "----- Grade Evaluator -----" . PHP_EOL;
echo "CT-WA: "     . $tapang_ctwa . PHP_EOL;
echo "STS: "  . $tapang_sts . PHP_EOL;
echo "DSA: "  . $tapang_dsa . PHP_EOL;
echo "NSTP: " . $tapang_nstp . PHP_EOL;
echo "RWL: "     . $tapang_rwl . PHP_EOL;
echo "----------------------------" . PHP_EOL;
echo "Average Grade: " . round($tapang_average, 2) . PHP_EOL;
echo "Remarks: " . $tapang_remarks . PHP_EOL;
echo "Letter Grade: " . $tapang_letterGrade . PHP_EOL;
?>