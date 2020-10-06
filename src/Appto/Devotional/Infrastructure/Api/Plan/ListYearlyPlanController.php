<?php


namespace Appto\Devotional\Infrastructure\Api\Plan;

use Appto\Devotional\View\Plan\YearlyPlanViewRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Annotations as OA;

/**
 * @Route(
 *     "/yearly-plans", name="yearly-plans_"
 * )
 */
class ListYearlyPlanController extends AbstractController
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
     *         description="Invalid status value"
     *     )
     * )
     */
    public function list(YearlyPlanViewRepository $yearlyPlanViewRepository, Request $request, MessageBusInterface $queryBus)
    {
        return new JsonResponse($yearlyPlanViewRepository->all(), Response::HTTP_OK);
    }
}