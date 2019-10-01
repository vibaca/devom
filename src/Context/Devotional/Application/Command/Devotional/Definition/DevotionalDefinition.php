<?php

namespace Appto\Devotional\Application\Command\Devotional\Definition;

use Appto\Devotional\Application\Command\Topic\Definition\TopicDefinition;
use OpenApi\Annotations as OA;

/**
 * @author  Alfredo Melendres <alfredo.melendres@gmail.com>
 *
 * @OA\Schema(
 *     title="Devotional model",
 *     description="Devotional model",
 *     required={"devotionalId", "title", "content", "authorId", "publisherId"},
 *     @OA\Xml(
 *         name="Devotional"
 *     )
 * )
 **/
class DevotionalDefinition
{
    /**
     * @OA\Property(
     *     format="uuid",
     *     description="devotionalId",
     *     title="devotionalId",
     * )
     * @var string
     */
    public $devotionalId;

    /**
     * @OA\Property(
     *     title="title",
     *     description="title",
     * )
     * @var string
     */
    public $title;

    /**
     * @OA\Property(
     *     title="Passage",
     *     description="Bible Passage",
     * )
     *
     * @var PassageDefinition
     */
    public $passage;

    /**
     * @OA\Property(
     *     title="content",
     *     description="content",
     * )
     * @var string
     */
    public $content;
    /**
     * @OA\Property(
     *     format="uuid",
     *     title="authorId",
     *     description="authorId",
     * )
     * @var string
     */
    public $authorId;

    /**
     * @OA\Property(
     *     format="uuid",
     *     title="authorId",
     *     description="authorId",
     * )
     * @var string
     */
    public $publisherId;

    /**
     * @OA\Property(
     *     title="Devotional topics",
     *     description="Devotional topics",
     *     @OA\Xml(
     *         name="topics",
     *         wrapped=true
     *     ),
     * )
     *
     * @var TopicDefinition[]
     */
    public $topics;

    public function __construct(
        string $devotionalId,
        string $title,
        PassageDefinition $passage,
        string $content,
        string $authorId,
        string $publisherId,
        array $topics
    ) {
        $this->devotionalId = $devotionalId;
        $this->title        = $title;
        $this->passage      = $passage;
        $this->content      = $content;
        $this->authorId     = $authorId;
        $this->publisherId  = $publisherId;
        $this->topics     = $topics;
    }
}
