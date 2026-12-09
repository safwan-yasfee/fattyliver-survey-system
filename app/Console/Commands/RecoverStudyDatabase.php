<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RuntimeException;
use Throwable;

class RecoverStudyDatabase extends Command
{
    protected $signature = 'study:recover
        {backup : Encrypted database backup path}
        {--key-file= : External encryption key path}
        {--verify-only : Verify without creating a decrypted file}
        {--output= : Private decrypted SQL output path}';

    protected $description =
        'Verify and decrypt an encrypted study database backup';

    private const MAGIC = 'FLBK1';

    private const CHUNK_SIZE = 65536;

    public function handle(): int
    {
        $input = null;
        $output = null;
        $key = null;
        $state = null;
        $temporaryPath = null;
        $published = false;

        try {

            /*
            |--------------------------------------------------------------------------
            | Encryption prerequisites
            |--------------------------------------------------------------------------
            */

            if (!extension_loaded('sodium')) {
                throw new RuntimeException(
                    'The PHP Sodium extension is required.'
                );
            }

            $backupPath = realpath(
                (string) $this->argument('backup')
            );

            if (
                $backupPath === false
                || !is_file($backupPath)
                || !is_readable($backupPath)
            ) {
                throw new RuntimeException(
                    'Encrypted backup file is unavailable.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Validate operation mode
            |--------------------------------------------------------------------------
            */

            $verifyOnly = (bool) $this->option('verify-only');

            $outputOption = $this->option('output');

            if ($verifyOnly && $outputOption) {
                throw new RuntimeException(
                    'Verification mode must not specify an output file.'
                );
            }

            if (!$verifyOnly && !$outputOption) {
                throw new RuntimeException(
                    'Specify --verify-only or a private --output path.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Validate external encryption key
            |--------------------------------------------------------------------------
            */

            $keyFile = $this->option('key-file');

            if (!$keyFile) {
                throw new RuntimeException(
                    'An external encryption key is required.'
                );
            }

            $keyPath = realpath($keyFile);

            if (
                $keyPath === false
                || !is_file($keyPath)
                || !is_readable($keyPath)
            ) {
                throw new RuntimeException(
                    'Encryption key file is unavailable.'
                );
            }

            $projectRoot = realpath(base_path());

            if (
                $projectRoot === false
                || $this->isInside($keyPath, $projectRoot)
            ) {
                throw new RuntimeException(
                    'The encryption key must remain outside the project.'
                );
            }

            $key = file_get_contents($keyPath);

            if (
                !is_string($key)
                || strlen($key) !==
                    SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_KEYBYTES
            ) {
                throw new RuntimeException(
                    'Invalid encryption key length.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Verify SHA-256 checksum
            |--------------------------------------------------------------------------
            */

            $checksumPath = $backupPath . '.sha256';

            if (
                !is_file($checksumPath)
                || !is_readable($checksumPath)
            ) {
                throw new RuntimeException(
                    'Backup checksum file is missing.'
                );
            }

            $checksumContent = file_get_contents(
                $checksumPath
            );

            if (
                !is_string($checksumContent)
                || !preg_match(
                    '/^([a-fA-F0-9]{64})\s+/',
                    $checksumContent,
                    $matches
                )
            ) {
                throw new RuntimeException(
                    'Invalid checksum file format.'
                );
            }

            $expectedHash = strtolower($matches[1]);

            $input = fopen($backupPath, 'rb');

            if ($input === false) {
                throw new RuntimeException(
                    'Unable to open the encrypted backup.'
                );
            }

            $hashContext = hash_init('sha256');

            if (hash_update_stream($hashContext, $input) === false) {
                throw new RuntimeException(
                    'Unable to calculate backup checksum.'
                );
            }

            $actualHash = hash_final($hashContext);

            if (!hash_equals($expectedHash, $actualHash)) {
                throw new RuntimeException(
                    'Backup checksum verification failed.'
                );
            }

            if (!rewind($input)) {
                throw new RuntimeException(
                    'Unable to read the backup from its beginning.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Validate encrypted backup format
            |--------------------------------------------------------------------------
            */

            $magic = $this->readExact(
                $input,
                strlen(self::MAGIC)
            );

            if ($magic !== self::MAGIC) {
                throw new RuntimeException(
                    'Unsupported encrypted backup format.'
                );
            }

            $header = $this->readExact(
                $input,
                SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_HEADERBYTES
            );

            $state =
                sodium_crypto_secretstream_xchacha20poly1305_init_pull(
                    $header,
                    $key
                );

            /*
            |--------------------------------------------------------------------------
            | Prepare private recovery output
            |--------------------------------------------------------------------------
            */

            $finalPath = null;

            if (!$verifyOnly) {

                $privateRoot = realpath(
                    storage_path('app/private')
                );

                if ($privateRoot === false) {
                    throw new RuntimeException(
                        'Private storage directory is unavailable.'
                    );
                }

                $recoveryDirectory = realpath(
                    storage_path('app/private/recovery')
                );

                if (
                    $recoveryDirectory === false
                    || !$this->isInside(
                        $recoveryDirectory,
                        $privateRoot
                    )
                ) {
                    throw new RuntimeException(
                        'Create a protected private recovery directory first.'
                    );
                }

                $parentDirectory = realpath(
                    dirname($outputOption)
                );

                if (
                    $parentDirectory === false
                    || !$this->isInside(
                        $parentDirectory,
                        $recoveryDirectory
                    )
                ) {
                    throw new RuntimeException(
                        'Recovery output must be inside private recovery storage.'
                    );
                }

                $filename = basename($outputOption);

                if (!preg_match(
                    '/^[A-Za-z0-9_-]+\.sql$/',
                    $filename
                )) {
                    throw new RuntimeException(
                        'Invalid SQL recovery filename.'
                    );
                }

                $finalPath = $parentDirectory
                    . DIRECTORY_SEPARATOR
                    . $filename;

                if (
                    file_exists($finalPath)
                    || is_link($finalPath)
                ) {
                    throw new RuntimeException(
                        'Recovery output already exists.'
                    );
                }

                $temporaryPath = $finalPath
                    . '.'
                    . bin2hex(random_bytes(8))
                    . '.partial';

                $output = fopen(
                    $temporaryPath,
                    'xb'
                );

                if ($output === false) {
                    throw new RuntimeException(
                        'Unable to create private recovery output.'
                    );
                }

                if (PHP_OS_FAMILY !== 'Windows') {
                    chmod($temporaryPath, 0600);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Authenticate and decrypt backup chunks
            |--------------------------------------------------------------------------
            */

            $chunkCount = 0;

            $plainBytes = 0;

            $finalFound = false;

            while (!$finalFound) {

                $lengthBytes = $this->readExact(
                    $input,
                    4
                );

                $length = unpack(
                    'Nlength',
                    $lengthBytes
                )['length'];

                $overhead =
                    SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_ABYTES;

                if (
                    $length < $overhead
                    || $length > self::CHUNK_SIZE + $overhead
                ) {
                    throw new RuntimeException(
                        'Invalid encrypted chunk length.'
                    );
                }

                $encrypted = $this->readExact(
                    $input,
                    $length
                );

                $result =
                    sodium_crypto_secretstream_xchacha20poly1305_pull(
                        $state,
                        $encrypted
                    );

                if ($result === false) {
                    throw new RuntimeException(
                        'Backup authentication failed. Check the encryption key and file integrity.'
                    );
                }

                [$plaintext, $tag] = $result;

                if (
                    $tag ===
                    SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_TAG_FINAL
                ) {

                    if ($plaintext !== '') {
                        throw new RuntimeException(
                            'Invalid final backup marker.'
                        );
                    }

                    $finalFound = true;

                } elseif (
                    $tag ===
                    SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_TAG_MESSAGE
                ) {

                    $chunkCount++;

                    $plainBytes += strlen($plaintext);

                    if (is_resource($output)) {
                        $this->writeAll(
                            $output,
                            $plaintext
                        );
                    }

                } else {

                    throw new RuntimeException(
                        'Unexpected encryption message type.'
                    );
                }

                if ($plaintext !== '') {
                    sodium_memzero($plaintext);
                }

                unset($result);
            }

            /*
            |--------------------------------------------------------------------------
            | Reject incomplete or unexpected trailing data
            |--------------------------------------------------------------------------
            */

            $trailing = fread($input, 1);

            if (
                $trailing === false
                || $trailing !== ''
                || !feof($input)
            ) {
                throw new RuntimeException(
                    'Unexpected data after the final backup marker.'
                );
            }

            if (
                !$finalFound
                || $plainBytes === 0
                || $chunkCount === 0
            ) {
                throw new RuntimeException(
                    'The backup is incomplete or empty.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Finalize private recovery file
            |--------------------------------------------------------------------------
            */

            if (is_resource($output)) {

                if (!fflush($output)) {
                    throw new RuntimeException(
                        'Unable to flush recovery output.'
                    );
                }

                if (
                    function_exists('fsync')
                    && !fsync($output)
                ) {
                    throw new RuntimeException(
                        'Unable to synchronize recovery output.'
                    );
                }

                fclose($output);

                $output = null;

                /*
                 * Hard-link publication avoids overwriting
                 * an existing destination file.
                 */

                if (!link($temporaryPath, $finalPath)) {
                    throw new RuntimeException(
                        'Unable to publish the recovery file safely.'
                    );
                }

                $published = true;

                @unlink($temporaryPath);
            }

            /*
            |--------------------------------------------------------------------------
            | Display verification results
            |--------------------------------------------------------------------------
            */

            $this->info(
                'Backup verification completed successfully.'
            );

            $this->table(

                ['Verification', 'Result'],

                [
                    ['Backup file', basename($backupPath)],

                    ['SHA-256 checksum', 'Passed'],

                    ['Encrypted format', self::MAGIC],

                    ['Encryption authentication', 'Passed'],

                    ['Encrypted chunks', $chunkCount],

                    ['Final stream marker', 'Passed'],

                    [
                        'Decrypted SQL size',
                        number_format(
                            $plainBytes / 1024,
                            2
                        ) . ' KB'
                    ],

                    [
                        'SQL file created',
                        $verifyOnly ? 'No' : 'Yes'
                    ],

                    ['Database modified', 'No'],

                ]
            );

            if ($published) {

                $this->warn(
                    'The decrypted SQL file contains sensitive information.'
                );

                $this->line(
                    'Recovery output: ' . $finalPath
                );

                $this->warn(
                    'Keep the output private and restore only into an isolated database.'
                );
            }

            return self::SUCCESS;

        } catch (Throwable $exception) {

            $this->error(
                $exception instanceof RuntimeException
                    ? $exception->getMessage()
                    : 'Backup recovery failed.'
            );

            return self::FAILURE;

        } finally {

            if (is_resource($input)) {
                fclose($input);
            }

            if (is_resource($output)) {
                fclose($output);
            }

            if (
                is_string($temporaryPath)
                && is_file($temporaryPath)
            ) {
                @unlink($temporaryPath);
            }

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
    | Read an exact number of bytes
    |--------------------------------------------------------------------------
    */

    private function readExact(
        $handle,
        int $length
    ): string {

        $buffer = '';

        while (strlen($buffer) < $length) {

            $part = fread(
                $handle,
                $length - strlen($buffer)
            );

            if (
                $part === false
                || $part === ''
            ) {
                throw new RuntimeException(
                    'Unexpected end of encrypted backup.'
                );
            }

            $buffer .= $part;
        }

        return $buffer;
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

        $offset = 0;

        $length = strlen($data);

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
                    'Unable to write recovery output.'
                );
            }

            $offset += $written;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Path containment validation
    |--------------------------------------------------------------------------
    */

    private function isInside(
        string $path,
        string $directory
    ): bool {

        $path = rtrim(
            str_replace('\\', '/', $path),
            '/'
        );

        $directory = rtrim(
            str_replace('\\', '/', $directory),
            '/'
        );

        if (PHP_OS_FAMILY === 'Windows') {

            $path = strtolower($path);

            $directory = strtolower($directory);
        }

        return $path === $directory
            || str_starts_with(
                $path,
                $directory . '/'
            );
    }
}