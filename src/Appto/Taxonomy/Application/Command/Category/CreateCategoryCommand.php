<?php

namespace Appto\Taxonomy\Application\Command\Category;

use Appto\Common\Application\Command\Command;
use Appto\Taxonomy\Domain\Category\Title;

class CreateCategoryCommand implements Command
{
    private $categoryId;
    private $title;
    private $description;
    private $position;

    public function __construct(string $categoryId, string $title, ?string $description=null, int $position=0)
    {
        $this->categoryId  = $categoryId;
        $this->title       = $title;
        $this->description = $description;
        $this->position    = $position;
    }

    public function categoryId() : string
    {
        return $this->categoryId;
    }

    public function title() : string
    {
        return $this->title;
    }

    public function description() : ?string
    {
        return $this->description;
    }

    public function position() : int
    {
        return $this->position;
    }
}
