<?php


namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan;

use Appto\Devotional\Domain\Devotional\TopicId;
use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Plan\DailyDevotionalView;
use Appto\Devotional\View\Plan\DailyDevotionalViewAssembler;
use Appto\Devotional\View\Devotional\PassageView;

class DoctrineDailyDevotionalViewAssembler implements DailyDevotionalViewAssembler
{
    public function assemble($dailyDevotional): DailyDevotionalView
    {

        return new DailyDevotionalView(
            new DevotionalView(
                $dailyDevotional->id,
                $dailyDevotional->title,
                new PassageView($dailyDevotional->passagetext, $dailyDevotional->passagereference),
                $dailyDevotional->content,
                $dailyDevotional->biblereading,
                $dailyDevotional->audiourl ? $dailyDevotional->audiourl: null,
                $this->assembleTopicIds(json_decode($dailyDevotional->topics)),
                $dailyDevotional->status,
                $dailyDevotional->authorid,
                $dailyDevotional->publisherid
            ),
            $dailyDevotional->day
        );
    }

    /**
     * @param TopicId[] $topics
     * @return string[]
     */
    private function assembleTopicIds(array $topics): array
    {
        return array_map(
            function (string $topicId) {
                return $topicId;
            },
            $topics
        );
    }
}