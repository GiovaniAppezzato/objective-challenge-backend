<?php

function to_cents(float $value): int
{
    return (int) round($value * 100);
}

function from_cents(?int $value): float
{
    return $value ? $value / 100 : 0;
}
