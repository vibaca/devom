<?php

namespace Appto\Devotional\Application\Command\Topic\Definition;

use OpenApi\Annotations as OA;

/**
 * @author  Alfredo Melendres <alfredo.melendres@gmail.com>
 *
 * @OA\Schema(
 *     title="Devotional Topic",
 *     description="Devotional Topic Model",
 *     required={"id", "title"},
 *     @OA\Xml(
 *         name="Topic"
 *     )
 * )
 **/
class TopicDefinition
{
    /**
     * @OA\Property(
     *     format="uuid",
     *     description="topicId",
     *     title="topicId",
     * )
     * @var string
     */
    public $id;

    /**
     * @OA\Property(
     *     title="title",
     *     description="title",
     * )
     * @var string
     */
    public $title;

    public function __construct(string $id, string $title)
    {
        $this->id    = $id;
        $this->title = $title;
    }
}
