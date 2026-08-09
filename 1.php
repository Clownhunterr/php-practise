<?php
echo "Enter the principal amount (P): ";
$P = (int) trim(fgets(STDIN));

echo "Enter the time in years (T): ";
$T = (int) trim(fgets(STDIN));

echo "Enter the rate of interest (R): ";
$R = (float) trim(fgets(STDIN));

echo "Enter interest type (simple/compound): ";
$type = strtolower(trim(fgets(STDIN)));

function simpleInterest($P, $T, $R)
{
    return ($P * $T * $R) / 100;
}

function compoundInterest($P, $T, $R)
{
    return $P * pow((1 + $R / 100), $T) - $P;
}

switch ($type) {
    case "simple":
        $interest = simpleInterest($P, $T, $R);
        echo "Simple Interest = $interest\n";
        break;

    case "compound":
        $interest = compoundInterest($P, $T, $R);
        echo "Compound Interest = $interest\n";
        break;

    default:
        echo "Invalid interest type!\n";
}
?>