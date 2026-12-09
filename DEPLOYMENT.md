# Fatty Liver Research & Management System

## Deployment, Security and Technical Handover Guide

**Organization:** ACI PLC  
**Application:** Fatty Liver Research & Management System  
**Document version:** 1.0  
**Prepared:** December 2026  
**Release status:** Development verification; production approval pending

---

## 1. System Overview

The Fatty Liver Research & Management System is a web-based clinical and research information system designed to support patient registration, clinical assessments, longitudinal follow-up, research data management and authorized reporting.

### 1.1 Main Features

- Clinical and research dashboards
- Role-based access control
- Patient registration and management
- Baseline, 3-month, 6-month and 12-month visits
- Clinical assessments and vital measurements
- Laboratory result management
- Elastography and fibrosis score monitoring
- Medication and adherence monitoring
- Adverse event recording
- Eligibility and informed consent management
- Clinical follow-up and appointment monitoring
- Research analytics and data completeness monitoring
- Historical data import
- PDF, Excel and CSV reporting
- Clinical record protection and revision history
- System activity audit logs
- Encrypted database backup and recovery
- English and Bangla language support

Some reporting, localization and patient education features remain subject to final development and acceptance testing.

## 2. Technology Stack

| Component | Technology |
|---|---|
| Backend | Laravel 13 |
| Programming language | PHP 8.5 |
| Database | MariaDB 10.11 |
| Frontend | Laravel Blade |
| Interface framework | Bootstrap 5 |
| PDF generation | Laravel Dompdf |
| Spreadsheet processing | PhpSpreadsheet |
| Backup encryption | Sodium XChaCha20-Poly1305 |
| Backup integrity | SHA-256 |
| Version control | Git |
| Development environment | Windows, XAMPP and VS Code |

## 3. Installation Requirements

The deployment environment must include:

- A compatible PHP runtime.
- Composer.
- MariaDB server and client utilities.
- MariaDB dump utility.
- Node.js and npm where frontend assets require compilation.
- HTTPS-enabled web server.
- Private filesystem storage.
- A persistent task scheduler.

Required PHP extensions should be checked against Composer platform requirements. The application additionally requires PDO MySQL, Sodium, GD and ZIP support for its implemented database, backup and reporting features.

Verify the environment:

```bash
php -v
composer --version
php --ri pdo_mysql
php --ri sodium
php --ri gd
php --ri zip
composer check-platform-reqs
```

## 4. Application Installation

Obtain the authorized project source code from the organization-approved repository.

Install the PHP dependencies:

```bash
composer install --no-dev --optimize-autoloader
```

Where frontend compilation is required:

```bash
npm ci
npm run build
```

Create the application environment configuration using `.env.example` as a reference.

For a completely new installation only, generate an application key:

```bash
php artisan key:generate
```

For an existing installation or restored database, retain the original application key. Regenerating it may make existing encrypted clinical information unreadable.

Configure a dedicated database and restricted application database account.

Before running migrations, confirm the target database and create a verified backup if existing records are present.

```bash
php artisan migrate:status
php artisan migrate --force
```

Do not use `migrate:fresh`, `migrate:reset` or destructive database commands against an existing clinical database.

## 5. Production Environment Configuration

Use the following settings as a production configuration reference:

```ini
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-approved-domain.example

LOG_LEVEL=warning

SESSION_LIFETIME=30
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
```

The domain shown above is a placeholder.

Configure database connection values using approved credentials. Never commit credentials, application keys or encryption keys to Git.

Retain UTC for consistent database timestamp storage. Convert user-facing dates and times to Asia/Dhaka where appropriate.

The session storage driver must be selected according to the deployment architecture. File sessions require protected persistent storage and may not be appropriate for multiple application servers.

## 6. Web Server Configuration

Configure the web server document root to point only to the application's `public` directory.

Do not expose the application root, `.env`, database files, private storage or source configuration files through the web server.

Production requirements include:

- HTTPS with a valid TLS certificate.
- Restricted filesystem permissions.
- Protected session and cache storage.
- Restricted database network access.
- Appropriate request and upload size limits.
- Controlled administrator access.

The application must not be deployed using `php artisan serve` as its production web server.

## 7. User Roles and Access Control

### Administrator

- Manage authorized user accounts.
- Manage patient records according to application permissions.
- Review clinical correction requests.
- Access system activity audit logs.
- Access authorized research and administrative functions.

### Doctor

- Access permitted patient and clinical information.
- Record clinical suggestions.
- Request authorized corrections to supported completed-visit measurements.
- Access permitted clinical revision history.

### Assistant

- Perform permitted patient registration and data-entry activities.
- Access authorized clinical records.
- Archive patient records where permitted.
- Cannot approve clinical correction requests or access administrator audit functions.

