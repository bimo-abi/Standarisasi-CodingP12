<?php

// declare(strict_types=1);

// namespace App;

// class MathHelper
// {
//     public static function tambah(int $a, int $b): int
//     {
//         return $a + $b;
//     }
// }

namespace App;

class MathHelper
{
    public static function tambah(int $a, int $b): int
    {
        $x = 1;
        return $a + $b;
    }

        public static function kurang(int $a, int $b): int
    {
        return $a - $b;
    }
}
