<?php


namespace Appto\Devotional\View\Plan;

interface Filter
{
    public function name(): string;
    public function value();
}