The actual access-control gates and middleware determine permissions. All roles must be verified during acceptance testing.

The clinical correction policy requires approval by the responsible clinical and organizational authorities before production use.

## 8. Database Security

The system includes:

- Unique patient study codes.
- Unique patient visit time points.
- Unique laboratory results per visit and test.
- Foreign key relationships.
- Soft deletion for patient records.
- Protection of designated completed-visit modification routes.
- Encrypted clinical revision values.
- General system audit logging.
- Database performance indexes.

Database administrators must restrict direct database access. Application-level record protection does not prevent modification through privileged database accounts.

## 9. Encrypted Database Backup

### 9.1 Backup Utility

The application provides the following Artisan command:

```bash
php artisan study:backup
```

The command requires an external encryption key file containing exactly 32 random bytes.

The backup encryption key must remain outside the application directory and must never be committed to source control.

The current development backup location is:

```text
storage/app/private/backups/
```

### 9.2 Windows Backup Procedure

Set the key file location:

```powershell
$keyFile = Join-Path $env:USERPROFILE "StudyBackupKeys\fatty_liver_backup.key"
```

Validate backup configuration:

```powershell
php artisan study:backup --preview --key-file="$keyFile"
```

Generate an encrypted backup:

```powershell
php artisan study:backup --key-file="$keyFile"
```

The command creates an encrypted database file and a SHA-256 checksum file.

### 9.3 Backup Protection

Backups must be:

- Stored outside publicly accessible directories.
- Protected using restrictive filesystem permissions.
- Copied to an approved, encrypted off-device backup destination.
- Retained according to organizational policy.
- Periodically verified through recovery testing.

The database backup does not contain uploaded patient consent documents or other separately stored application files.

Those files require an additional approved backup process.

## 10. Automatic Scheduling

The application defines the following daily schedules:

| Task | Bangladesh Time |
|---|---|
| Encrypted database backup | 2:00 AM |
| Study reminder generation | 8:00 AM |

Enable backup scheduling by setting the external `STUDY_BACKUP_KEY_FILE` environment variable for the scheduler service account.

For Windows development:

```powershell
$keyFile = Join-Path $env:USERPROFILE "StudyBackupKeys\fatty_liver_backup.key"
$env:STUDY_BACKUP_KEY_FILE = $keyFile

php artisan schedule:list
```

For local scheduler testing:

```bash
php artisan schedule:work
```

Production scheduling should use Windows Task Scheduler, Linux cron or an approved service-management platform.

For Linux, a typical scheduler configuration runs `php artisan schedule:run` every minute from the application directory. The scheduler account must have access to the required environment configuration, executable paths, backup key and private storage.

The scheduler must remain operational for automated backups to execute.

Configure failure monitoring and review backup availability regularly.

## 11. Backup Recovery

### 11.1 Verify Encrypted Backup

Select the encrypted backup and matching checksum file.

For Windows:

```powershell
$keyFile = Join-Path $env:USERPROFILE "StudyBackupKeys\fatty_liver_backup.key"

$backup = Get-ChildItem storage/app/private/backups -Filter "*.sql.enc" |
Sort-Object LastWriteTime -Descending |
Select-Object -First 1
```

Run:

```powershell
php artisan study:recover "$($backup.FullName)" --key-file="$keyFile" --verify-only
```

Successful verification confirms:

- SHA-256 checksum matching.
- Supported encrypted format.
- Authentication of encrypted chunks.
- Presence of the final authenticated stream marker.
- Non-empty decrypted content.

Verification mode does not create a plaintext SQL file or modify the database.

### 11.2 Prepare Isolated Recovery Environment

Before restoring any backup:

1. Obtain authorization from the responsible system administrator.
2. Prepare an isolated MariaDB recovery instance or database environment.
3. Create a dedicated recovery database.
4. Create a restricted recovery account with access only to the recovery database.
5. Verify that recovery credentials cannot modify the active clinical database.
6. Prevent unauthorized network or application access to restored clinical information.
7. Confirm that sufficient protected storage is available.

Do not perform recovery testing against the active application database.

### 11.3 Decrypt Backup for Authorized Recovery

Create a protected private recovery directory:

```powershell
New-Item -ItemType Directory -Path "storage/app/private/recovery" -Force
```

Restrict directory access before creating plaintext SQL files.

Generate a unique recovery output path:

```powershell
$output = Join-Path (Get-Location) ("storage/app/private/recovery/recovery_" + [guid]::NewGuid().ToString("N") + ".sql")
```

Decrypt the verified backup:

```powershell
php artisan study:recover "$($backup.FullName)" --key-file="$keyFile" --output="$output"
```

The decrypted SQL file contains confidential data. Store it only on appropriately protected and encrypted storage.

### 11.4 Restore into an Isolated Database

