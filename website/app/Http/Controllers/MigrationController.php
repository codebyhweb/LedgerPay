<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use PDO;
use PDOException;
use Throwable;

class MigrationController extends Controller
{
    /**
     * Run or inspect migrations via HTTP URL.
     */
    public function run(Request $request): Response|JsonResponse
    {
        // Optional security key check if MIGRATION_SECRET is configured in .env
        $secretKey = env('MIGRATION_SECRET');
        if (!empty($secretKey) && $request->input('key') !== $secretKey && $request->header('X-Migration-Key') !== $secretKey) {
            if ($request->expectsJson() || $request->filled('json')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Invalid or missing migration secret key.',
                ], 403);
            }

            return response(
                $this->renderHtml(
                    success: false,
                    action: 'unauthorized',
                    output: "Unauthorized access: Please provide the ?key=... parameter matching MIGRATION_SECRET.",
                    connectionStatus: 'Unauthorized',
                    connectionError: 'A migration secret key is required on this server.',
                ),
                403
            );
        }

        $action = $request->input('action', 'migrate');
        $dbConnection = Config::get('database.default', 'mysql');
        $dbConfig = Config::get("database.connections.{$dbConnection}", []);

        $connectionStatus = 'Unknown';
        $connectionError = null;

        // 1. Attempt connection and auto-create database if MySQL database doesn't exist yet
        try {
            DB::connection()->getPdo();
            $connectionStatus = 'Connected';
        } catch (PDOException $e) {
            $connectionError = $e->getMessage();

            // Error 1049: Unknown database. Attempt to auto-create it!
            if (($e->getCode() == 1049 || str_contains($e->getMessage(), 'Unknown database')) && $dbConnection === 'mysql') {
                try {
                    $host = $dbConfig['host'] ?? '127.0.0.1';
                    $port = $dbConfig['port'] ?? 3306;
                    $user = $dbConfig['username'] ?? 'root';
                    $pass = $dbConfig['password'] ?? '';
                    $dbname = $dbConfig['database'] ?? 'ledgerpay';
                    $charset = $dbConfig['charset'] ?? 'utf8mb4';
                    $collation = $dbConfig['collation'] ?? 'utf8mb4_unicode_ci';

                    $tempPdo = new PDO("mysql:host={$host};port={$port}", $user, $pass, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    ]);
                    $tempPdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET {$charset} COLLATE {$collation};");
                    DB::purge($dbConnection);
                    DB::connection()->getPdo();
                    $connectionStatus = 'Connected (Database created)';
                    $connectionError = null;
                } catch (Throwable $createErr) {
                    $connectionStatus = 'Database creation failed';
                    $connectionError = $createErr->getMessage();
                }
            } else {
                $connectionStatus = 'Connection Failed';
            }
        } catch (Throwable $e) {
            $connectionStatus = 'Connection Failed';
            $connectionError = $e->getMessage();
        }

        // If connection failed, return error response early
        if ($connectionError !== null) {
            $helpMsg = "DATABASE CONNECTION ERROR:\n\n" .
                "Could not connect to [{$dbConnection}].\n" .
                "Host: " . ($dbConfig['host'] ?? 'N/A') . ":" . ($dbConfig['port'] ?? '3306') . "\n" .
                "Database: " . ($dbConfig['database'] ?? 'N/A') . "\n" .
                "User: " . ($dbConfig['username'] ?? 'N/A') . "\n\n" .
                "Error details: {$connectionError}\n\n" .
                "TROUBLESHOOTING:\n" .
                "1. Check your .env file credentials (DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD).\n" .
                "2. Ensure MySQL service is running.\n" .
                "3. Ensure the database user has permissions to connect.";

            if ($request->expectsJson() || $request->filled('json')) {
                return response()->json([
                    'success' => false,
                    'connection' => $dbConnection,
                    'error' => $connectionError,
                    'output' => $helpMsg,
                ], 500);
            }

            return response(
                $this->renderHtml(
                    success: false,
                    action: $action,
                    output: $helpMsg,
                    connectionStatus: $connectionStatus,
                    connectionError: $connectionError,
                ),
                500
            );
        }

        // 2. Execute requested artisan command
        $output = '';
        $exitCode = 0;
        $success = true;

        try {
            switch ($action) {
                case 'status':
                    $exitCode = Artisan::call('migrate:status');
                    // In Laravel, migrate:status returns 1 if pending migrations exist; this is expected info.
                    $success = true;
                    break;
                case 'fresh':
                    $exitCode = Artisan::call('migrate:fresh', ['--force' => true]);
                    if ($request->has('seed')) {
                        Artisan::call('db:seed', ['--force' => true]);
                    }
                    $success = ($exitCode === 0);
                    break;
                case 'seed':
                    $exitCode = Artisan::call('db:seed', ['--force' => true]);
                    $success = ($exitCode === 0);
                    break;
                case 'rollback':
                    $exitCode = Artisan::call('migrate:rollback', ['--force' => true]);
                    $success = ($exitCode === 0);
                    break;
                case 'migrate':
                default:
                    $action = 'migrate';
                    $exitCode = Artisan::call('migrate', ['--force' => true]);
                    if ($request->has('seed')) {
                        Artisan::call('db:seed', ['--force' => true]);
                    }
                    $success = ($exitCode === 0);
                    break;
            }
        } catch (Throwable $ex) {
            $success = false;
            $exitCode = 1;
            $output = "ERROR EXECUTING MIGRATION ACTION [{$action}]:\n\n" . $ex->getMessage() . "\n\n" . $ex->getTraceAsString();
        }

        if ($request->expectsJson() || $request->filled('json')) {
            return response()->json([
                'success' => $success,
                'connection' => $dbConnection,
                'database' => $dbConfig['database'] ?? null,
                'action' => $action,
                'exit_code' => $exitCode,
                'output' => $output,
            ], $success ? 200 : 500);
        }

        return response(
            $this->renderHtml(
                success: $success,
                action: $action,
                output: $output ?: 'No migrations needed (database is up to date).',
                connectionStatus: $connectionStatus,
                connectionError: null,
            )
        );
    }

    /**
     * Render a clean developer UI for migration execution and monitoring.
     */
    protected function renderHtml(
        bool $success,
        string $action,
        string $output,
        string $connectionStatus,
        ?string $connectionError = null
    ): string {
        $dbConnection = Config::get('database.default', 'mysql');
        $dbConfig = Config::get("database.connections.{$dbConnection}", []);
        $host = ($dbConfig['host'] ?? '127.0.0.1') . ':' . ($dbConfig['port'] ?? '3306');
        $database = $dbConfig['database'] ?? 'ledgerpay';
        $user = $dbConfig['username'] ?? 'root';
        $statusBadgeBg = $success ? '#00A86B' : '#E53E3E';
        $statusText = $success ? 'SUCCESS' : 'FAILED / ERROR';

        $outputEscaped = htmlspecialchars($output, ENT_QUOTES, 'UTF-8');
        $currentQuery = request()->getQueryString() ? '?' . request()->getQueryString() : '';

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LedgerPay Database Migration Center</title>
    <link rel="icon" href="/favicon.ico">
    <style>
        :root {
            --navy: #0F172A;
            --mint: #00A86B;
            --light-mint: #E6F7F0;
            --slate: #64748B;
            --cloud: #F8FAFC;
            --border: #E2E8F0;
            --dark: #090D16;
            --card-bg: #FFFFFF;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--cloud);
            color: var(--navy);
            min-height: 100vh;
            padding: 32px 16px;
        }
        .container {
            max-width: 920px;
            margin: 0 auto;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }
        .logo-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .logo-badge {
            background-color: var(--navy);
            color: #FFFFFF;
            font-weight: 800;
            font-size: 14px;
            padding: 6px 12px;
            border-radius: 8px;
            letter-spacing: 0.5px;
        }
        h1 {
            font-size: 22px;
            font-weight: 700;
            color: var(--navy);
        }
        .status-pill {
            background-color: {$statusBadgeBg};
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        }
        .card h2 {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--slate);
            margin-bottom: 12px;
            font-weight: 600;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px solid #F1F5F9;
            font-size: 14px;
        }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: var(--slate); }
        .info-value { font-weight: 600; color: var(--navy); }
        .actions-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
        }
        .actions-card h2 {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--slate);
            margin-bottom: 14px;
            font-weight: 600;
        }
        .btn-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
        }
        .btn-primary {
            background-color: var(--navy);
            color: #FFFFFF;
        }
        .btn-primary:hover {
            background-color: #1E293B;
        }
        .btn-mint {
            background-color: var(--mint);
            color: #FFFFFF;
        }
        .btn-mint:hover {
            background-color: #008f5a;
        }
        .btn-secondary {
            background-color: #F1F5F9;
            color: var(--navy);
            border-color: var(--border);
        }
        .btn-secondary:hover {
            background-color: #E2E8F0;
        }
        .btn-danger {
            background-color: #FFF1F2;
            color: #E11D48;
            border-color: #FECDD3;
        }
        .btn-danger:hover {
            background-color: #FFE4E6;
        }
        .terminal-wrap {
            background: #0B101B;
            border-radius: 12px;
            border: 1px solid #1E293B;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .terminal-bar {
            background: #151D2C;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            border-bottom: 1px solid #1E293B;
        }
        .dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
        .dot-red { background: #FF5F56; }
        .dot-yellow { background: #FFBD2E; }
        .dot-green { background: #27C93F; }
        .terminal-title {
            color: #94A3B8;
            font-size: 12px;
            font-family: monospace;
            margin-left: 8px;
        }
        pre {
            padding: 20px;
            color: #E2E8F0;
            font-family: "SFMono-Regular", Consolas, "Liberation Mono", Menlo, Courier, monospace;
            font-size: 13px;
            line-height: 1.6;
            white-space: pre-wrap;
            word-break: break-all;
            max-height: 480px;
            overflow-y: auto;
        }
        .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 12px;
            color: var(--slate);
        }
        .footer a {
            color: var(--navy);
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo-title">
                <div class="logo-badge">PAYTREL</div>
                <h1>Migration Center</h1>
            </div>
            <div class="status-pill">{$statusText}</div>
        </div>

        <div class="grid">
            <div class="card">
                <h2>Database Configuration</h2>
                <div class="info-row">
                    <span class="info-label">Driver</span>
                    <span class="info-value">{$dbConnection}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Host</span>
                    <span class="info-value">{$host}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Database</span>
                    <span class="info-value">{$database}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">User</span>
                    <span class="info-value">{$user}</span>
                </div>
            </div>

            <div class="card">
                <h2>Execution Overview</h2>
                <div class="info-row">
                    <span class="info-label">Action</span>
                    <span class="info-value">{$action}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Connection</span>
                    <span class="info-value">{$connectionStatus}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Format</span>
                    <span class="info-value">HTML (<a href="?action={$action}&json=1" style="color:var(--mint); text-decoration:none;">View JSON</a>)</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Environment</span>
                    <span class="info-value">App Root (/index.php)</span>
                </div>
            </div>
        </div>

        <div class="actions-card">
            <h2>Available Migration Actions</h2>
            <div class="btn-group">
                <a href="?action=migrate" class="btn btn-mint">🚀 Run Migrations</a>
                <a href="?action=status" class="btn btn-secondary">📋 Check Migration Status</a>
                <a href="?action=seed" class="btn btn-primary">🌱 Seed Database</a>
                <a href="?action=fresh" class="btn btn-danger" onclick="return confirm('WARNING: migrate:fresh will drop all tables and recreate them. Are you sure?');">🔄 Fresh Migration (Drop & Recreate)</a>
                <a href="?action=rollback" class="btn btn-secondary" onclick="return confirm('Rollback last migration batch?');">↩️ Rollback</a>
            </div>
        </div>

        <div class="terminal-wrap">
            <div class="terminal-bar">
                <span class="dot dot-red"></span>
                <span class="dot dot-yellow"></span>
                <span class="dot dot-green"></span>
                <span class="terminal-title">php artisan {$action}</span>
            </div>
            <pre>{$outputEscaped}</pre>
        </div>

        <div class="footer">
            LedgerPay Nigeria Technologies Ltd · Web migration endpoint is live at <code>/migrate</code>.
        </div>
    </div>
</body>
</html>
HTML;
    }
}
