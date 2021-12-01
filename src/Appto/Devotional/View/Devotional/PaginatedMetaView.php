<?php

declare(strict_types=1);

namespace Appto\Devotional\View\Devotional;

use Appto\Common\View\View;

/**
 * @author  Alfredo Melendres <alfredo.melendres@gmail.com>
 *
 * @OA\Schema(
 *     title="Paginated Meta Model",
 *     description="Paginated Meta model",
 *     required={"total", "offset", "limit"},
 *     @OA\Xml(
 *         name="PaginatedMetaView"
 *     )
 * )
 **/
class PaginatedMetaView implements View
{
    /**
     * @OA\Property()
     * @var int
     */
    public $total;

    /**
     * @OA\Property()
     * @var int
     */
    public $limit;

    /**
     * @OA\Property()
     * @var int
     */
    public $offset;

    public function __construct(int $total, int $limit, int $offset) {
        $this->total = $total;
        $this->limit = $limit;
        $this->offset = $offset;
    }

    public function total(): int
    {
        return $this->total;
    }

    public function limit(): int
    {
        return $this->limit;
    }

    public function offset(): int
    {
        return $this->offset;
    }
}
