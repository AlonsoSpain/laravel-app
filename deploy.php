<?php

namespace Deployer;

require 'recipe/laravel.php';

set('application', 'mi-proyecto-laravel');

set('repository', 'https://github.com/AlonsoSpain/laravel-app');

// La rama principal de este repositorio se llama master.
set('branch', 'master');

// Extrae el contenido de src como raíz de la release.
set('sub_directory', 'src');
set('update_code_strategy', 'archive');

set('public_path', 'public');

set('keep_releases', 5);

set('git_tty', true);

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

host('aws')
    ->set('hostname', '3.93.215.100')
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

task('reload:php-fpm', function () {
    run('sudo /etc/init.d/php8.5-fpm restart');
});

after('deploy', 'reload:php-fpm');

after('deploy:failed', 'deploy:unlock');
