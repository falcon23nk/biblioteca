<?php
/**
 * Añade el campo role a la migración de users generada por Laravel.
 * Se ejecuta desde la raíz del proyecto: php scripts/patch_users_migration.php
 */
$ruta = null;
foreach (glob(__DIR__ . '/../database/migrations/*create_users_table.php') as $f) {
    $ruta = $f;
}

if ($ruta === null) {
    fwrite(STDERR, "No se ha encontrado la migración de users.\n");
    exit(1);
}

$codigo = file_get_contents($ruta);

if (str_contains($codigo, "'role'")) {
    echo "La migración de users ya tiene el campo role.\n";
    exit(0);
}

$buscar    = '$table->string(\'password\');';
$remplazar = '$table->string(\'password\');' . "\n"
           . '            $table->string(\'role\', 20)->default(\'lector\');';

if (!str_contains($codigo, $buscar)) {
    fwrite(STDERR, "No se ha encontrado la columna password en la migración.\n");
    exit(1);
}

$codigo = str_replace($buscar, $remplazar, $codigo);
file_put_contents($ruta, $codigo);

echo "Campo role añadido a " . basename($ruta) . "\n";
