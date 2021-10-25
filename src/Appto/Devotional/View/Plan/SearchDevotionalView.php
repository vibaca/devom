<?php

declare(strict_types=1);

namespace Appto\Devotional\View\Plan;

use Appto\Common\View\View;
use Appto\Devotional\View\Devotional\DevotionalView;

/**
 * @OA\Schema(
 *     title="SearchDevotional model",
 *     description="SearchDevotional model",
 *     required={"devotional"},
 *     @OA\Xml(
 *         name="SearchDevotionalView"
 *     )
 * )
 **/
class SearchDevotionalView implements View
{
    /**
     * @OA\Property()
     * @var DevotionalView
     */
    public $devotional;

    /**
     * @OA\Property()
     * @var PlanView[]
     */
    public $plans;

    public function __construct(
        DevotionalView $devotional,
        array $plans
    ) {
        $this->devotional = $devotional;
        $this->plans = $plans;
    }

    public function devotional(): DevotionalView
    {
        return $this->devotional;
    }

    /**
     * @return PlanView[]
     */
    public function plans(): array
    {
        return $this->plans;
    }
}
