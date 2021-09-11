<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Command\Devotional;

use Appto\Common\Application\Command\Command;

/**
 * @OA\Schema(
 *     title="AddTopicRequest model",
 *     description="AddTopicRequest model",
 *     required={"devotionalId", "topicId"},
 *     @OA\Xml(
 *         name="AddTopicRequest"
 *     )
 * )
 **/
class AddTopicRequest implements Command
{
    /**
     * The devotional Id
     * @OA\Property(format="uuid")
     * @var string
     */
    public $devotionalId;

    /**
     * The topic Id
     * @OA\Property(format="uuid")
     * @var string
     */
    public $topicId;

    public function __construct(
        string $devotionalId,
        string $topicId
    ) {
        $this->devotionalId = $devotionalId;
        $this->topicId = $topicId;
    }

    public function devotionalId(): string
    {
        return $this->devotionalId;
    }

    public function topicId(): string
    {
        return $this->topicId;
    }
}
