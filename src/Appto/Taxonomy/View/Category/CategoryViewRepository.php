<?php


namespace Appto\Taxonomy\View\Category;


interface CategoryViewRepository
{
    public function get(string $categoryId): CategoryView;
}