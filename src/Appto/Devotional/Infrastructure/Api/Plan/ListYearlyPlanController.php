<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Api\Plan;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints as Assert;
use Appto\Common\Infrastructure\Symfony\UI\Rest\BaseController;
use OpenApi\Annotations as OA;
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
     *          description="Filter by Devotional ID",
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
     *          name="year",
     *          in="query",
     *          description="Filter by Year",
     *          @OA\Schema(
     *              type="integer",
     *              format="int"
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
    public function list(Request $request, ListYearlyPlan $listYearlyPlan)
    {
        $filters = $request->query->all();
        $this->ensureValid(
            $filters,
            $this->constraint()
        );

        return new JsonResponse($listYearlyPlan(new ListYearlyPlanRequest(
            $request->query->get('status') ? (int)$request->query->get('status') : null,
            $request->query->get('devotionalId'),
            $request->query->get('authorId'),
            $request->query->get('year') ? (int)$request->query->get('year') : null
        )), Response::HTTP_OK);
    }

    private function constraint(): Assert\Collection
    {
        return new Assert\Collection([
            'status' => new Assert\Optional([new Assert\Positive()]),
            'devotionalId' => new Assert\Optional([new Assert\NotBlank(), new Assert\Uuid()]),
            'authorId' => new Assert\Optional([new Assert\NotBlank(), new Assert\Uuid()]),
            'year' => new Assert\Optional([new Assert\Positive()])
        ]);
    }
}
