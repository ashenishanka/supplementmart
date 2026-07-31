<?php

$secret = '3967f0ebd4c8582e1a87c016c2721224bfb9db03bede02fd';

if (($_GET['key'] ?? '') !== $secret) {
    http_response_code(404);
    exit('Not found');
}

header('Content-Type: text/plain');
set_time_limit(300);

$root = dirname(__DIR__);
$home = '/home/sumithssign';

// ── PHP binary ───────────────────────────────────────────────────────────────
$phpCandidates = [
    '/opt/alt/php83/usr/bin/php',
    '/opt/cpanel/ea-php83/root/usr/bin/php',
    '/usr/local/bin/ea-php83',
    '/usr/bin/php83',
    '/usr/local/bin/php',
    '/usr/bin/php',
];
$php = null;
foreach ($phpCandidates as $c) {
    if (is_executable($c)) { $php = $c; break; }
}
if (!$php) {
    // Last resort: ask the shell
    $php = trim(shell_exec('which php 2>/dev/null') ?: '');
    if (!$php || !is_executable($php)) { die("No PHP binary found.\n"); }
}

// ── Composer binary ──────────────────────────────────────────────────────────
$composerCandidates = [
    '/usr/local/bin/composer',
    '/usr/local/cpanel/3rdparty/bin/composer',
    '/usr/bin/composer',
    '/opt/cpanel/composer/bin/composer',
    "$home/.composer/vendor/bin/composer",
    "$home/composer.phar",
    "$root/composer.phar",
];

// Also try `which composer` via shell
$whichComposer = trim(shell_exec('which composer 2>/dev/null') ?: '');
if ($whichComposer && is_executable($whichComposer)) {
    array_unshift($composerCandidates, $whichComposer);
}

$composerPhar = null;
foreach ($composerCandidates as $c) {
    if (is_executable($c) || (str_ends_with($c, '.phar') && file_exists($c))) {
        $composerPhar = $c;
        break;
    }
}

// Download composer.phar if nothing found
if (!$composerPhar) {
    echo "Composer not found in standard locations — downloading composer.phar...\n";
    $pharPath = "$root/composer.phar";
    $sig = file_get_contents('https://composer.github.io/installer.sig');
    $installer = file_get_contents('https://getcomposer.org/installer');
    if (!$installer) {
        die("Could not download Composer installer. Check allow_url_fopen.\n");
    }
    if (hash('sha384', $installer) !== trim($sig)) {
        die("Composer installer checksum mismatch.\n");
    }
    file_put_contents("$root/installer.php", $installer);
    shell_exec("{$php} {$root}/installer.php --install-dir={$root} --filename=composer.phar 2>&1");
    unlink("$root/installer.php");
    if (file_exists($pharPath)) {
        $composerPhar = $pharPath;
        echo "composer.phar downloaded to {$pharPath}\n";
    } else {
        die("Failed to download composer.phar.\n");
    }
}

// Build the composer invocation (phar vs binary)
$composerCmd = str_ends_with($composerPhar, '.phar')
    ? "{$php} {$composerPhar}"
    : $composerPhar;

echo "PHP:      {$php}\n";
echo "Composer: {$composerPhar}\n";
echo "Root:     {$root}\n\n";
flush();

// ── Helper ───────────────────────────────────────────────────────────────────
function run(string $cmd): int
{
    global $root;
    echo "$ {$cmd}\n";
    flush();
    $env = [
        'HOME'          => '/home/sumithssign',
        'COMPOSER_HOME' => '/home/sumithssign/.composer',
        'PATH'          => '/usr/local/bin:/usr/bin:/bin:' . (getenv('PATH') ?: ''),
    ];
    $process = proc_open($cmd, [1 => ['pipe','w'], 2 => ['pipe','w']], $pipes, $root, $env);
    if (!is_resource($process)) { echo "FAILED TO START\n\n"; return 1; }
    echo stream_get_contents($pipes[1]);
    echo stream_get_contents($pipes[2]);
    fclose($pipes[1]); fclose($pipes[2]);
    $code = proc_close($process);
    echo "[exit: {$code}]\n\n";
    flush();
    return $code;
}

// ── Deploy steps ─────────────────────────────────────────────────────────────

// 1. Pull latest code
run("git -C {$root} pull origin main");

// 2. Install packages (puts Telescope and all require deps on the server)
run("{$composerCmd} install --no-dev --optimize-autoloader --working-dir={$root}");

// 3. Run pending migrations
run("{$php} {$root}/artisan migrate --force");

// 4. Wipe every cache so nothing stale remains
run("{$php} {$root}/artisan optimize:clear");

// 5. Reset OPcache so PHP reloads updated files from disk
if (function_exists('opcache_reset')) {
    opcache_reset();
    echo "OPcache reset.\n\n";
} else {
    echo "OPcache not available in web SAPI — OK.\n\n";
}

// 6. Re-cache in the correct order (config must come before routes)
run("{$php} {$root}/artisan config:cache");
run("{$php} {$root}/artisan route:cache");
run("{$php} {$root}/artisan view:cache");
run("{$php} {$root}/artisan event:cache");
run("{$php} {$root}/artisan icons:cache");
run("{$php} {$root}/artisan filament:cache-components");

echo "=== DONE ===\n";
