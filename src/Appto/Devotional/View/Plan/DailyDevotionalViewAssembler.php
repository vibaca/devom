<?php

namespace Appto\Devotional\View\Plan;

interface DailyDevotionalViewAssembler
{
    public function assemble($DailyDevotional): DailyDevotionalView;
}
