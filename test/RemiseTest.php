<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Remise.php';

class RemiseTest extends TestCase
{
    public function testCalcul100(): void
    {
        $r = new Remise();
        $this->assertEqualsWithDelta(10.0, $r->calcul(100), 0.001);
    }

    public function testCalculDecimal(): void
    {
        $r = new Remise();
        $this->assertEqualsWithDelta(4.55, $r->calcul(45.5), 0.001);
    }

    public function testCalculZero(): void
    {
        $r = new Remise();
        $this->assertEquals(0.0, $r->calcul(0));
    }
}