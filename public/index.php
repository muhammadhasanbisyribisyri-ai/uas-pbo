<?php
declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
define('APP_CONFIG', require ROOT_PATH . '/config/config.php');
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

date_default_timezone_set(APP_CONFIG['app']['timezone']);
error_reporting(E_ALL);
ini_set('display_errors', APP_CONFIG['app']['debug'] ? '1' : '0');

// Autoloader sederhana (nama kelas = nama file)
spl_autoload_register(function (string $class): void {
    foreach (['app/core', 'app/controllers', 'app/models'] as $dir) {
        $file = ROOT_PATH . "/$dir/$class.php";
        if (is_file($file)) { require $file; return; }
    }
});

require ROOT_PATH . '/app/core/helpers.php';

Auth::startSession();
Auth::refresh();

$router = new Router();
require ROOT_PATH . '/config/routes.php';
$router->dispatch($_SERVER['REQUEST_METHOD'], $_GET['url'] ?? '');
