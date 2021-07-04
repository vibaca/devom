<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\UI\CLI;

use Elasticsearch\Client;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

use Appto\Devotional\Application\Query\Plan\ListYearlyPlan;
use Appto\Devotional\Application\Query\Plan\ListYearlyPlanRequest;


class FeedDevotionalsCommand extends Command
{
    protected static $defaultName = 'app:feed:devotionals';

    private $client;

    private $listYearlyPlan;

    /**
     * @var array
     */
    private $indexDefinition;

    public function __construct(Client $client, ListYearlyPlan $listYearlyPlan, array $indexDefinition=['index'=>'devotionals'])
    {
        $this->client = $client;
        $this->listYearlyPlan = $listYearlyPlan;
        $this->indexDefinition = $indexDefinition;
        parent::__construct(null);
    }

    /**
     * Command configuration setup.
     */
    protected function configure()
    {
        $this
            ->setDescription('Feed devotionals to Elasticsearch');
    }

    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->note('CREATING INDEX....');
        $this->createIndex();

        $io->note('FEEDING INDEX....');
        $this->feedData();

        $io->success('FEEDING DONE');

        return 0;
    }

    /**
     * Parse csv and feed the data to Elasticsearch.
     */
    private function feedData(): void
    {
        $plans = ($this->listYearlyPlan)(new ListYearlyPlanRequest());

        foreach ($plans as $key => $plan) {        
            $doc = array_merge(
                $this->indexDefinition,
                [
                    'id' => $plan->id,
                    'body' => [
                        'title' => $plan->title,
                        'year' => $plan->year,
                        'author' => 'author name',
                        'publisher' => 'publisher name',
                        'content' => 'devotional content'
                    ]
                ]
            );
            $this->client->index($doc);
        }
    }

    /**
     * Creates index with mapping and analyzer.
     */
    private function createIndex(): void
    {
        if ($this->client->indices()->exists($this->indexDefinition)){
            $this->client->indices()->delete($this->indexDefinition);
        }

        $this->client->indices()->create(
            array_merge(
                $this->indexDefinition,
                [
                    'body' => [
                        'settings' => [
                            'number_of_shards' => 1,
                            'number_of_replicas' => 0,
                            "analysis" => [
                                "analyzer" => [
                                    "autocomplete" => [
                                        "tokenizer" => "autocomplete",
                                        "filter" => ["lowercase"]
                                    ]
                                ],
                                "tokenizer" => [
                                    "autocomplete" => [
                                        "type" => "edge_ngram",
                                        "min_gram" => 2,
                                        "max_gram" => 20,
                                        "token_chars" => [
                                            "letter",
                                            "digit"
                                        ]
                                    ]
                                ]
                            ]
                        ],
                        "mappings" => [
                            "properties" => [
                                "title" => [
                                    "type" => "text",
                                    "analyzer" => "autocomplete",
                                    "search_analyzer" => "standard"
                                ]
                            ]
                        ]
                    ]
                ]
            )
        );
    }
}
