<?php

namespace Appto\Taxonomy\Domain\Category;

use Appto\Shared\Domain\Entry\Title;

class Category
{
    private $id;
    private $title;

    public function __construct(CategoryId $id, string $title)
    {
        $this->id = $id;
        $this->title = $title;
    }

    public function id() : CategoryId
    {
        return $this->id;
    }

    public function title() : string
    {
        return $this->title;
    }
}
