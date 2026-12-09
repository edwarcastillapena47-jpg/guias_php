<?php
declare(strict_types=1);

/**
 * Clase base abstracta para cuentas bancarias.
 */
abstract class CuentaBancaria
{
    private string $numeroCuenta;
    protected float $saldo;
    private string $titular;

    public function __construct(string $numeroCuenta, string $titular, float $saldoInicial = 0.0)
    {
        if (trim($numeroCuenta) === '') {
            throw new InvalidArgumentException('El número de cuenta no puede estar vacío.');
        }
        if (trim($titular) === '') {
            throw new InvalidArgumentException('El titular no puede estar vacío.');
        }
        if ($saldoInicial < 0) {
            throw new InvalidArgumentException('El saldo inicial no puede ser negativo.');
        }

        $this->numeroCuenta = $numeroCuenta;
        $this->titular = $titular;
        $this->saldo = $saldoInicial;
    }

    public function getNumeroCuenta(): string
    {
        return $this->numeroCuenta;
    }

    public function getTitular(): string
    {
        return $this->titular;
    }

    public function consultarSaldo(): float
    {
        return $this->saldo;
    }

    public function depositar(float $monto): void
    {
        if ($monto <= 0) {
            throw new InvalidArgumentException('El monto a depositar debe ser mayor que cero.');
        }
        $this->saldo += $monto;
    }

    /**
     * Método polimórfico: cada hija define su propia regla de retiro.
     */
    abstract public function retirar(float $monto): void;

    abstract public function describir(): string;
}

/**
 * Cuenta de ahorros: aplica interés mensual del 0.5%.
 */
class CuentaAhorros extends CuentaBancaria
{
    public function retirar(float $monto): void
    {
        if ($monto <= 0) {
            throw new InvalidArgumentException('El monto a retirar debe ser mayor que cero.');
        }
        if ($monto > $this->saldo) {
            throw new Exception('Fondos insuficientes en la cuenta de ahorros.');
        }
        $this->saldo -= $monto;
    }

    public function aplicarInteresMensual(): void
    {
        $this->saldo *= 1.005;
    }

    public function describir(): string
    {
        return "Cuenta de Ahorros {$this->getNumeroCuenta()} - Titular: {$this->getTitular()}";
    }
}

/**
 * Cuenta corriente: permite sobregiro hasta $500.000.
 */
class CuentaCorriente extends CuentaBancaria
{
    private const LIMITE_SOBREGIRO = 500000.0;

    public function retirar(float $monto): void
    {
        if ($monto <= 0) {
            throw new InvalidArgumentException('El monto a retirar debe ser mayor que cero.');
        }
        if (($this->saldo - $monto) < -self::LIMITE_SOBREGIRO) {
            throw new Exception('El retiro supera el límite de sobregiro permitido.');
        }
        $this->saldo -= $monto;
    }

    public function describir(): string
    {
        return "Cuenta Corriente {$this->getNumeroCuenta()} - Titular: {$this->getTitular()}";
    }
}

/**
 * Formatea valores monetarios.
 */
function moneda(float $valor): string
{
    return "$" . number_format($valor, 2, ',', '.');
}

// ---- Pruebas del taller ----

$ahorros = new CuentaAhorros('AH-001', 'Ana López', 1000000);
$corriente = new CuentaCorriente('CC-002', 'Pedro Pérez', 200000);

echo "<h2>Taller Bancario</h2>";

echo "<h3>Cuenta de Ahorros</h3>";
echo $ahorros->describir() . "<br>";
echo "Saldo inicial: " . moneda($ahorros->consultarSaldo()) . "<br>";

$ahorros->depositar(500000);
echo "Después de depositar $500.000: " . moneda($ahorros->consultarSaldo()) . "<br>";

$ahorros->retirar(200000);
echo "Después de retirar $200.000: " . moneda($ahorros->consultarSaldo()) . "<br>";

$ahorros->aplicarInteresMensual();
echo "Después de aplicar interés 0.5%: " . moneda($ahorros->consultarSaldo()) . "<br>";

echo "<h3>Cuenta Corriente</h3>";
echo $corriente->describir() . "<br>";
echo "Saldo inicial: " . moneda($corriente->consultarSaldo()) . "<br>";

$corriente->retirar(600000); // permite sobregiro
echo "Después de retirar $600.000 (sobregiro): " . moneda($corriente->consultarSaldo()) . "<br>";

try {
    $corriente->retirar(200000); // supera el límite
} catch (Exception $e) {
    echo "Error controlado: " . $e->getMessage() . "<br>";
}