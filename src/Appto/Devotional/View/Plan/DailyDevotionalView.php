<?php

namespace Appto\Devotional\View\Plan;

use Appto\Common\View\View;

/**
 * @author  Isaí Baca <isaionline@gmail.com>
 *
 * @OA\Schema(
 *     title="DailyDevotional model",
 *     description="DailyDevotional model",
 *     required={"planId", "devotionalId", "day"},
 *     @OA\Xml(
 *         name="dailyDevotionalView"
 *     )
 * )
 **/
class DailyDevotionalView implements View
{
    /**
     * @OA\Property(format="uuid")
     * @var string
     */
    public $planId;

    /**
     * @OA\Property(format="uuid")
     * @var string
     */
    public $devotionalId;

    /**
     * @OA\Property()
     * @var integer
     */
    public $day;

    public function __construct(
        string $planId,
        string $devotionalId,
        int $day
    ) {
        $this->planId = $planId;
        $this->devotionalId = $devotionalId;
        $this->day = $day;
    }

}
