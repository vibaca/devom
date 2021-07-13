<?php

declare(strict_types=1);

namespace Appto\Common\Infrastructure\Persistence\Elastic;

use Elasticsearch\ClientBuilder;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Ring\Future\CompletedFutureArray;
use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Psr7\Response;
use Psr\Log\LoggerInterface;

class ElasticMockHandler
{
    protected $config;
    protected $logger;

    public function __construct(array $config, LoggerInterface $appLogger)
    {
        $this->config = $config;
        $this->logger = $appLogger;
    }

    /**
     * @param  array  $request
     * @return \GuzzleHttp\Ring\Future\CompletedFutureArray
     */
    public function __invoke(array $request)
    {
        $this->logger->info($this->config['body']);
        return new CompletedFutureArray([
            'status' => $this->config['status'],
            // 'headers' => $response->getHeaders(),
            'body' => \fopen($this->config['body'], 'r'),
            'transfer_stats' => $this->config['transfer_stats'],
            'effective_url' => $this->config['effective_url'],
        ]);
    }
}
