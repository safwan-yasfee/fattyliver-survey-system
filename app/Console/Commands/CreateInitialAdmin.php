
<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CreateInitialAdmin extends Command
{
    protected $signature = 'study:create-admin';

    protected $description =
        'Securely initialize the first administrator account';

    public function handle(): int
    {
        // Require an interactive terminal.
        if (!$this->input->isInteractive()) {
            $this->error(
                'This command requires an interactive terminal.'
            );

            return self::FAILURE;
        }

        // Restrict initialization to a fresh user database.
        if (User::query()->exists()) {
            $this->error(
                'User accounts already exist. Initialization denied.'
            );

            return self::FAILURE;
        }

        // Verify that the Admin role has been initialized.
        if (!Role::where('name', 'Admin')->exists()) {
            $this->error(
                'Admin role not found. Initialize the database first.'
            );

            return self::FAILURE;
        }

        $this->info('Initial Administrator Setup');

        $name = trim((string) $this->ask('Administrator name'));

        $email = Str::lower(
            trim((string) $this->ask('Administrator email'))
        );

        // Password input remains hidden.
        $password = (string) $this->secret(
            'Enter a strong password',
            false
        );

        $confirmation = (string) $this->secret(
            'Confirm password',
            false
        );

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:16',
                'confirmed',
            ],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        // Prevent bcrypt password truncation.
        if (strlen($password) > 72) {
            $this->error(
                'Password must not exceed 72 bytes.'
            );

            return self::FAILURE;
        }

        if (!$this->confirm(
            'Create the initial Admin in the configured database?',
            false
        )) {
            $this->warn('Account creation cancelled.');

            return self::FAILURE;
        }

        $created = DB::transaction(function () use (
            $name,
            $email,
            $password
        ): bool {

            $role = Role::query()
                ->where('name', 'Admin')
                ->lockForUpdate()
                ->firstOrFail();

            // Recheck inside the transaction.
            if (User::query()->exists()) {
                return false;
            }

            $user = new User();

            $user->name = $name;
            $user->email = $email;
            $user->password = Hash::make($password);

            $user->role_id = $role->id;
            $user->status = 'active';
            $user->is_active = true;

            $user->approved_at = now();
            $user->password_set_at = now();

            $user->temporary_password_expires_at = null;
            $user->email_verified_at = null;
            $user->remember_token = null;

            $user->save();

            return true;
        });

        if (!$created) {
            $this->error(
                'Initialization denied because accounts already exist.'
            );

            return self::FAILURE;
        }

        $this->newLine();

        $this->info('Initial administrator created successfully.');

        $this->line(
            'Email OTP verification is required during login.'
        );

        return self::SUCCESS;
    }
}
