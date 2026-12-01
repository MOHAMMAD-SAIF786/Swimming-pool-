<?php

namespace App\Database\Connectors;

use Illuminate\Database\Connectors\PostgresConnector;
use InvalidArgumentException;

class NeonPostgresConnector extends PostgresConnector
{
    protected function getDsn(array $config)
    {
        $dsn = parent::getDsn($config);
        $endpoint = $config['endpoint'] ?? null;

        if ($endpoint === null || $endpoint === '') {
            return $dsn;
        }

        if (! is_string($endpoint) || ! preg_match('/\Aep-[a-z0-9-]+\z/', $endpoint)) {
            throw new InvalidArgumentException('DB_ENDPOINT must be a valid Neon endpoint ID.');
        }

        return $dsn.';options=endpoint='.$endpoint;
    }
}
