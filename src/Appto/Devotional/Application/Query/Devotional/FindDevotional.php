<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Query\Devotional;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Devotional\DevotionalViewFinder;

class FindDevotional implements QueryHandler
{
    private DevotionalViewFinder $finder;

    public function __construct(DevotionalViewFinder $finder)
    {
        $this->finder = $finder;
    }

    public function __invoke(FindDevotionalRequest $request): array
    {
        return $this->finder->find($request->query());
    }
}
