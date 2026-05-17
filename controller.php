<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config.php';
require_once 'model.php';

class Controller {
    private ?Model $model = null;
    private $puntaje;

    public function __construct() {
        $this->puntaje = isset($_SESSION['puntaje']) ? (int) $_SESSION['puntaje'] : PUNTAJE_INICIAL;
    }

    private function getModel(): Model {
        if ($this->model === null) {
            $this->model = new Model();
        }
        return $this->model;
    }

    public function jugar() {
        $numero1 = mt_rand(1, 3);
        $numero2 = mt_rand(1, 3);
        $numero3 = mt_rand(1, 3);

        $resultado = $this->resolverJugada($numero1, $numero2, $numero3);

        $_SESSION['puntaje'] = $this->puntaje;
        $_SESSION['resultado'] = $resultado;
        $_SESSION['numeros'] = [$numero1, $numero2, $numero3];
    }

    public function resolverJugada(int $numero1, int $numero2, int $numero3): string {
        if ($numero1 === $numero2 && $numero2 === $numero3) {
            $this->puntaje += 200;
            $resultado = 'Ganaste';
        } else {
            $this->puntaje -= 10;
            $resultado = 'Perdiste';
        }

        if ($this->puntaje < 0) {
            $this->puntaje = 0;
            $resultado = 'Game Over';
        }

        return $resultado;
    }

    public function getPuntaje(): int {
        return $this->puntaje;
    }

    public function setPuntaje(int $puntaje): void {
        $this->puntaje = $puntaje;
    }

    public function guardar() {
        $this->getModel()->guardarPuntaje($this->puntaje);
        $_SESSION['puntaje'] = PUNTAJE_INICIAL;
        $this->puntaje = PUNTAJE_INICIAL;
    }
}
?>
