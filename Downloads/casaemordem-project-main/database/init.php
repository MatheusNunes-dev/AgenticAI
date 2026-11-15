<?php
declare(strict_types=1);

/**
 * Cria o banco vazio a partir de schema.sql.
 * Execute uma vez: php database/init.php
 */

$databasePath = __DIR__ . '/casaemordem.sqlite';
$schemaPath = __DIR__ . '/schema.sql';

if (!extension_loaded('pdo_sqlite')) {
    fwrite(STDERR, "A extensão pdo_sqlite não está habilitada no PHP.\n");
    exit(1);
}

$schema = file_get_contents($schemaPath);
if ($schema === false) {
    fwrite(STDERR, "Não foi possível ler o arquivo schema.sql.\n");
    exit(1);
}

try {
    $pdo = new PDO('sqlite:' . $databasePath, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec($schema);

    echo "Banco SQLite pronto em: {$databasePath}\n";
} catch (PDOException $exception) {
    fwrite(STDERR, "Erro ao inicializar o banco: {$exception->getMessage()}\n");
    exit(1);
}
