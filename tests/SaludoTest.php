<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/saludo.php';

final class SaludoTest extends TestCase
{
    public function testElSaludoEsHolaMundo(): void
    {
        $resultado = obtenerSaludo();

        $this->assertSame('Hola mundo', $resultado);
    }
}
