<?php


namespace Appto\Devotional\Infrastructure\Api\Plan;

use Appto\Common\Infrastructure\Symfony\Messenger\QueryBus;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Annotations as OA;
use Appto\Devotional\Application\Query\Plan\GetYearlyPlanDevotionalsQuery;

/**
 * @Route(
 *     "/yearly-plans", name="yearly-plans_"
 * )
 */
class GetYearlyPlanDailyDevotionalsController extends AbstractController
{
    /**
     * @Route(
     *     "/{id}/devotionals",
     *     methods={"GET"},
     *     name="get_yearly_plan_daily_devotionals"
     * )
     *
     * @OA\Get(
     *     path="/yearly-plans/{id}/devotionals",
     *     tags={"YearlyPlan"},
     *     summary="YearlyPlan Daily Devotionals",
     *     description="Get YearlyPlan Daily Devotionals",
     *     operationId="getYearlyPlanDailyDevotionals",
     *      @OA\Parameter(
     *          name="id",
     *          in="path",
     *          description="ID of yearly plan to return",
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
    public function getDailyDevotionals(Request $request, QueryBus $queryBus, string $id)
    {
        return new JsonResponse($queryBus->query(new GetYearlyPlanDevotionalsQuery($id)), Response::HTTP_OK);
    }
}