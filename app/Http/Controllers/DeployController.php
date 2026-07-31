<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DeployController extends Controller
{
    public function __invoke(Request $request): Response
    {
        // Verify either GitHub HMAC signature or simple key
        if (! $this->authorized($request)) {
            abort(403, 'Unauthorized');
        }

        ignore_user_abort(true);
        set_time_limit(300);

        $root = base_path();
        $php  = $this->phpBinary();
        $composer = $this->composerBinary($php, $root);

        $lines   = [];
        $lines[] = "PHP:      {$php}";
        $lines[] = "Composer: {$composer}";
        $lines[] = "Root:     {$root}";
        $lines[] = '';

        foreach ($this->steps($php, $composer, $root) as $cmd) {
            $lines[] = "$ {$cmd}";
            $out = [];
            exec("{$cmd} 2>&1", $out, $code);
            foreach ($out as $line) {
                $lines[] = $line;
            }
            $lines[] = "[exit: {$code}]";
            $lines[] = '';
        }

        $lines[] = '=== DONE ===';

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain']);
    }

    private function authorized(Request $request): bool
    {
        $key = config('deploy.key');

        // GitHub webhook: verify HMAC-SHA256 signature
        $githubSig = $request->header('X-Hub-Signature-256');
        if ($githubSig && $key) {
            $expected = 'sha256=' . hash_hmac('sha256', $request->getContent(), $key);
            return hash_equals($expected, $githubSig);
        }

        // Simple key param: ?key=xxx
        return $key && hash_equals($key, (string) $request->query('key', ''));
    }

    private function steps(string $php, string $composer, string $root): array
    {
        return [
            "git -C {$root} pull origin main",
            "{$composer} install --no-dev --optimize-autoloader --working-dir={$root}",
            "{$php} {$root}/artisan migrate --force",
            "{$php} {$root}/artisan optimize:clear",
            "{$php} {$root}/artisan config:cache",
            "{$php} {$root}/artisan route:cache",
            "{$php} {$root}/artisan view:cache",
            "{$php} {$root}/artisan event:cache",
            "{$php} {$root}/artisan icons:cache",
            "{$php} {$root}/artisan filament:cache-components",
        ];
    }

    private function phpBinary(): string
    {
        $candidates = [
            '/opt/alt/php83/usr/bin/php',
            '/opt/cpanel/ea-php83/root/usr/bin/php',
            '/usr/local/bin/ea-php83',
            '/usr/bin/php83',
            '/usr/local/bin/php',
            '/usr/bin/php',
        ];
        foreach ($candidates as $c) {
            if (is_executable($c)) {
                return $c;
            }
        }
        return trim(shell_exec('which php 2>/dev/null') ?: 'php');
    }

    private function composerBinary(string $php, string $root): string
    {
        $home = '/home/sumithssign';
        $candidates = [
            trim(shell_exec('which composer 2>/dev/null') ?: ''),
            '/usr/local/bin/composer',
            '/usr/local/cpanel/3rdparty/bin/composer',
            '/usr/bin/composer',
            "{$home}/.composer/vendor/bin/composer",
            "{$home}/composer.phar",
            "{$root}/composer.phar",
        ];
        foreach ($candidates as $c) {
            if ($c && (is_executable($c) || (str_ends_with($c, '.phar') && file_exists($c)))) {
                return str_ends_with($c, '.phar') ? "{$php} {$c}" : $c;
            }
        }

        // Download composer.phar as last resort
        $phar = "{$root}/composer.phar";
        $installer = @file_get_contents('https://getcomposer.org/installer');
        if ($installer) {
            file_put_contents("{$root}/installer.php", $installer);
            shell_exec("{$php} {$root}/installer.php --install-dir={$root} --filename=composer.phar 2>&1");
            @unlink("{$root}/installer.php");
        }
        return file_exists($phar) ? "{$php} {$phar}" : 'composer';
    }
}
