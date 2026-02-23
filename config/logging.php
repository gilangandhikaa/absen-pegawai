<?php

use Monolog\Handler\NullHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\SyslogUdpHandler;
use Monolog\Handler\RotatingFileHandler;
use Monolog\Formatter\JsonFormatter;
use Monolog\Processor\PsrLogMessageProcessor;
use Monolog\Processor\WebProcessor;
use Monolog\Processor\UidProcessor;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Log Channel
    |--------------------------------------------------------------------------
    |
    | This option defines the default log channel that is utilized to write
    | messages to your logs. The value provided here should match one of
    | the channels present in the list of "channels" configured below.
    |
    */

    'default' => env('LOG_CHANNEL', 'stack'),

    /*
    |--------------------------------------------------------------------------
    | Deprecations Log Channel
    |--------------------------------------------------------------------------
    |
    | This option controls the log channel that should be used to log warnings
    | regarding deprecated PHP and library features. This allows you to get
    | your application ready for upcoming major versions of dependencies.
    |
    */

    'deprecations' => [
        'channel' => env('LOG_DEPRECATIONS_CHANNEL', 'null'),
        'trace' => env('LOG_DEPRECATIONS_TRACE', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Log Channels
    |--------------------------------------------------------------------------
    |
    | Here you may configure the log channels for your application. Laravel
    | utilizes the Monolog PHP logging library, which includes a variety
    | of powerful log handlers and formatters that you're free to use.
    |
    | Available drivers: "single", "daily", "slack", "syslog",
    |                    "errorlog", "monolog", "custom", "stack"
    |
    */

    'channels' => [

        /*
        |--------------------------------------------------------------------------
        | STACK CHANNEL (Default)
        |--------------------------------------------------------------------------
        | Combines multiple channels for comprehensive logging
        */
        'stack' => [
            'driver' => 'stack',
            'channels' => ['daily', 'security', 'audit'],
            'ignore_exceptions' => false,
        ],

        /*
        |--------------------------------------------------------------------------
        | DAILY APPLICATION LOGS
        |--------------------------------------------------------------------------
        | General application logs with 14 days retention
        */
        'daily' => [
            'driver' => 'daily',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'processors' => [
                WebProcessor::class,
                UidProcessor::class,
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | SECURITY LOGS
        |--------------------------------------------------------------------------
        | Dedicated channel for security events (unauthorized access, auth attempts)
        */
        'security' => [
            'driver' => 'daily',
            'path' => storage_path('logs/security.log'),
            'level' => 'warning',
            'days' => 90, // Longer retention for security audit
            'replace_placeholders' => true,
            'formatter' => JsonFormatter::class, // Structured logging for SIEM integration
            'processors' => [
                WebProcessor::class,
                UidProcessor::class,
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | AUDIT TRAIL LOGS
        |--------------------------------------------------------------------------
        | Track user actions and data changes for compliance
        */
        'audit' => [
            'driver' => 'daily',
            'path' => storage_path('logs/audit.log'),
            'level' => 'info',
            'days' => 365, // 1 year retention for compliance
            'replace_placeholders' => true,
            'formatter' => JsonFormatter::class,
            'processors' => [
                WebProcessor::class,
                UidProcessor::class,
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | ATTENDANCE LOGS
        |--------------------------------------------------------------------------
        | Dedicated channel for attendance-related events
        */
        'attendance' => [
            'driver' => 'daily',
            'path' => storage_path('logs/attendance.log'),
            'level' => 'info',
            'days' => 30,
            'replace_placeholders' => true,
            'processors' => [
                WebProcessor::class,
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | SLACK NOTIFICATIONS (Critical Events)
        |--------------------------------------------------------------------------
        | Send critical security events to Slack channel
        */
        'slack' => [
            'driver' => 'slack',
            'url' => env('LOG_SLACK_WEBHOOK_URL'),
            'username' => 'Sistem Absensi - Security Alert',
            'emoji' => ':warning:',
            'level' => 'critical',
            'replace_placeholders' => true,
        ],

        /*
        |--------------------------------------------------------------------------
        | PAPERTRAIL (Cloud Logging)
        |--------------------------------------------------------------------------
        | Remote logging for centralized monitoring
        */
        'papertrail' => [
            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => SyslogUdpHandler::class,
            'handler_with' => [
                'host' => env('PAPERTRAIL_URL'),
                'port' => env('PAPERTRAIL_PORT'),
            ],
            'processors' => [PsrLogMessageProcessor::class],
        ],

        /*
        |--------------------------------------------------------------------------
        | STDERR (Console Output)
        |--------------------------------------------------------------------------
        | For development environments and Docker containers
        */
        'stderr' => [
            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => StreamHandler::class,
            'handler_with' => [
                'stream' => 'php://stderr',
            ],
            'formatter' => env('LOG_STDERR_FORMATTER'),
            'processors' => [PsrLogMessageProcessor::class],
        ],

        /*
        |--------------------------------------------------------------------------
        | SYSLOG
        |--------------------------------------------------------------------------
        | System-level logging for server environments
        */
        'syslog' => [
            'driver' => 'syslog',
            'level' => env('LOG_LEVEL', 'debug'),
            'facility' => LOG_USER,
            'replace_placeholders' => true,
        ],

        /*
        |--------------------------------------------------------------------------
        | ERROR LOG (PHP Native)
        |--------------------------------------------------------------------------
        | Fallback for PHP error logging
        */
        'errorlog' => [
            'driver' => 'errorlog',
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
        ],

        /*
        |--------------------------------------------------------------------------
        | NULL HANDLER (Discard Logs)
        |--------------------------------------------------------------------------
        | For testing environments where logs should be discarded
        */
        'null' => [
            'driver' => 'monolog',
            'handler' => NullHandler::class,
        ],

        /*
        |--------------------------------------------------------------------------
        | EMERGENCY LOG
        |--------------------------------------------------------------------------
        | Fallback path when logging fails
        */
        'emergency' => [
            'path' => storage_path('logs/laravel.log'),
        ],

    ],

];