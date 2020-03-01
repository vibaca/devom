<?php

namespace Appto\Devotional\View\Devotional;


interface DevotionalViewAssembler
{
    public function assemble($devotional): DevotionalView;
}
