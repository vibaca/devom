<?php

namespace Appto\Tests\Unit\Devotional\Application\Command\Topic\Definition;

use Appto\Devotional\Application\Command\Topic\Definition\TopicDefinition;
use Appto\Tests\Unit\Mother;

class TopicDefinitionMother extends Mother
{
    public static function create(
        string $id,
        string $title
    ) : TopicDefinition {
        return new TopicDefinition($id, $title);
    }

    public static function random() : TopicDefinition
    {
        return self::create(
                self::faker()->unique()->uuid,
                self::faker()->title
        );
    }
}
