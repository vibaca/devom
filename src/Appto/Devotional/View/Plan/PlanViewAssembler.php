<?php

namespace Appto\Devotional\View\Plan;

interface PlanViewAssembler
{
    public function assemble($plan): PlanView;
}
