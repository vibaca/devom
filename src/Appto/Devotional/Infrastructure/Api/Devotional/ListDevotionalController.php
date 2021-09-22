<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Api\Devotional;

use Appto\Devotional\Application\Query\Devotional\ListDevotional;
use Appto\Devotional\Application\Query\Devotional\ListDevotionalRequest;
use OpenApi\Annotations as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints as Assert;
use Appto\Common\Infrastructure\Symfony\UI\Rest\BaseController;

/**
 * @Route(
 *     "/devotionals", name="devotional_"
 * )
 */
class ListDevotionalController extends BaseController
{
    /**
     * @Route(
     *     "",
     *     methods={"GET"},
     *     name="list"
     * )
     *
     * @OA\Get(
     *     path="/devotionals",
     *     tags={"Devotional"},
     *     summary="List Devotional",
     *     description="List devotional",
     *     operationId="listDevotional",
     *     @OA\Parameter(
     *          name="authorId",
     *          in="query",
     *          description="Filter by Author",
     *          @OA\Schema(
     *              type="string",
     *              format="uuid"
     *          )
     *     ),
     *     @OA\Parameter(
     *          name="topicId",
     *          in="query",
     *          description="Filter by Topic",
     *          @OA\Schema(
     *              type="string",
     *              format="uuid"
     *          )
     *     ),
     *     @OA\Parameter(
     *          name="status",
     *          in="query",
     *          description="Filter by Status",
     *          @OA\Schema(
     *              type="integer",
     *              format="int"
     *          )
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
    public function __invoke(Request $request, ListDevotional $listDevotional)
    {
        $filters = $request->query->all();
        $this->ensureValid(
            $filters,
            $this->constraint()
        );

        return new JsonResponse($listDevotional(new ListDevotionalRequest($filters)), Response::HTTP_OK);
    }

    private function constraint(): Assert\Collection
    {
        return new Assert\Collection([
                                         'status' => new Assert\Optional([new Assert\Positive()]),
                                         'authorId' => new Assert\Optional([new Assert\NotBlank(), new Assert\Uuid()]),
                                         'topicId' => new Assert\Optional([new Assert\NotBlank(), new Assert\Uuid()])
                                     ]);
    }
}
