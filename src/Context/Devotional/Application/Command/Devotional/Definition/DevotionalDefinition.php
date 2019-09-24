<?php

namespace Appto\Devotional\Application\Command\Devotional\Definition;

use OpenApi\Annotations as OA;

/**
 * @OA\Definition()
 */
class DevotionalDefinition
{
    /**
     * @var string
     */
    public $devotionalId;
    /**
     * @var string
     */
    public $title;
    /**
     * @var PassageDefinition
     */
    public $passage;
    /**
     * @var string
     */
    public $content;
    /**
     * @var string
     */
    public $authorId;
    /**
     * @var string
     */
    public $publisherId;
    /**
     * @var array
     */
    public $topicIds;

    public function __construct(
        string $devotionalId,
        string $title,
        PassageDefinition $passage,
        string $content,
        string $authorId,
        string $publisherId,
        array $topicIds
    ) {
        $this->devotionalId = $devotionalId;
        $this->title        = $title;
        $this->passage      = $passage;
        $this->content      = $content;
        $this->authorId     = $authorId;
        $this->publisherId  = $publisherId;
        $this->topicIds     = $topicIds;
    }
}
