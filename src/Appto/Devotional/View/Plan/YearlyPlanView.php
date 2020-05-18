<?php

namespace Appto\Devotional\View\Plan;

use Appto\Shared\View\View;

/**
 * @author  Isaí Baca <isaionline@gmail.com>
 *
 * @OA\Schema(
 *     title="YearlyPlan model",
 *     description="YearlyPlan model",
 *     required={"id", "year"},
 *     @OA\Xml(
 *         name="yearlyPlanView"
 *     )
 * )
 **/
class YearlyPlanView implements View
{
    /**
     * @OA\Property(format="uuid")
     * @var string
     */
    public $id;

    /**
     * @OA\Property()
     * @var integer
     */
    public $year;

    public function __construct(
        string $id,
        int $year
    ) {
        $this->id = $id;
        $this->year = $year;
    }

}
