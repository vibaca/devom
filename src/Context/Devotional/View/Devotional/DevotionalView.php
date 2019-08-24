<?php

namespace Appto\Devotional\View\Devotional;

use Appto\Devotional\View\Publisher\AuthorView;
use Appto\Devotional\View\Publisher\PublisherView;
use Appto\Shared\View\PaginatedView;
use Appto\Shared\View\View;

class DevotionalView implements View
{
    private $id;
    private $title;
    private $passage;
    private $content;
    private $author;
    private $publisher;
    private $topics;
    private $status;

    public function __construct(
        string $id,
        string $title,
        string $passage,
        string $content,
        AuthorView $author,
        PublisherView $publisher,
        PaginatedView $topics,
        DevotionalStatusView $status
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->passage = $passage;
        $this->content = $content;
        $this->author = $author;
        $this->publisher = $publisher;
        $this->topics = $topics;
        $this->status = $status;
    }

}
