<?php

use PHPUnit\Framework\TestCase;

define('IN_SPYOGAME', true);
require_once __DIR__ . '/../_xtense.php';

final class DistanceTest extends TestCase
{
    public function testSameSystemDistanceUsesPlanetSeparation(): void
    {
        self::assertSame(1010, qms_get_distance([1, 200, 3], [1, 200, 5]));
    }
}
