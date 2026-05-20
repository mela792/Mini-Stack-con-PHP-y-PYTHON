<?php

declare(strict_types=1);

final class PythonBridge
{
    public function __construct(
        private readonly string $pythonBinary = 'python3',
        private readonly string $scriptPath = __DIR__ . '/../python/stack_service.py'
    ) {
    }

    /**
     * Sends JSON to Python through STDIN and reads JSON from STDOUT.
     *
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function send(array $payload): array
    {
        $descriptorSpec = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $command = escapeshellcmd($this->pythonBinary) . ' ' . escapeshellarg($this->scriptPath);
        $process = proc_open($command, $descriptorSpec, $pipes);

        if (!is_resource($process)) {
            return [
                'ok' => false,
                'error' => 'No se pudo iniciar el proceso de Python.',
            ];
        }

        fwrite($pipes[0], json_encode($payload, JSON_THROW_ON_ERROR));
        fclose($pipes[0]);

        $output = stream_get_contents($pipes[1]);
        fclose($pipes[1]);

        $errorOutput = stream_get_contents($pipes[2]);
        fclose($pipes[2]);

        $exitCode = proc_close($process);

        if ($exitCode !== 0) {
            return [
                'ok' => false,
                'error' => trim($errorOutput) ?: 'Python termino con un error desconocido.',
            ];
        }

        try {
            $decoded = json_decode($output, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            return [
                'ok' => false,
                'error' => 'Python no devolvio JSON valido: ' . $exception->getMessage(),
            ];
        }

        return is_array($decoded)
            ? $decoded
            : ['ok' => false, 'error' => 'La respuesta de Python no tiene el formato esperado.'];
    }
}
