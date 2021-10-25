<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Elastic\Plan;

use Appto\Devotional\View\Devotional\DevotionalViewAssembler;
use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Devotional\PassageView;

class ElasticDevotionalViewAssembler implements DevotionalViewAssembler
{
    public function assemble($hit): DevotionalView
    {
        $devotional = $hit['_source'];
        return new DevotionalView(
            $hit['_id'],
            $devotional['title'],
            new PassageView($devotional['passage_text'], $devotional['passage_reference']),
            $devotional['content'],
            $devotional['bible_reading'],
            $devotional['audio_url'] ?? null,
            [],
            100,
            $devotional['author'],
            $devotional['publisher'],
            $devotional['createdAt'] ?? null,
            $devotional['updatedAt'] ?? null
        );
    }
}
