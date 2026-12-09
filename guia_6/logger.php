<?php
declare(strict_types=1);

/**
 * Contrato común para todos los loggers.
 */
interface LoggerInterface
{
    public function log(string $mensaje): void;
}

/**
 * Escribe logs en un archivo.
 */
class FileLogger implements LoggerInterface
{
    private string $rutaArchivo;

    public function __construct(string $rutaArchivo = __DIR__ . '/app.log')
    {
        $this->rutaArchivo = $rutaArchivo;
    }

    public function log(string $mensaje): void
    {
        $linea = '[' . date('Y-m-d H:i:s') . '] ' . $mensaje . PHP_EOL;
        file_put_contents($this->rutaArchivo, $linea, FILE_APPEND);
        echo "[FileLogger] Log escrito en archivo: $mensaje<br>";
    }
}

/**
 * Imprime logs en pantalla.
 */
class ConsoleLogger implements LoggerInterface
{
    public function log(string $mensaje): void
    {
        echo "[ConsoleLogger] $mensaje<br>";
    }
}

/**
 * Simula inserción en base de datos.
 */
class DatabaseLogger implements LoggerInterface
{
    public function log(string $mensaje): void
    {
        // Simulación de inserción
        echo "[DatabaseLogger] INSERT INTO logs (mensaje, fecha) VALUES ('$mensaje', NOW());<br>";
    }
}

/**
 * Función receptora que demuestra polimorfismo.
 *
 * @param LoggerInterface[] $loggers
 */
function procesarLogs(array $loggers, string $mensaje): void
{
    foreach ($loggers as $logger) {
        if (!$logger instanceof LoggerInterface) {
            throw new InvalidArgumentException('Todos los elementos deben implementar LoggerInterface.');
        }
        $logger->log($mensaje);
    }
}

// ---- Demostración ----

$loggers = [
    new FileLogger(),
    new ConsoleLogger(),
    new DatabaseLogger(),
];

echo "<h2>Módulo de Registro de Logs</h2>";
procesarLogs($loggers, 'El usuario Ana López inició sesión correctamente.');
procesarLogs($loggers, 'Se procesó una transacción bancaria por $500.000.');