<?php


namespace Appto\Devotional\Infrastructure\Api\Plan;

use Appto\Devotional\Application\Command\Plan\CreateYearlyPlanCommand;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use OpenApi\Annotations as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route(
 *     "/yearly-plans", name="yearlyplan_"
 * )
 */
class CreateYearlyPlanController extends AbstractController
{
    /**
     * @Route(
     *     "",
     *     methods={"POST"},
     *     name="create"
     * )
     *
     * @OA\Post(
     *     path="/yearly-plans",
     *     tags={"YearlyPlan"},
     *     summary="Create YearlyPlan",
     *     description="Create YearlyPlan",
     *     operationId="CreateYearlyPlan",
     *     @OA\Response(
     *          response=200,
     *          description="Success"
     *     ),
     *     @OA\RequestBody(
     *          request="YearlyPlan",
     *          description="YearlyPlan object",
     *          required=true,
     *          @OA\JsonContent(ref="#/components/schemas/YearlyPlanView")
     *      )
     * )
     */
    public function create(Request $request, MessageBusInterface $commandBus)
    {
        $body = json_decode((string)$request->getContent());
        $commandBus->dispatch(new CreateYearlyPlanCommand(
            $body->id,
            $body->year
        ));

        return new JsonResponse(null, Response::HTTP_OK);
    }

}