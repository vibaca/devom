<?php

declare(strict_types=1);

namespace Appto\Devotional\View\Devotional;

use Appto\Common\View\View;

/**
 * @author  Alfredo Melendres <alfredo.melendres@gmail.com>
 *
 * @OA\Schema(
 *     title="Paginated view model",
 *     description="Paginated view model",
 *     required={"meta", "items"},
 *     @OA\Xml(
 *         name="PaginatedItemsView"
 *     )
 * )
 **/
class PaginatedItemsView implements View
{
    /**
     * @OA\Property()
     * @var PaginatedMetaView
     */
    public $meta;

    /**
     * @OA\Property(
     *     type="array",
     *      @OA\Items(),
     *      description="items"
     * )
     * @var View[]
     */
    public $items;

    public function __construct(
        PaginatedMetaView $meta,
        array $items
    ) {
        $this->meta = $meta;
        $this->items = $items;
    }

    public function meta(): PaginatedMetaView
    {
        return $this->meta;
    }

    public function items(): array
    {
        return $this->items;
    }
}
