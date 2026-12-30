<?php

declare(strict_types=1);

use Alto\Scale\Ratio;
use Alto\Scale\Scale;
use Alto\Scale\ScaleLinter;

foreach (['Exception/ScaleException', 'Ratio', 'ScaleInterface', 'AbstractScale', 'ModularScale', 'LinearScale',
    'FibonacciScale', 'MultiStrandScale', 'ScaleGuesser', 'ScaleLinter', 'Scale'] as $name) {
    require $argv[1].'/src/'.$name.'.php';
}

$scales = [
    'descending' => Scale::modular(32, 0.8),
    'linear' => Scale::linear(-4, 8),
    'fibonacci' => Scale::fibonacci(3),
    'strands' => Scale::strands([12, 0, 10, 12], Ratio::Octave),
    'overlap' => Scale::strands([16, 24]),
];
foreach (Ratio::cases() as $ratio) {
    $scales[$ratio->name] = Scale::modular(16, $ratio);
}

$cases = [];
foreach ($scales as $name => $scale) {
    $lookups = [];
    foreach ([0.75, 1, 3, 5, 6, 8, 10, 12, 13, 16, 17.9, 20, 24, 31.25, 55, 128] as $input) {
        $lookups[] = [$input, $scale->stepOf($input), $scale->snap($input)];
    }
    $cases[$name] = ['values' => array_values($scale->range(-6, 10)), 'lookups' => $lookups];
}

$guesses = [];
foreach ([[15.9, 20.1, 24.8, 31.5], [0, 10, -1, 15, 15, 22.5], [4, 12, 36]] as $values) {
    $scale = Scale::guess($values);
    $guesses[] = ['input' => $values, 'base' => $scale->base, 'ratio' => $scale->multiplier];
}

$linter = new ScaleLinter(Scale::linear(), 0.5);
$input = [8, 15, 0, -3, 24.2, 32.5];
echo json_encode([
    'cases' => $cases, 'guesses' => $guesses, 'input' => $input,
    'lint' => $linter->lint($input), 'fixed' => $linter->fix($input),
], JSON_THROW_ON_ERROR), "\n";
