<?php

namespace Appto\Devotional\View\Plan;

use Appto\Common\View\View;

/**
 * @author  Isaí Baca <isaionline@gmail.com>
 *
 * @OA\Schema(
 *     title="DailyDevotional model",
 *     description="DailyDevotional model",
 *     required={"devotionalId", "day"},
 *     @OA\Xml(
 *         name="DailyDevotionalView"
 *     )
 * )
 **/
class DailyDevotionalView implements View
{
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
        string $devotionalId,
        int $day

    ) {
        $this->devotionalId = $devotionalId;
        $this->day = $day;
    }
}
