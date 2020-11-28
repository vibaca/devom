<?php
declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Api\Plan;

use Appto\Common\Infrastructure\Symfony\Messenger\QueryBus;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Annotations as OA;
use Appto\Devotional\Application\Query\Plan\GetYearlyPlanQuery;

/**
 * @Route(
 *     "/yearly-plans", name="yearly-plans_"
 * )
 */
class GetYearlyPlanController extends AbstractController
{
    /**
     * @Route(
     *     "/{id}",
     *     methods={"GET"},
     *     name="get"
     * )
     *
     * @OA\Get(
     *     path="/yearly-plans/{id}",
     *     tags={"YearlyPlan"},
     *     summary="YearlyPlan",
     *     description="Get YearlyPlan",
     *     operationId="getYearlyPlan",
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
     *             @OA\Items(ref="#/components/schemas/YearlyPlanView")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="NOT FOUND"
     *     )
     * )
     */
    public function getYearlyPlan(string $id, QueryBus $queryBus)
    {
        $yearlyPlan = $queryBus->query(new GetYearlyPlanQuery($id));
        return new JsonResponse($yearlyPlan, Response::HTTP_OK);
    }
}