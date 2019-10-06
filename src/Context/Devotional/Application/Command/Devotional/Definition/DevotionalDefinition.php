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
 *         name="devotional"
 *     )
 * )
 **/
class DevotionalDefinition
{
    /**
     * @OA\Property(
     *     format="uuid",
     * )
     * @var string
     */
    public $devotionalId;

    /**
     * @OA\Property()
     * @var string
     */
    public $title;

    /**
     * @OA\Property()
     * @var PassageDefinition
     */
    public $passage;

    /**
     * @OA\Property()
     * @var string
     */
    public $content;
    /**
     * @OA\Property(
     *     format="uuid",
     * )
     * @var string
     */
    public $authorId;

    /**
     * @OA\Property(
     *     format="uuid",
     * )
     * @var string
     */
    public $publisherId;

    /**
     * @OA\Property(
     *     @OA\Xml(
     *         name="topics",
     *         wrapped=true
     *     ),
     * )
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
