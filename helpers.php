<?php

function is_cpf(string $cpf): bool
{
    $cpf = preg_replace("/[^0-9]/", "", $cpf);
    if (mb_strlen($cpf) !== 11) return false;

    $baseCpf = substr($cpf, 0, -2);

    $baseValues = [];
    for ($i = 0; $i <  mb_strlen($baseCpf); $i++) {
        $baseValues[] = ($baseCpf[$i]);
    }

    $weights = [10, 9, 8, 7, 6, 5, 4, 3, 2];

    $sum = 0;
    for ($i = 0; $i < 9; $i++) {
        $sum += $weights[$i] * $baseValues[$i];
    }

    $rest = $sum % 11;
    $firstDigit = $rest > 2
        ? 11 - $rest
        : 0;
    $baseValues[] = $firstDigit;

    $weights2 = [11, 10, 9, 8, 7, 6, 5, 4, 3, 2];

    $sum2 = 0;
    for ($i = 0; $i < 10; $i++) {
        $sum2 += $weights2[$i] * $baseValues[$i];
    }

    $rest2 = $sum2 % 11;
    $secondDigit = $rest2 > 2
        ? 11 - $rest2
        : 0;
    $baseValues[] = $secondDigit;

    $calculatedCpf = $baseCpf . $firstDigit . $secondDigit;
    return $cpf === $calculatedCpf;
}