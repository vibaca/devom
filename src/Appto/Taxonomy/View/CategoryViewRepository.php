<?php


namespace Appto\Taxonomy\View;


interface CategoryViewRepository
{
    public function get(string $categoryId): CategoryView;
}