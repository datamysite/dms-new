<?php

namespace App\Database;

use Illuminate\Database\Connectors\MySqlConnector;
use Throwable;

/**
 * Shared hosting refuses new MySQL connections for a moment when many pages are opened together
 * ("SQLSTATE[HY000] [2002] Operation not permitted"), which showed visitors a 500 error.
 * Only that error is retried; everything else fails as before.
 */
class RetryingMySqlConnector extends MySqlConnector
{
    /** pause before each retry, in milliseconds */
    protected array $delays = [100, 300, 700];

    public function createConnection($dsn, array $config, array $options)
    {
        foreach ($this->delays as $delay) {
            try {
                return parent::createConnection($dsn, $config, $options);
            } catch (Throwable $e) {
                if (! str_contains($e->getMessage(), '[2002] Operation not permitted')) {
                    throw $e;
                }
                usleep($delay * 1000);
            }
        }

        return parent::createConnection($dsn, $config, $options);
    }
}
