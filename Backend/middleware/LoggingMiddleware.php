<?php

class LoggingMiddleware
{
    private float $startTime;

    public function before(): void
    {
        $this->startTime = microtime(true);
    }

    public function after(): void
    {
        $executionTime = microtime(true) - $this->startTime;

        $request = Flight::request();

        Logger::info('HTTP Request', [
            'method' => $request->method,
            'url' => parse_url($request->url, PHP_URL_PATH),
            'status' => http_response_code() ?: 200,
            'execution_time' => round($executionTime, 4)
        ]);
    }
}