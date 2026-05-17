<?php

use PHPUnit\Framework\TestCase;

class ControllerTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
    }

    public function testPuntajeInicialEs2000(): void
    {
        $controller = new Controller();
        $this->assertSame(PUNTAJE_INICIAL, $controller->getPuntaje());
        $this->assertSame(2000, PUNTAJE_INICIAL);
    }

    public function testJugarGuardaTresNumerosEnSesion(): void
    {
        $controller = new Controller();
        $controller->jugar();

        $this->assertCount(3, $_SESSION['numeros']);
        foreach ($_SESSION['numeros'] as $numero) {
            $this->assertGreaterThanOrEqual(1, $numero);
            $this->assertLessThanOrEqual(3, $numero);
        }
    }

    public function testJugarActualizaPuntajeEnSesion(): void
    {
        $controller = new Controller();
        $puntajeAntes = $controller->getPuntaje();
        $controller->jugar();

        $this->assertArrayHasKey('puntaje', $_SESSION);
        $this->assertArrayHasKey('resultado', $_SESSION);
        $this->assertContains($_SESSION['resultado'], ['Ganaste', 'Perdiste', 'Game Over']);

        if ($_SESSION['resultado'] === 'Ganaste') {
            $this->assertSame($puntajeAntes + 200, $_SESSION['puntaje']);
        } elseif ($_SESSION['resultado'] === 'Perdiste') {
            $this->assertSame($puntajeAntes - 10, $_SESSION['puntaje']);
        } else {
            $this->assertSame(0, $_SESSION['puntaje']);
        }
    }

    public function testResolverJugadaTresIgualesSuma200(): void
    {
        $controller = new Controller();
        $controller->setPuntaje(100);

        $resultado = $controller->resolverJugada(2, 2, 2);

        $this->assertSame('Ganaste', $resultado);
        $this->assertSame(300, $controller->getPuntaje());
    }

    public function testResolverJugadaDistintosResta10(): void
    {
        $controller = new Controller();
        $controller->setPuntaje(100);

        $resultado = $controller->resolverJugada(1, 2, 3);

        $this->assertSame('Perdiste', $resultado);
        $this->assertSame(90, $controller->getPuntaje());
    }

    public function testResolverJugadaGameOverCuandoPuntajeNegativo(): void
    {
        $controller = new Controller();
        $controller->setPuntaje(5);

        $resultado = $controller->resolverJugada(1, 2, 3);

        $this->assertSame('Game Over', $resultado);
        $this->assertSame(0, $controller->getPuntaje());
    }
}
