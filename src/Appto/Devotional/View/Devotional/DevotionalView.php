<?php

namespace Appto\Devotional\View\Devotional;

use Appto\Devotional\View\Publisher\AuthorView;
use Appto\Devotional\View\Publisher\PublisherView;
use Appto\Shared\View\View;

/**
 * @author  Alfredo Melendres <alfredo.melendres@gmail.com>
 *
 * @OA\Schema(
 *     title="DevotionalView model",
 *     description="Devotional model",
 *     @OA\Xml(
 *         name="devotionalView"
 *     )
 * )
 **/
class DevotionalView implements View
{
    /**
     * @OA\Property(format="uuid")
     * @var string
     */
    public $id;

    /**
     * @OA\Property()
     * @var string
     */
    public $title;

    /**
     * @OA\Property()
     * @var PassageView
     */
    public $passage;

    /**
     * @OA\Property()
     * @var string
     */
    public $content;

    /**
     * @OA\Property()
     * @var null|string
     */
    public $contentReference;

    /**
     * @OA\Property()
     * @var null|string
     */
    public $audioUrl;

    /**
     * @OA\Property()
     * @var null|AuthorView
     */
    public $author;

    /**
     * @OA\Property()
     * @var null|PublisherView
     */
    public $publisher;

    /**
     * @OA\Property()
     * @var TopicView[]
     */
    public $topics;

    /**
     * @OA\Property()
     * @var integer
     */
    public $status;

    /**
     * @params TopicView[] $topics
     */
    public function __construct(
        string         $id,
        string         $title,
        PassageView    $passage,
        string         $content,
        ?string        $contentReference=null,
        ?string        $audioUrl,
        array          $topics,
        int            $status,
        ?AuthorView    $author,
        ?PublisherView $publisher
    ) {
        $this->id               = $id;
        $this->title            = $title;
        $this->passage          = $passage;
        $this->content          = $content;
        $this->contentReference = $contentReference;
        $this->audioUrl         = $audioUrl;
        $this->author           = $author;
        $this->publisher        = $publisher;
        $this->topics           = $topics;
        $this->status           = $status;
    }

}
