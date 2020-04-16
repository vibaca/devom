<?php

namespace Appto\Tests\Unit\Taxonomy\Domain\Category;

use Appto\Shared\Domain\Number\NaturalNumber;
use Appto\Taxonomy\Domain\Category\Category;
use Appto\Taxonomy\Domain\Category\CategoryId;
use Appto\Taxonomy\Domain\Category\Title;
use Appto\Tests\Unit\Mother;

class CategoryMother extends Mother
{
    public static function create(
        string $id,
        string $title,
        ?string $description=null,
        ?int $position=null
    ) : Category {
        return new Category(
            new CategoryId($id),
            new Title($title),
            $description,
            new NaturalNumber((int)$position)
        );
    }

    public static function random() : Category
    {
        return self::create(
            self::faker()->uuid,
            self::faker()->title,
            self::faker()->paragraph,
            self::faker()->unique()->randomNumber()
        );
    }
}
