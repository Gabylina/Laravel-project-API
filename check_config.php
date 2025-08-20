<?php
// Ejecuta: php check_config.php
// Verifica que cada config/*.php devuelva un array.
// Cargamos autoloader de Composer y simulamos helpers mínimos.

// 1) Autoloader de Composer (para que exista Illuminate\Support\Str, etc.)
$autoload = __DIR__ . '/vendor/autoload.php';
if (file_exists($autoload)) {
    require $autoload;
}

// 2) Helpers mínimos simulados
if (!function_exists('env')) {
    function env($key, $default = null) { return $default; }
}
if (!function_exists('base_path')) {
    function base_path($path = '') {
        $base = __DIR__;
        return $path ? $base . '/' . ltrim($path, '/') : $base;
    }
}
if (!function_exists('app_path'))      { function app_path($p=''){return base_path('app'.($p?'/'.ltrim($p,'/') : ''));} }
if (!function_exists('config_path'))   { function config_path($p=''){return base_path('config'.($p?'/'.ltrim($p,'/') : ''));} }
if (!function_exists('database_path')) { function database_path($p=''){return base_path('database'.($p?'/'.ltrim($p,'/') : ''));} }
if (!function_exists('public_path'))   { function public_path($p=''){return base_path('public'.($p?'/'.ltrim($p,'/') : ''));} }
if (!function_exists('resource_path')) { function resource_path($p=''){return base_path('resources'.($p?'/'.ltrim($p,'/') : ''));} }
if (!function_exists('storage_path'))  { function storage_path($p=''){return base_path('storage'.($p?'/'.ltrim($p,'/') : ''));} }

// 3) Chequeo
$bad = [];
$files = glob(__DIR__ . '/config/*.php');
sort($files);

foreach ($files as $f) {
    $r = @include $f;  // suprime warnings
    if (!is_array($r)) {
        $bad[] = basename($f) . ' -> devuelve ' . gettype($r);
    }
}

if (!$bad) {
    echo "OK: todos los archivos de config devuelven array.\n";
    exit(0);
}

echo "Archivos problemáticos:\n";
foreach ($bad as $b) {
    echo " - {$b}\n";
}
exit(1);
