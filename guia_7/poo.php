<?php
declare(strict_types=1);

// 1. Declaración de la clase (molde / plantilla)
class Automovil
{
    // Propiedades: características de la entidad
    public string $marca;
    public string $modelo;

    // Método: algoritmo interno que opera con las propiedades
    public function mostrar(): void
    {
        echo "<p>Hola, soy un $this->marca modelo $this->modelo</p>";
    }
}

// 2. Instanciación del primer objeto (Toyota Corolla)
$a = new Automovil();
$a->marca = "Toyota";
$a->modelo = "Corolla";
$a->mostrar();

// 3. Instanciación del segundo objeto (Hyundai Accent Vision)
$b = new Automovil();
$b->marca = "Hyundai";
$b->modelo = "Accent Vision";
$b->mostrar();

// 4. Instanciación de un tercer objeto (Mazda 2)
$c = new Automovil();
$c->marca = "Mazda";
$c->modelo = "Mazda 2";
$c->mostrar();
?>