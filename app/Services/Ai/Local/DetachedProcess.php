<?php

namespace App\Services\Ai\Local;

use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

/**
 * Starts a program that outlives the web request which asked for it (a model download or the
 * model engine itself), and later checks on it / stops it by process id.
 *
 * Linux and macOS go through a detached shell (setsid + nohup); Windows through PowerShell's
 * Start-Process. Output goes to the given log file (Windows keeps stderr in "<log>.err").
 */
class DetachedProcess
{
    public static function isWindows(): bool
    {
        return PHP_OS_FAMILY === 'Windows';
    }

    /**
     * @param  list<string>  $command  the program followed by its arguments
     * @return int the process id, 0 when it could not be started
     */
    public function start(array $command, ?string $log = null, ?string $cwd = null): int
    {
        $shell = self::isWindows()
            ? new Process(['powershell', '-NoProfile', '-NonInteractive', '-ExecutionPolicy', 'Bypass', '-Command', self::windowsScript($command, $log, $cwd)])
            : Process::fromShellCommandline(self::unixCommand($command, $log, (new ExecutableFinder)->find('setsid')), $cwd);

        $shell->setTimeout(30)->run();

        return (int) trim($shell->getOutput());
    }

    public function alive(int $pid): bool
    {
        if ($pid <= 0) {
            return false;
        }
        if (self::isWindows()) {
            $list = new Process(['tasklist', '/FI', "PID eq {$pid}", '/NH', '/FO', 'CSV']);
            $list->run();

            return str_contains($list->getOutput(), '"'.$pid.'"');
        }
        if (function_exists('posix_kill')) {
            return @posix_kill($pid, 0);
        }

        return is_dir("/proc/{$pid}");
    }

    /**
     * Asks the process to end; $force kills it outright.
     *
     * A process id of 0 or less is never signalled: kill(0) goes to the whole process group of the caller (the web
     * server or the test run) and kill(-1) to every process the user owns. A program that failed to start has pid 0.
     */
    public function kill(int $pid, bool $force = false): void
    {
        if ($pid <= 0) {
            return;
        }
        if (self::isWindows()) {
            (new Process(['taskkill', '/PID', (string) $pid, '/T', '/F']))->run();

            return;
        }
        if (function_exists('posix_kill')) {
            @posix_kill($pid, $force ? 9 : 15);

            return;
        }
        (new Process(['kill', $force ? '-9' : '-15', (string) $pid]))->run();
    }

    /**
     * The shell line that starts the program detached and prints its pid.
     *
     * @param  list<string>  $command
     */
    public static function unixCommand(array $command, ?string $log, ?string $setsid): string
    {
        return sprintf(
            '%s %s nohup %s > %s 2>&1 & echo $!',
            self::closeInheritedDescriptors(),
            $setsid ? escapeshellarg($setsid) : '',
            implode(' ', array_map('escapeshellarg', $command)),
            escapeshellarg($log ?? '/dev/null'),
        );
    }

    /**
     * Shell lines that close the descriptors above 2 before the program starts. The program must not keep what the
     * web server holds open: started from "php artisan serve" it would inherit the server's listening socket and
     * go on answering the app's requests (404s, hangs) for as long as it runs.
     *
     * Only bash can name a descriptor above 9. In dash (the default /bin/sh of Debian and Ubuntu, so of the Docker
     * image and of CI runners) "exec 142>&-" reads as "run a program called 142" and, as an exec that fails, ends
     * the whole shell before the program is started (exit 127, nothing printed, process id 0). So dash only closes
     * 3 to 9 and leaves the rest; the usual leaks sit below 10.
     */
    private static function closeInheritedDescriptors(): string
    {
        return 'for f in /dev/fd/*; do n=${f##*/}; case $n in 0|1|2|"*") ;; [3-9]) eval "exec $n>&-" 2>/dev/null ;; *) [ -n "${BASH_VERSION-}" ] && eval "exec $n>&-" 2>/dev/null ;; esac; done;';
    }

    /**
     * The PowerShell script that starts the program hidden and prints its pid.
     *
     * @param  list<string>  $command
     */
    public static function windowsScript(array $command, ?string $log, ?string $cwd): string
    {
        $program = array_shift($command);
        $script = '(Start-Process -FilePath '.self::powershellString((string) $program).' -WindowStyle Hidden -PassThru';

        if ($command !== []) {
            $script .= ' -ArgumentList '.self::powershellString(implode(' ', array_map(self::windowsArgument(...), $command)));
        }
        if ($log !== null) {
            $script .= ' -RedirectStandardOutput '.self::powershellString($log).' -RedirectStandardError '.self::powershellString($log.'.err');
        }
        if ($cwd !== null) {
            $script .= ' -WorkingDirectory '.self::powershellString($cwd);
        }

        return $script.').Id';
    }

    private static function powershellString(string $value): string
    {
        return "'".str_replace("'", "''", $value)."'";
    }

    /** One argument of a Windows command line: quoted when it holds spaces. */
    private static function windowsArgument(string $value): string
    {
        return preg_match('/[\s"]/', $value) === 1 ? '"'.str_replace('"', '\\"', $value).'"' : $value;
    }
}
