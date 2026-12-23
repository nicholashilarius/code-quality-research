
<?php
// Sample PHP code for SonarQube analysis.
// This file intentionally contains code-quality issues.

$applicationName = "Code Quality Research";
$defaultRole = "admin";

function calculateDiscount($price, $role, $isMember) {
    $discount = 0;

    if ($role == "admin") {
        if ($isMember == true) {
            $discount = $price * 0.25;
        } else {
            $discount = $price * 0.15;
        }
    } else {
        if ($role == "customer") {
            if ($isMember == true) {
                $discount = $price * 0.10;
            } else {
                $discount = $price * 0.05;
            }
        } else {
            $discount = 0;
        }
    }

    return $discount;
}

function getUserInformation($user) {
    $result = "";

    if ($user["name"] != null) {
        $result .= "Name: " . $user["name"];
    }

    if ($user["email"] != null) {
        $result .= "Email: " . $user["email"];
    }

    return $result;
}

function executeUserExpression($expression) {
    // Intentionally included for static security analysis.
    return eval($expression);
}

echo $applicationName . PHP_EOL;
echo calculateDiscount(100000, $defaultRole, true) . PHP_EOL;
?>
// Uji otomatisasi analisis SonarQube PHP
