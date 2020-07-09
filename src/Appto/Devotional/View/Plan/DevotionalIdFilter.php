<?php


namespace Appto\Devotional\View\Plan;

class DevotionalIdFilter implements Filter
{
    private $name;
    private $value;

    public function __construct($value)
    {
        $this->name = 'devotionalId';
        $this->value = $value;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function value()
    {
        return $this->value;
    }
}