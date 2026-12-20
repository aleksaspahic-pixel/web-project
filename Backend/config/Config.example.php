<?php

class Config
{
    public const DB_HOST = 'localhost';
    public const DB_NAME = 'MULTIPLEX';
    public const DB_USER = 'root';
    public const DB_PASS = '';

    public const JWT_SECRET = 'REPLACE_WITH_GENERATED_SECRET';
    public const JWT_ALGORITHM = 'HS256';
    public const JWT_EXPIRATION = 3600;

    public const LOG_INFO = __DIR__ . '/../logs/info.log';
    public const LOG_ERROR = __DIR__ . '/../logs/error.log';

    public const OMDB_API_KEY = 'YOUR_OMDB_API_KEY';
}