<?php
// Student ID: 2307260
// Name: Yarin Aldaheri
// CPIT-405 Lab 10 - Task 1: Power function

function power($base, $exponent)
{
    // negative exponent: 2^-3 = 1 / 2^3
    if ($exponent < 0) {
        return 1 / power($base, -$exponent);
    }

    $result = 1;
    for ($i = 1; $i <= $exponent; $i++) {
        $result = $result * $base;
    }
    return $result;
}

echo "<p>2 ^ 10 = " . power(2, 10) . "</p>";
echo "<p>3 ^ 4 = " . power(3, 4) . "</p>";
echo "<p>5 ^ 0 = " . power(5, 0) . "</p>";
echo "<p>-2 ^ 3 = " . power(-2, 3) . "</p>";
echo "<p>2 ^ -2 = " . power(2, -2) . "</p>";
?>