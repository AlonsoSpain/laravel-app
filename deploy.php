<?php

namespace Deployer;

// esto lo que hace es instalar las tareas preparadas para laravel como dependencias, migraciones o preparar una nueva version.
require 'recipe/laravel.php';

// nombre de la aplicacion y el repositorio de donde se obtiene el codigo.
set('application', 'mi-proyecto-laravel');

set('repository', 'https://github.com/AlonsoSpain/laravel-app');

set('branch', 'master');

// el proyeto completo tiene su dockerfile, docker y otros archivos pero en donde realmente se encuentra laravel es dentro de src por eso.
set('sub_directory', 'src');
set('update_code_strategy', 'archive');

set('public_path', 'public');

// esto permite que deployer conserver las ultimas cinco versiones, permitiendo recuperar versiones con rollback.
set('keep_releases', 5);

set('git_tty', true);

// el .env y storage se mantienen entre despliegues porque contienne archivos generados por laravel, logs y sesiones.
set('shared_files', [
    '.env',
]);

set('shared_dirs', [
    'storage',
]);

set('writable_dirs', [
    'bootstrap/cache',
    'storage',
    'storage/app',
    'storage/app/public',
    'storage/framework',
    'storage/framework/cache',
    'storage/framework/cache/data',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs',
]);

set('writable_recursive', true);

// indicamos las credenciales asociadas a el servicio en la nube como la ip publica ipv4 y el usuario ssh utilizado, document root...
host('aws')
    ->set('hostname', '54.226.175.144')
    ->set('remote_user', 'sa04-deployer')
    ->set('identity_file', '~/.ssh/sa04_deployer')
    ->set('deploy_path', '/var/www/es-cipfpbatoi-deployer/html');

task('prepare:laravel-directories', function () {
    run('mkdir -p {{release_path}}/storage/app/public');
    run('mkdir -p {{release_path}}/storage/framework/cache/data');
    run('mkdir -p {{release_path}}/storage/framework/sessions');
    run('mkdir -p {{release_path}}/storage/framework/views');
    run('mkdir -p {{release_path}}/storage/logs');
});

before('artisan:optimize', 'prepare:laravel-directories');

// como siempre luego tenemos que reiniciar php para que actualice tambien el codigo fuente que se modifico y no solo el enlace simbolico, que ocurre por el OPCache.
task('reload:php-fpm', function () {
    run('sudo /etc/init.d/php8.5-fpm restart');
});

after('deploy', 'reload:php-fpm');

// si el despliegue falla elimina el bloqueo para poder volver a ejecutar el deploy -vv
after('deploy:failed', 'deploy:unlock');
