<?php
declare(strict_types=1);

class Automovil
{
    // Propiedades originales
    public string $marca;
    public string $modelo;

    // Nuevas propiedades
    public string $color;
    public float $velocidadInicial;

    public function __construct(
        string $marca = "",
        string $modelo = "",
        string $color = "",
        float $velocidadInicial = 0.0
    ) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->color = $color;
        $this->velocidadInicial = $velocidadInicial;
    }

    /**
     * Incrementa la velocidad y muestra la nueva velocidad.
     */
    public function acelerar(float $incremento): void
    {
        if ($incremento <= 0) {
            throw new InvalidArgumentException("El incremento debe ser mayor que cero.");
        }
        $this->velocidadInicial += $incremento;
        echo "El {$this->marca} {$this->modelo} aceleró. Nueva velocidad: {$this->velocidadInicial} km/h<br>";
    }

    /**
     * Reduce la velocidad a cero e informa que el vehículo se detuvo.
     */
    public function frenar(): void
    {
        $this->velocidadInicial = 0.0;
        echo "El {$this->marca} {$this->modelo} se ha detenido completamente.<br>";
    }

    /**
     * Muestra los datos del automóvil.
     */
    public function mostrar(): void
    {
        echo "<p>Hola, soy un {$this->marca} modelo {$this->modelo} de color {$this->color}, velocidad actual: {$this->velocidadInicial} km/h</p>";
    }
}

// ---- Pruebas ----

$auto = new Automovil("Toyota", "Corolla", "Rojo", 0.0);
$auto->mostrar();
$auto->acelerar(60);
$auto->acelerar(40);
$auto->frenar();
$auto->mostrar();
?>