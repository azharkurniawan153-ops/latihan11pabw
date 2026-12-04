<?php

/**
 * Menerapkan perubahan Modul 11 yang tidak bisa sekadar ditimpa:
 *  - app/Models/User.php  : tambah HasApiTokens + relasi posts()
 *  - .env                 : atur koneksi MySQL (blog_laravel) + FRONTEND_URL
 *
 * Jalankan dari root proyek Laravel:  php setup/apply.php
 */

$root = getcwd();

// ---------- 1. User.php ----------
$userFile = $root . '/app/Models/User.php';
if (! file_exists($userFile)) {
    fwrite(STDERR, "app/Models/User.php tidak ditemukan. Jalankan dari root proyek Laravel.\n");
    exit(1);
}

$user = file_get_contents($userFile);

if (! str_contains($user, 'HasApiTokens')) {
    // import
    $user = preg_replace(
        '/^namespace App\\\\Models;\R/m',
        "namespace App\\Models;\n\nuse Laravel\\Sanctum\\HasApiTokens;",
        $user,
        1
    );
    // trait
    $user = preg_replace(
        '/use\s+HasFactory\s*,\s*Notifiable\s*;/',
        'use HasApiTokens, HasFactory, Notifiable;',
        $user,
        1,
        $count
    );
    if ($count === 0) {
        fwrite(STDERR, "Baris 'use HasFactory, Notifiable;' tidak ditemukan; tambahkan HasApiTokens secara manual.\n");
    }
}

if (! str_contains($user, 'function posts()')) {
    $method = "\n    public function posts()\n    {\n        return \$this->hasMany(Post::class);\n    }\n";
    $pos = strrpos($user, '}');
    $user = substr($user, 0, $pos) . $method . "}\n";
}

file_put_contents($userFile, $user);
echo "OK  app/Models/User.php\n";

// ---------- 2. .env ----------
$envFile = $root . '/.env';
if (! file_exists($envFile)) {
    if (file_exists($root . '/.env.example')) {
        copy($root . '/.env.example', $envFile);
    } else {
        fwrite(STDERR, ".env tidak ada; lewati.\n");
        exit(0);
    }
}

$env = file_get_contents($envFile);
$set = [
    'DB_CONNECTION' => 'mysql',
    'DB_HOST'       => '127.0.0.1',
    'DB_PORT'       => '3306',
    'DB_DATABASE'   => 'blog_laravel',
    'DB_USERNAME'   => 'root',
    'DB_PASSWORD'   => '',
];

foreach ($set as $key => $value) {
    $line = "$key=$value";
    if (preg_match("/^#?\s*$key=.*$/m", $env)) {
        $env = preg_replace("/^#?\s*$key=.*$/m", $line, $env, 1);
    } else {
        $env .= "\n$line";
    }
}

if (! preg_match('/^FRONTEND_URL=/m', $env)) {
    $env = rtrim($env) . "\n\nFRONTEND_URL=http://localhost:5173\n";
}

file_put_contents($envFile, $env);
echo "OK  .env (DB_* dan FRONTEND_URL)\n";
