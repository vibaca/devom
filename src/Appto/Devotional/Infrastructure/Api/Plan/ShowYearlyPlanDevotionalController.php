<?php


namespace Appto\Devotional\Infrastructure\Api\Plan;

use Appto\Common\Infrastructure\Symfony\Messenger\QueryBus;
use Appto\Devotional\Application\Query\Plan\ShowYearlyPlanDevotionalQuery;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Annotations as OA;

/**
 * @Route(
 *     "/yearly-plans", name="yearly-plans_"
 * )
 */
class ShowYearlyPlanDevotionalController extends AbstractController
{
    /**
     * @Route(
     *     "/{id}/devotionals/{devotionalId}",
     *     methods={"GET"},
     *     name="show_devotional"
     * )
     *
     * @OA\Get(
     *     path="/yearly-plans/{id}/devotionals/{devotionalId}",
     *     tags={"YearlyPlan"},
     *     summary="Show YearlyPlan Devotional by url",
     *     description="Show YearlyPlan Devotional by url",
     *     operationId="ShowYearlyPlanDevotional",
     *      @OA\Parameter(
     *          name="id",
     *          in="path",
     *          description="ID of yearly plan",
     *          required=true,
     *              @OA\Schema(
     *                  type="string",
     *                  format="uuid"
     *              )
     *      ),
     *      @OA\Parameter(
     *          name="devotionalId",
     *          in="path",
     *          description="ID of devotional to return",
     *          required=true,
     *              @OA\Schema(
     *                  type="string",
     *                  format="uuid"
     *              )
     *      ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/DailyDevotionalView")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="bad request"
     *     )
     * )
     */
    public function showDevotional(Request $request, QueryBus $queryBus, string $id, string $devotionalId)
    {
        return new JsonResponse($queryBus->query(new ShowYearlyPlanDevotionalQuery($id, $devotionalId)), Response::HTTP_OK);
    }
}