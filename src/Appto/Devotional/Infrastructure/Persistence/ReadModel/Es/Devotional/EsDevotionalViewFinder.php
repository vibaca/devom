<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Es\Devotional;

use Appto\Devotional\Domain\Devotional\Devotional;
use Appto\Devotional\Domain\Devotional\DevotionalNotFoundException;
use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Devotional\DevotionalViewFinder;
use Elasticsearch\Client;

class EsDevotionalViewFinder implements DevotionalViewFinder
{
    private const ES_DEVOTIONAL_INDEX = 'devotionals';

    private $client;
    private $devotionalViewAssembler;

    public function __construct(
        Client $client,
        EsDevotionalViewAssembler $devotionalViewAssembler
    ) {
        $this->client = $client;
        $this->devotionalViewAssembler = $devotionalViewAssembler;
    }

    /**
     * @return DevotionalView[]
     */
    public function find(string $query): array
    {
        $params = [
            'index' => self::ES_DEVOTIONAL_INDEX,
            'body'  => [
                'query' => [
                    'query_string' => [
                        "fields" => [
                            "title",
                            "content",
                            "passage_text"
                        ],
                        'query' => $query
                    ]
                ]
            ]
        ];

        $response = $this->client->search($params);

        return array_map(
            fn($hit) => $this->devotionalViewAssembler->assemble($hit),
            $response['hits']['hits']
        );
    }
}
