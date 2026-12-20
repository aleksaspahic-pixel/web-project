<?php

use Monolog\Logger as MonologLogger;
use Monolog\Handler\StreamHandler;
use Monolog\Level;

class Logger
{
    private static ?MonologLogger $infoLogger = null;
    private static ?MonologLogger $errorLogger = null;

    public static function info(string $message, array $context = []): void
    {
        if (self::$infoLogger === null) {
            self::$infoLogger = new MonologLogger('info');
            self::$infoLogger->pushHandler(
                new StreamHandler(__DIR__ . '/../logs/info.log', Level::Info)
            );
        }

        self::$infoLogger->info($message, $context);
    }

    public static function error(string $message, array $context = []): void
    {
        if (self::$errorLogger === null) {
            self::$errorLogger = new MonologLogger('error');
            self::$errorLogger->pushHandler(
                new StreamHandler(__DIR__ . '/../logs/error.log', Level::Error)
            );
        }

        self::$errorLogger->error($message, $context);
    }
}