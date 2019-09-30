<?php

namespace Appto\Devotional\Application\Command\Topic\Definition;

use OpenApi\Annotations as OA;

/**
 * @OA\Definition()
 */
class TopicDefinition
{
    /**
     * @var string
     */
    public $id;
    /**
     * @var string
     */
    public $title;

    public function __construct(string $id, string $title)
    {
        $this->id    = $id;
        $this->title = $title;
    }
}
