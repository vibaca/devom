<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Elastic\Plan;

use Appto\Devotional\Domain\Devotional\Devotional;
use Appto\Devotional\Domain\Devotional\DevotionalNotFoundException;
use Appto\Devotional\View\Plan\SearchDevotionalView;
use Appto\Devotional\View\Plan\DevotionalViewFinder;
use Elasticsearch\Client;

class ElasticDevotionalViewFinder implements DevotionalViewFinder
{
    private const ES_DEVOTIONAL_INDEX = 'devotionals';

    private $client;
    private $devotionalViewAssembler;

    public function __construct(
        Client $client,
        ElasticSearchDevotionalViewAssembler $devotionalViewAssembler
    ) {
        $this->client = $client;
        $this->devotionalViewAssembler = $devotionalViewAssembler;
    }

    /**
     * @return SearchDevotionalView[]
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
