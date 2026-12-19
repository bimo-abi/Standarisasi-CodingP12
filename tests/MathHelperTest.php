<?php

declare(strict_types=1);

namespace Tests;

use App\MathHelper;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class MathHelperTest extends TestCase
{
    #[Test]
    public function shouldReturnSumWhenTwoNumbersGiven(): void
    {
        // Arrange & Act
        $result = MathHelper::tambah(1, 2);

        // Assert
        $this->assertSame(3, $result);
    }

        #[Test]
    public function shouldReturnDifferenceWhenTwoNumbersGiven(): void
    {
        $this->assertSame(2, MathHelper::kurang(5, 3));
    }
}
