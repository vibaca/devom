<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Api\Plan;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints as Assert;
use OpenApi\Annotations as OA;
use Appto\Common\Infrastructure\Symfony\UI\Rest\BaseController;
use Appto\Devotional\Application\Query\Plan\ListYearlyPlan;
use Appto\Devotional\Application\Query\Plan\ListYearlyPlanRequest;

/**
 * @Route(
 *     "/yearly-plans", name="yearly-plans_"
 * )
 */
class ListYearlyPlanController extends BaseController
{
    /**
     * @Route(
     *     "",
     *     methods={"GET"},
     *     name="list"
     * )
     *
     * @OA\Get(
     *     path="/yearly-plans",
     *     tags={"YearlyPlan"},
     *     summary="List YearlyPlans",
     *     description="List YearlyPlans",
     *     operationId="listYearlyPlan",
     *     @OA\Parameter(
     *          name="devotionalId",
     *          in="query",
     *          description="Filter by Devotional",
     *          @OA\Schema(
     *              type="string",
     *              format="uuid"
     *          )
     *     ),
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
     *             @OA\Items(ref="#/components/schemas/YearlyPlanView")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bad request"
     *     )
     * )
     */
    public function __invoke(Request $request, ListYearlyPlan $listYearlyPlan)
    {
        $filters = $request->query->all();
        $this->ensureValid(
            $filters,
            $this->constraint()
        );

        return new JsonResponse($listYearlyPlan(new ListYearlyPlanRequest($filters)), Response::HTTP_OK);
    }

    private function constraint(): Assert\Collection
    {
        return new Assert\Collection([
            'status' => new Assert\Optional([new Assert\Positive()]),
            'devotionalId' => new Assert\Optional([new Assert\NotBlank(), new Assert\Uuid()]),
            'authorId' => new Assert\Optional([new Assert\NotBlank(), new Assert\Uuid()]),
            'topicId' => new Assert\Optional([new Assert\NotBlank(), new Assert\Uuid()])
        ]);
    }
}
