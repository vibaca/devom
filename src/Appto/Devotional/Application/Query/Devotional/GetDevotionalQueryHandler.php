<?php
declare(strict_types=1);

namespace Appto\Devotional\Application\Query\Devotional;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Devotional\Domain\Devotional\DevotionalNotFoundException;
use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Devotional\DevotionalViewRepository;

class GetDevotionalQueryHandler implements QueryHandler
{
    private $repository;

    public function __construct(DevotionalViewRepository $repository)
    {
        $this->repository = $repository;
    }

    public function __invoke(GetDevotionalQuery $query): DevotionalView
    {
        $devotional = $this->repository->find($query->devotionalId());
        if(!$devotional){
            throw new DevotionalNotFoundException($query->devotionalId());
        }
        return $devotional;
    }
}
