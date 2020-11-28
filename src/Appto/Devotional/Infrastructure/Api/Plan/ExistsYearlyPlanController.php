<?php
declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Api\Plan;

use Appto\Common\Infrastructure\Symfony\Messenger\QueryBus;
use Appto\Devotional\Application\Query\Plan\ListYearlyPlanQuery;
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
class ExistsYearlyPlanController extends AbstractController
{
    /**
     * @Route(
     *     "",
     *     methods={"HEAD"},
     *     name="exists"
     * )
     *
     * @OA\Head(
     *     path="/yearly-plans",
     *     tags={"YearlyPlan"},
     *     summary="YearlyPlan Devotionals",
     *     description="Check if Exists YearlyPlan Devotionals",
     *     operationId="existsYearlyPlan",
     *      @OA\Parameter(
     *          name="devotionalId",
     *          in="query",
     *          description="Devotional ID to Find",
     *          required=true,
     *              @OA\Schema(
     *                  type="string",
     *                  format="uuid"
     *              )
     *      ),
     *     @OA\Response(
     *         response=200,
     *         description="Exists"
     *     ),
     *     @OA\Response(
     *         response=204,
     *         description="Not Exists"
     *     )
     * )
     */
    public function exists(Request $request, QueryBus $queryBus)
    {
        $devotionalId = $request->query->get('devotionalId');
        $yearlyPlans = $queryBus->query(new ListYearlyPlanQuery($devotionalId));

        if($yearlyPlans) {
            return new JsonResponse(null, Response::HTTP_OK);
        }
        return new JsonResponse(null, Response::HTTP_NO_CONTENT);

    }
}