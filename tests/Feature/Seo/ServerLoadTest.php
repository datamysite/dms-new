<?php

namespace Tests\Feature\Seo;

use App\Database\RetryingMySqlConnector;
use Illuminate\Cache\Events\CacheHit;
use Illuminate\Cache\Events\CacheMissed;
use Illuminate\Support\Facades\Event;
use PDO;
use PDOException;
use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** 500 errors when many pages opened together (2026-12-28): few reads per page, and a refused connection is retried. */
class ServerLoadTest extends TestCase
{
    use CrawlsPages;

    public function test_shared_view_data_is_read_once_per_request(): void
    {
        $reads = [];
        Event::listen([CacheHit::class, CacheMissed::class], function ($e) use (&$reads) {
            $reads[] = $e->key;
        });
        $count = function (string $start) use (&$reads) {
            return count(array_filter($reads, fn ($k) => str_starts_with($k, $start)));
        };

        $this->html('/celebrity-marketing');
        $this->assertSame(1, $count('page_data_v2_'), 'meta and snippets');
        $this->assertSame(1, $count('global_view_data_v2'), 'header and blog categories');

        // the next request reads its own page's data again
        $this->html('/');
        $this->assertSame(2, $count('page_data_v2_'));
    }

    private function connector(string $message, int $failures): RetryingMySqlConnector
    {
        return new class($message, $failures) extends RetryingMySqlConnector
        {
            public int $calls = 0;

            protected array $delays = [1, 1, 1];

            public function __construct(private string $message, private int $failures) {}

            protected function createPdoConnection($dsn, $username, #[\SensitiveParameter] $password, $options)
            {
                if (++$this->calls <= $this->failures) {
                    throw new PDOException($this->message);
                }

                return new PDO('sqlite::memory:');
            }
        };
    }

    public function test_only_a_refused_connection_is_retried(): void
    {
        $refused = 'SQLSTATE[HY000] [2002] Operation not permitted';

        $c = $this->connector($refused, 2);
        $this->assertInstanceOf(PDO::class, $c->createConnection('x', [], []));
        $this->assertSame(3, $c->calls);

        foreach ([[$refused, 4], ['SQLSTATE[HY000] [1045] Access denied', 1]] as [$message, $calls]) {
            $c = $this->connector($message, 99);
            try {
                $c->createConnection('x', [], []);
                $this->fail('should throw');
            } catch (PDOException $e) {
                $this->assertSame($calls, $c->calls, $message);
            }
        }

        $this->assertInstanceOf(RetryingMySqlConnector::class, app('db.connector.mysql'));
    }
}