Use the MariaDB client and a dedicated restricted recovery account.

The database administrator must verify the dump contents and confirm that the destination is isolated before execution.

For the current Windows development environment, open the client using the approved recovery account:

```powershell
& "C:\xampp\mysql\bin\mysql.exe" -u recovery_user -p fatty_liver_recovery_test
```

The example username and database name are placeholders and must be provisioned first.

Inside the MariaDB client, verify the selected database:

```sql
SELECT DATABASE();
SHOW GRANTS;
```

Only after confirming the isolated target and restricted permissions, execute the SQL recovery file using the MariaDB client's `SOURCE` command with the actual private recovery file path.

After restoration, verify table counts, record counts, relationships and application compatibility.

Plaintext recovery output must be removed according to organizational data-handling policy. Ordinary file deletion does not guarantee secure erasure.

### 11.5 Recovery Acceptance

Recovery is considered successful only after confirming:

- Database schema restoration.
- Expected patient and visit record counts.
- Foreign key integrity.
- Access to encrypted clinical revision values using the original application key.
- Availability of separately restored consent documents.
- Correct application behavior in an isolated environment.

A checksum or decryption test alone is not a complete restoration test.

## 12. Encryption Key Management

Two separate encryption keys require protection:

1. Laravel application key.
2. External database backup encryption key.

Both keys must have secure, separately protected recovery copies.

Do not regenerate either key without an approved key-management and migration procedure.

Restrict access to authorized personnel and document responsibility for key custody.

Never include key contents in screenshots, support messages, source repositories or technical handover documents.

## 13. Application Optimization

After validating the production configuration:

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Use these commands only after verifying that the target environment configuration is correct.

The application includes database indexes and optimized dashboard aggregation queries.

Performance should be measured with a representative dataset before production acceptance.

## 14. Version Control and Confidentiality

Do not commit or upload:

- `.env` files containing credentials.
- Application encryption keys.
- Backup encryption keys.
- SQL database dumps.
- Patient medical information.
- Uploaded consent documents.
- Private backup files.
- Historical import workbooks containing clinical data.
- Temporary files containing sensitive records.
- Application logs containing confidential information.

Review Git changes before staging or pushing files.

A `.gitignore` rule does not remove files that have already been tracked or committed.

Use only an organization-approved repository with appropriate access controls.

## 15. Final Acceptance Testing

Complete testing in an isolated environment before production approval.

### Authentication and authorization

- Login and logout.
- Invalid login attempts.
- Administrator, Doctor and Assistant permissions.
- Account suspension and activation.
- Password security.
- Thirty-minute inactivity timeout.

### Patient and clinical records

- Patient creation, editing and archiving.
- Visit scheduling and completion.
- All required clinical information sections.
- Clinical calculation validation.
- Completed visit protection.
- Authorized clinical correction requests.
- Approval and rejection workflows.
- Revision history and audit logging.

### Research functionality

- Research dashboard statistics.
- Data completeness monitoring.
- Eligibility and consent handling.
- Historical import validation and rollback.
- PDF, Excel and CSV exports.

### Security and recovery

- Unauthorized access rejection.
- Confidential information handling.
- Backup generation.
- Encryption authentication.
- Corrupted backup rejection.
- Isolated database restoration.
- Consent document recovery.
- Scheduler execution.
- Production configuration review.

### User interface

- English and Bangla language support.
- Responsive layout.
- Navigation.
- Patient report printing.
- Bangla PDF rendering.
- Patient education materials.

## 16. Technical Handover Checklist

- [ ] Authorized source repository transferred.
- [ ] Production hosting approved.
- [ ] Database account configured.
- [ ] HTTPS configured.
- [ ] Private storage permissions verified.
- [ ] Application key secured.
- [ ] Backup encryption key secured.
- [ ] Backup scheduling operational.
- [ ] Off-device backup destination configured.
- [ ] Consent document backup configured.
- [ ] Isolated restoration test completed.
- [ ] Clinical calculations approved.
- [ ] User permissions tested.
- [ ] Remaining localization and printing work completed.
- [ ] Final acceptance testing completed.
- [ ] Clinical supervisor approval obtained.
- [ ] Organizational IT/security approval obtained.
- [ ] Production deployment authorized.

## 17. Current Development Verification

As of 2 December 2026, the local development database contains 37 tables.

The following backup-related checks have been successfully performed:

- Encrypted database backup generation.
- SHA-256 checksum verification.
- Backup schedule registration.
- Authenticated decryption in verification-only mode.
- Final encrypted stream marker verification.
- Confirmation that recovery verification did not modify database records.

Full database restoration, unattended production scheduling, off-device backup configuration and complete clinical acceptance testing remain outstanding.

The system must not be considered production-approved until these requirements have been satisfied.

---

End of technical handover guide.