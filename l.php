<?php

function calculate($a, $operator, $b) {
    switch ($operator) {
        case '+':
            return $a + $b;
        case '-':
            return $a - $b;
        case '*':
            return $a * $b;
        case '/':
            return $b != 0 ? $a / $b : null;
        case '%':
            return $a % $b;
        default:
            return null;
    }
}

echo calculate(10, '*', 5); // 50
?>
