<?php

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Devotional;

use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Devotional\DevotionalViewAssembler;
use Appto\Devotional\View\Devotional\PassageView;
use Appto\Devotional\View\Devotional\TopicView;
use Appto\Devotional\View\Devotional\TopicViewAssembler;

class DoctrineTopicViewAssembler implements TopicViewAssembler
{

    public function assemble($topic) : TopicView
    {
        return new TopicView($topic->id(), $topic->title());
    }
}
