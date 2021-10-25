<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Query\Devotional;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Devotional\View\Plan\DevotionalViewFinder;
use Appto\Devotional\View\Plan\SearchDevotionalView;

class FindDevotional implements QueryHandler
{
    private DevotionalViewFinder $finder;

    public function __construct(DevotionalViewFinder $finder)
    {
        $this->finder = $finder;
    }

    /**
     * @return SearchDevotionalView[]
     */
    public function __invoke(FindDevotionalRequest $request): array
    {
        return $this->finder->find($request->query());
    }
}
