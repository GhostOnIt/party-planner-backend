<?php
// Execute only in staging. Restores the latest S3 dump into a disposable database.
require '/var/www/vendor/autoload.php';
$app = require '/var/www/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (!app()->environment('staging')) { fwrite(STDERR, "Staging only.\n"); exit(2); }
$database = 'pp_restore_check_'.bin2hex(random_bytes(6));
$created = false;
$phase = 'download';
$zipPath = tempnam(sys_get_temp_dir(), 'pp-backup-');
$sqlPath = tempnam(sys_get_temp_dir(), 'pp-restore-');
$gzipPath = tempnam(sys_get_temp_dir(), 'pp-gzip-');
try {
    $disk = Illuminate\Support\Facades\Storage::disk(config('backup.backup.destination.disks')[0]);
    $files = array_filter($disk->allFiles(config('backup.backup.name')), fn ($file) => str_ends_with($file, '.zip'));
    sort($files);
    $latest = end($files);
    if (!$latest) { throw new RuntimeException('No backup found'); }
    $in = $disk->readStream($latest); $out = fopen($zipPath, 'wb');
    if (!$in || !$out) { throw new RuntimeException('Cannot read backup'); }
    stream_copy_to_stream($in, $out); fclose($in); fclose($out);
    $phase = 'open-archive';
    $zip = new ZipArchive;
    if ($zip->open($zipPath) !== true) { throw new RuntimeException('Invalid backup archive'); }
    $entry = null;
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $name = $zip->getNameIndex($i);
        if (str_ends_with($name, '.sql.gz') || str_ends_with($name, '.sql')) { $entry = $name; break; }
    }
    $phase = 'find-sql';
    if (!$entry) { throw new RuntimeException('No SQL dump found'); }
    $in = $zip->getStream($entry); $out = fopen($gzipPath, 'wb');
    stream_copy_to_stream($in, $out); fclose($in); fclose($out); $zip->close();
    if (str_ends_with($entry, '.gz')) {
        $in = gzopen($gzipPath, 'rb'); $out = fopen($sqlPath, 'wb');
        while (!gzeof($in)) { fwrite($out, gzread($in, 1048576)); }
        gzclose($in); fclose($out);
    } else { copy($gzipPath, $sqlPath); }
    $phase = 'database-connection';
    $config = Illuminate\Support\Facades\DB::connection()->getConfig();
    $pgEnv = [];
    foreach (['PGHOST'=>'host','PGPORT'=>'port','PGUSER'=>'username','PGPASSWORD'=>'password'] as $key=>$field) {
        $pgEnv[$key] = (string) $config[$field];
    }
    $pgEnv['PGSSLMODE'] = 'prefer';
    $run = function (array $command) use ($pgEnv) {
        $process = new Symfony\Component\Process\Process($command, null, $pgEnv);
        $process->setTimeout(180); $process->run();
        if (!$process->isSuccessful()) {
            $message = $process->getErrorOutput();
            foreach (['password', 'username', 'host', 'database'] as $field) {
                $value = (string) config('database.connections.pgsql.'.$field);
                if ($value !== '') $message = str_replace($value, '[redacted]', $message);
            }
            fwrite(STDERR, substr($message, 0, 500));
            throw new RuntimeException('Restore verification command failed: '.$command[0]);
        }
        return trim($process->getOutput());
    };
    $phase = 'create-disposable-database';
    $run(['/usr/bin/createdb', $database]); $created = true;
    $phase = 'restore-sql';
    $run(['/usr/bin/psql', '-X', '-v', 'ON_ERROR_STOP=1', '--single-transaction', '--dbname', $database, '--file', $sqlPath]);
    $tables = (int) $run(['/usr/bin/psql', '-X', '-tA', '--dbname', $database, '-c', "select count(*) from information_schema.tables where table_schema = 'public' and table_type = 'BASE TABLE'"]);
    if ($tables < 1) { throw new RuntimeException('Restored database has no tables'); }
    echo "S3 backup restored successfully into isolated staging database; tables={$tables}.\n";
} catch (Throwable $error) {
    // Never print SQL, credentials or the provider response.
    fwrite(STDERR, 'Restore verification failed at '.$phase.' ('.get_class($error).").\n");
    $exitCode = 1;
} finally {
    if ($created) {
        $process = new Symfony\Component\Process\Process(['/usr/bin/dropdb', $database], null, $pgEnv);
        $process->setTimeout(30); $process->run();
        if (!$process->isSuccessful()) { fwrite(STDERR, "Disposable database cleanup failed.\n"); $exitCode = 1; }
        else { echo "Disposable restore database removed.\n"; }
    }
    foreach ([$zipPath, $sqlPath, $gzipPath] as $file) { if (is_file($file)) unlink($file); }
}
exit($exitCode ?? 0);
