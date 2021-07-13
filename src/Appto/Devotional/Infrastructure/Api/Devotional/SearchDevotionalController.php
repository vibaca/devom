<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Api\Devotional;

use Appto\Devotional\Application\Query\Devotional\FindDevotionalRequest;
use Appto\Devotional\Application\Query\Devotional\FindDevotional;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Annotations as OA;

/**
 * @Route(
 *     "/search", name="search_"
 * )
 */
class SearchDevotionalController extends AbstractController
{
    /**
     * @Route(
     *     "",
     *     methods={"GET"},
     *     name="search"
     * )
     *
     * @OA\Get(
     *     path="/search",
     *     tags={"Devotional"},
     *     summary="Search Devotional",
     *     description="Search devotional",
     *     operationId="searchDevotional",
     *     @OA\Parameter(
     *          name="q",
     *          in="query",
     *          description="search query",
     *          required=true,
     *              @OA\Schema(
     *                  type="string"
     *              )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/DevotionalView")
     *         )
     *     )
     * )
     */
    public function __invoke(Request $request, FindDevotional $findDevotional)
    {
        $query = $request->query->get('q');
        return new JsonResponse($findDevotional(new FindDevotionalRequest($query)), Response::HTTP_OK);
    }
}
