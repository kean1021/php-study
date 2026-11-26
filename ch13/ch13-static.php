<?php
class MathHelper
{
    public const PI = 3.14159;

    public static function square(int $n): int
    {
        return $n*$n;
    }
}

echo MathHelper::square(7) . "\n";
echo MathHelper::PI . "\n";