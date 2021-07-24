<?php

namespace Appto\Devotional\View\Plan;

interface SearchDevotionalViewAssembler
{
    public function assemble($hit): SearchDevotionalView;
}
