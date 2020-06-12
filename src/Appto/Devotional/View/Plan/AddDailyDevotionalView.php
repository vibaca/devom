<?php

namespace Appto\Devotional\View\Plan;

use Appto\Common\View\View;

/**
 * @author  Isaí Baca <isaionline@gmail.com>
 *
 * @OA\Schema(
 *     title="AddDailyDevotional model",
 *     description="AddDailyDevotional model",
 *     required={"devotionalId", "day"},
 *     @OA\Xml(
 *         name="AddDailyDevotionalView"
 *     )
 * )
 **/
class AddDailyDevotionalView implements View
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
