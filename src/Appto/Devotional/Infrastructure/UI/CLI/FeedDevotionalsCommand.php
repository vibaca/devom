<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\UI\CLI;

use Appto\Devotional\Application\Query\Devotional\ListDevotional;
use Appto\Devotional\Application\Query\Devotional\ListDevotionalRequest;
use Appto\Devotional\Application\Query\Plan\FindPlan;
use Appto\Devotional\Application\Query\Plan\FindPlanRequest;
use Appto\Devotional\Domain\Plan\DevotionalId;
use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Plan\YearlyPlanViewAssembler;
use Elasticsearch\Client;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

class FeedDevotionalsCommand extends Command
{
    protected static $defaultName = 'app:feed:devotionals';

    private $client;
    private $findPlan;
    private $listDevotionals;
    private $planViewAssembler;
    private $plans;

    /**
     * @var array
     */
    private $indexDefinition;

    public function __construct(
        Client $client,
        FindPlan $findPlan,
        ListDevotional $listDevotionals,
        YearlyPlanViewAssembler $planViewAssembler,
        array $indexDefinition = ['index' => 'devotionals']
    ) {
        $this->client = $client;
        $this->findPlan = $findPlan;
        $this->listDevotionals = $listDevotionals;
        $this->planViewAssembler = $planViewAssembler;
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
        $this->feed();

        $io->success('FEEDING DONE');

        return 0;
    }

    /**
     * Parse csv and feed the data to Elasticsearch.
     */
    private function feed(): void
    {
        $limit = 100;
        $resp = ($this->listDevotionals)(new ListDevotionalRequest($limit, 0));
        $this->plans = ($this->findPlan)(new FindPlanRequest());
        $pages = ceil($resp->meta()->total() / $resp->meta()->limit());
        for ($i = 0; $i < $pages; $i++) {
            $resp = ($this->listDevotionals)(new ListDevotionalRequest($limit, $limit * $i));
            foreach ($resp->items() as $devotional) {
                $this->indexDevotional($devotional);
            }
        }
    }

    private function indexDevotional(DevotionalView $devotional): void
    {

        $data = [
            'title' => $devotional->title,
            'plan' => [],
            'plans' => [],
            'content' => $devotional->content,
            'passage_text' => $devotional->passage->text,
            'passage_reference' => $devotional->passage->reference,
            'bible_reading' => $devotional->bibleReading,
            'author' => 'Margarita Burt',
            'publisher' => 'David y Margarita Burt',
        ];

        /** @var YearlyPlan $plan */
        foreach ($this->plans as $plan) {
            if ($plan->dailyDevotional(new DevotionalId($devotional->id()))) {
                $data['plan'][] = $plan->title()->toString();
                $data['plans'][] = $this->planViewAssembler->assemble($plan);
            }
        }

        $doc = array_merge(
            $this->indexDefinition,
            [
                'id' => $devotional->id,
                'body' => $data,
            ]
        );
        $this->client->index($doc);
    }

    /**
     * Creates index with mapping and analyzer.
     */
    private function createIndex(): void
    {
        if ($this->client->indices()->exists($this->indexDefinition)) {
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
                                        "filter" => ["lowercase"],
                                    ],
                                ],
                                "tokenizer" => [
                                    "autocomplete" => [
                                        "type" => "edge_ngram",
                                        "min_gram" => 2,
                                        "max_gram" => 20,
                                        "token_chars" => [
                                            "letter",
                                            "digit",
                                        ],
                                    ],
                                ],
                            ],
                        ],
                        "mappings" => [
                            "properties" => [
                                "title" => [
                                    "type" => "text",
                                    "analyzer" => "autocomplete",
                                    "search_analyzer" => "standard",
                                ],
                                "content" => [
                                    "type" => "text",
                                    "analyzer" => "autocomplete",
                                    "search_analyzer" => "standard",
                                ],
                                "passage_text" => [
                                    "type" => "text",
                                    "analyzer" => "autocomplete",
                                    "search_analyzer" => "standard",
                                ],
                                "passage_reference" => [
                                    "type" => "keyword",
                                    // "analyzer" => "autocomplete",
                                    // "search_analyzer" => "standard"
                                ],
                                "bible_reading" => [
                                    "type" => "keyword",
                                    // "analyzer" => "autocomplete",
                                    // "search_analyzer" => "standard"
                                ],
                                "plan" => [
                                    "type" => "text",
                                    "analyzer" => "autocomplete",
                                    "search_analyzer" => "standard",
                                ],
                                "author" => [
                                    "type" => "text",
                                    "analyzer" => "autocomplete",
                                    "search_analyzer" => "standard",
                                ],
                                "publisher" => [
                                    "type" => "text",
                                    "analyzer" => "autocomplete",
                                    "search_analyzer" => "standard",
                                ],
                            ],
                        ],
                    ],
                ]
            )
        );
    }
}
