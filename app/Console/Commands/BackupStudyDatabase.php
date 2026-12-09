<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;
use RuntimeException;
use Throwable;

class BackupStudyDatabase extends Command
{
    /*
    |--------------------------------------------------------------------------
    | Artisan command configuration
    |--------------------------------------------------------------------------
    */

    protected $signature = 'study:backup
        {--binary= : MariaDB dump executable path}
        {--key-file= : External encryption key file path}
        {--preview : Check backup configuration without creating a backup}';

    protected $description =
        'Create an encrypted backup of the study database';

    private const MAGIC = "FLBK1";

    /*
    |--------------------------------------------------------------------------
    | Main backup operation
    |--------------------------------------------------------------------------
    */

    public function handle(): int
    {
        $handle = null;

        $temporaryPath = null;

        $finalPath = null;

        $checksumPath = null;

        $process = null;

        $key = null;

        $state = null;

        $completed = false;

        try {

            /*
             * Validate database configuration.
             */

            $connectionName = config('database.default');

            $connection = DB::connection($connectionName);

            $configuration = $connection->getConfig();

            $driver = $configuration['driver'] ?? '';

            if (!in_array($driver, ['mysql', 'mariadb'], true)) {

                throw new RuntimeException(
                    'Unsupported database driver.'
                );

            }

            $database = $connection->getDatabaseName();

            $host = $configuration['host'] ?? '127.0.0.1';

            $port = (string) (
                $configuration['port'] ?? 3306
            );

            $username = (string) (
                $configuration['username'] ?? ''
            );

            $password = (string) (
                $configuration['password'] ?? ''
            );

            if (
                !is_string($database)
                || !preg_match('/^[A-Za-z0-9_]+$/', $database)
                || !is_string($host)
                || $username === ''
            ) {

                throw new RuntimeException(
                    'Invalid database configuration.'
                );

            }

            /*
             * Validate MariaDB backup executable.
             */

            $binary = $this->option('binary');

            if (!$binary) {

                $binary = PHP_OS_FAMILY === 'Windows'

                    ? 'C:/xampp/mysql/bin/mariadb-dump.exe'

                    : '/usr/bin/mariadb-dump';

            }

            if (!is_file($binary)) {

                throw new RuntimeException(
                    'MariaDB dump executable was not found.'
                );

            }

            /*
             * Check encryption support.
             */

            if (!extension_loaded('sodium')) {

                throw new RuntimeException(
                    'The PHP Sodium extension is required.'
                );

            }

            /*
             * Validate the external encryption key.
             */

            $keyFile = $this->option('key-file');

            if (!$keyFile) {

                throw new RuntimeException(
                    'An external backup key file is required.'
                );

            }

            $realKeyPath = realpath($keyFile);

            if (
                $realKeyPath === false
                || !is_file($realKeyPath)
                || !is_readable($realKeyPath)
            ) {

                throw new RuntimeException(
                    'The backup encryption key is unavailable.'
                );

            }

            $projectRoot = realpath(base_path());

            $normalizedKeyPath = str_replace(
                '\\',
                '/',
                $realKeyPath
            );

            $normalizedProjectRoot = rtrim(
                str_replace('\\', '/', $projectRoot),
                '/'
            ) . '/';

            if (PHP_OS_FAMILY === 'Windows') {

                $normalizedKeyPath = strtolower(
                    $normalizedKeyPath
                );

                $normalizedProjectRoot = strtolower(
                    $normalizedProjectRoot
                );

            }

            if (
                str_starts_with(
                    $normalizedKeyPath,
                    $normalizedProjectRoot
                )
            ) {

                throw new RuntimeException(
                    'The encryption key must be stored outside the project.'
                );

            }

            $key = file_get_contents($realKeyPath);

            if (
                $key === false
                || strlen($key) !==
                    SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_KEYBYTES
            ) {

                throw new RuntimeException(
                    'The backup encryption key must contain exactly 32 bytes.'
                );

            }

            /*
             * Verify database connectivity.
             */

            $connection->getPdo();

            /*
             * Ensure transactional tables are used.
             */

            $unsupportedTables = $connection->selectOne(
                "SELECT COUNT(*) AS total
                 FROM information_schema.tables
                 WHERE table_schema = ?
                 AND table_type = 'BASE TABLE'
                 AND (
                    engine IS NULL
                    OR UPPER(engine) <> 'INNODB'
                 )",
                [$database]
            );

            if ((int) $unsupportedTables->total > 0) {

                throw new RuntimeException(
                    'Non-InnoDB tables require a separate backup strategy.'
                );

            }

            $tableCount = $connection->selectOne(
                "SELECT COUNT(*) AS total
                 FROM information_schema.tables
                 WHERE table_schema = ?
                 AND table_type = 'BASE TABLE'",
                [$database]
            );

            if ((int) $tableCount->total === 0) {

                throw new RuntimeException(
                    'The selected database contains no base tables.'
                );

            }

            $backupDirectory = storage_path(
                'app/private/backups'
            );

            /*
             * Preview mode performs no backup writes.
             */

            if ($this->option('preview')) {

                $this->info('Database backup configuration');

                $this->table(

                    ['Setting', 'Value'],

                    [

                        ['Database', $database],

                        ['Database driver', $driver],

                        ['Host', $host],

                        ['Port', $port],

                        [
                            'Database tables',
                            (string) $tableCount->total
                        ],

                        ['Storage engine', 'InnoDB'],

                        ['Dump executable', $binary],

                        ['Backup directory', $backupDirectory],

                        [
                            'Encryption',
                            'XChaCha20-Poly1305'
                        ],

                        ['Encryption key', 'Available'],

                        ['Backup created', 'No'],

                    ]

                );

                $this->info(
                    'Preview completed successfully.'
                );

                return self::SUCCESS;

            }

            /*
             * Create private backup directory.
             */

            if (
                !is_dir($backupDirectory)
                && !mkdir($backupDirectory, 0700, true)
                && !is_dir($backupDirectory)
            ) {

                throw new RuntimeException(
                    'Unable to create the backup directory.'
                );

            }

            if (!is_writable($backupDirectory)) {

                throw new RuntimeException(
                    'The backup directory is not writable.'
                );

            }

            /*
             * Generate a unique backup filename.
             */

            $timestamp = now('UTC')->format(
                'Ymd_His'
            );

            $randomSuffix = bin2hex(
                random_bytes(6)
            );

            $filename = $database

                . '_'

                . $timestamp

                . '_'

                . $randomSuffix

                . '.sql.enc';

            $finalPath = $backupDirectory

                . DIRECTORY_SEPARATOR

                . $filename;

            $temporaryPath = $finalPath . '.partial';

            $checksumPath = $finalPath . '.sha256';

            /*
             * Open an exclusive temporary encrypted file.
             */

            $handle = fopen(
                $temporaryPath,
                'xb'
            );

            if ($handle === false) {

                throw new RuntimeException(
                    'Unable to open the backup output file.'
                );

            }

            /*
             * Initialize authenticated streaming encryption.
             */

            [$state, $header] =
                sodium_crypto_secretstream_xchacha20poly1305_init_push(
                    $key
                );

            $this->writeAll(

                $handle,

                self::MAGIC . $header

            );

            /*
             * Build the dump process.
             *
             * No shell command concatenation.
             * No password in command-line arguments.
             */

            $arguments = [

                $binary,

                '--no-defaults',

                '--protocol=tcp',

                '--host=' . $host,

                '--port=' . $port,

                '--user=' . $username,

                '--single-transaction',

                '--quick',

                '--skip-lock-tables',

                '--default-character-set=utf8mb4',

                '--routines',

                '--events',

                '--triggers',

                '--hex-blob',

                $database,

            ];

            $process = new Process(

                $arguments,

                base_path(),

                [

                    'MYSQL_PWD' => $password,

                ]

            );

            $process->setTimeout(1800);

            $plainBytes = 0;

            $this->info(
                'Creating encrypted database backup...'
            );

            /*
             * Encrypt SQL directly from process output.
             *
             * No plaintext SQL backup file is created.
             */

            $process->run(function (
                string $type,
                string $buffer
            ) use (
                &$state,
                &$plainBytes,
                $handle,
                $process
            ): void {

                if ($type === Process::OUT) {

                    foreach (
                        str_split($buffer, 65536)
                        as $chunk
                    ) {

                        $encrypted =
                            sodium_crypto_secretstream_xchacha20poly1305_push(

                                $state,

                                $chunk,

                                '',

                                SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_TAG_MESSAGE

                            );

                        $this->writeAll(

                            $handle,

                            pack('N', strlen($encrypted))

                            . $encrypted

                        );

                        $plainBytes += strlen($chunk);

                    }

                    $process->clearOutput();

                } else {

                    // Avoid retaining sensitive diagnostic output.

                    $process->clearErrorOutput();

                }

            });

            if (!$process->isSuccessful()) {

                throw new RuntimeException(
                    'MariaDB dump failed.'
                );

            }

            if ($plainBytes === 0) {

                throw new RuntimeException(
                    'The database dump produced no output.'
                );

            }

            /*
             * Write authenticated end-of-stream marker.
             */

            $finalChunk =
                sodium_crypto_secretstream_xchacha20poly1305_push(

                    $state,

                    '',

                    '',

                    SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_TAG_FINAL

                );

            $this->writeAll(

                $handle,

                pack('N', strlen($finalChunk))

                . $finalChunk

            );

            if (!fflush($handle)) {

                throw new RuntimeException(
                    'Unable to flush backup output.'
                );

            }

            if (
                function_exists('fsync')
                && !fsync($handle)
            ) {

                throw new RuntimeException(
                    'Unable to synchronize backup output.'
                );

            }

            fclose($handle);

            $handle = null;

            /*
             * Publish the completed encrypted backup.
             */

            if (!rename($temporaryPath, $finalPath)) {

                throw new RuntimeException(
                    'Unable to finalize the encrypted backup.'
                );

            }

            /*
             * Create SHA-256 checksum.
             */

            $checksum = hash_file(

                'sha256',

                $finalPath

            );

            if ($checksum === false) {

                throw new RuntimeException(
                    'Unable to calculate backup checksum.'
                );

            }

            $checksumContent = $checksum

                . '  '

                . $filename

                . PHP_EOL;

            if (
                file_put_contents(
                    $checksumPath,
                    $checksumContent,
                    LOCK_EX
                ) !== strlen($checksumContent)
            ) {

                throw new RuntimeException(
                    'Unable to save the checksum file.'
                );

            }

            clearstatcache(true, $finalPath);

            $fileSize = filesize($finalPath);

            if ($fileSize === false || $fileSize === 0) {

                throw new RuntimeException(
                    'Invalid encrypted backup size.'
                );

            }

            $completed = true;

            /*
             * Display non-sensitive backup information.
             */

            $this->newLine();

            $this->info(
                'Encrypted database backup completed successfully.'
            );

            $this->table(

                ['Item', 'Value'],

                [

                    ['Database', $database],

                    [
                        'Tables',
                        (string) $tableCount->total
                    ],

                    ['Backup file', $filename],

                    [
                        'Encrypted size',
                        number_format(
                            $fileSize / 1024,
                            2
                        ) . ' KB'
                    ],

                    [
                        'Encryption',
                        'XChaCha20-Poly1305'
                    ],

                    [
                        'Checksum',
                        'SHA-256 generated'
                    ],

                    [
                        'Location',
                        $backupDirectory
                    ],

                ]

            );

            return self::SUCCESS;

        } catch (Throwable $exception) {

            /*
             * Do not print raw process output,
             * credentials or SQL contents.
             */

            $this->error(
                'Backup failed. Check the database connection, encryption key, storage permissions and dump executable.'
            );

            $this->warn(
                'No completed backup has been accepted.'
            );

            return self::FAILURE;

        } finally {

            if (
                $process instanceof Process
                && $process->isRunning()
            ) {

                $process->stop(0);

            }

            if (is_resource($handle)) {

                fclose($handle);

            }

            /*
             * Remove incomplete output on failure.
             */

            if (!$completed) {

                foreach (
                    [
                        $temporaryPath,
                        $finalPath,
                        $checksumPath
                    ] as $path
                ) {

                    if (
                        is_string($path)
                        && is_file($path)
                    ) {

                        @unlink($path);

                    }

                }

            }

            /*
             * Clear encryption material from memory
             * where supported.
             */

            if (is_string($key)) {

                sodium_memzero($key);

            }

            if (is_string($state)) {

                sodium_memzero($state);

            }

        }
    }

    /*
    |--------------------------------------------------------------------------
    | Reliable binary file writing
    |--------------------------------------------------------------------------
    */

    private function writeAll(
        $handle,
        string $data
    ): void {

        $length = strlen($data);

        $offset = 0;

        while ($offset < $length) {

            $written = fwrite(

                $handle,

                substr($data, $offset)

            );

            if (
                $written === false
                || $written === 0
            ) {

                throw new RuntimeException(
                    'Unable to write encrypted backup data.'
                );

            }

            $offset += $written;

        }
    }
}