<?php
declare(strict_types=1);

// Clase Padre abstracta
abstract class Empleado
{
    protected string $nombre;
    protected float $salarioBase;

    public function __construct(string $nombre, float $salarioBase)
    {
        $this->nombre = $nombre;
        $this->salarioBase = $salarioBase;
    }

    // Método abstracto que obliga al polimorfismo en clases hijas
    abstract public function calcularSalario(): float;

    public function getNombre(): string
    {
        return $this->nombre;
    }
}

// Clase Hija 1
class EmpleadoPlanta extends Empleado
{
    private float $bonificacion;

    public function __construct(string $nombre, float $salarioBase, float $bonificacion)
    {
        parent::__construct($nombre, $salarioBase);
        $this->bonificacion = $bonificacion;
    }

    public function calcularSalario(): float
    {
        return $this->salarioBase + $this->bonificacion;
    }
}

// Clase Hija 2
class EmpleadoContratista extends Empleado
{
    private int $horasTrabajadas;
    private float $valorHora;

    public function __construct(string $nombre, int $horas, float $valorHora)
    {
        parent::__construct($nombre, 0.0);
        $this->horasTrabajadas = $horas;
        $this->valorHora = $valorHora;
    }

    public function calcularSalario(): float
    {
        return $this->horasTrabajadas * $this->valorHora;
    }
}

// Instanciación
$emp1 = new EmpleadoPlanta('Ana López', 2000000.0, 300000.0);
$emp2 = new EmpleadoContratista('Pedro Pérez', 80, 25000.0);

echo $emp1->getNombre() . ": $" . number_format($emp1->calcularSalario(), 2) . "<br>";
echo $emp2->getNombre() . ": $" . number_format($emp2->calcularSalario(), 2) . "<br>";