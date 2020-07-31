<?php

namespace Appto\Devotional\Infrastructure\Api\Devotional;

use Appto\Common\Infrastructure\Symfony\Messenger\QueryBus;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Annotations as OA;
use Appto\Devotional\Application\Query\Devotional\GetDevotionalQuery;



/**
 * @Route(
 *     "/devotionals", name="devotional_"
 * )
 */
class GetDevotionalController extends AbstractController
{
    /**
     * @Route(
     *     "/{id}",
     *     methods={"GET"},
     *     name="get"
     * )
     *
     * @OA\Get(
     *     path="/devotionals/{id}",
     *     tags={"Devotional"},
     *     summary="Get Devotional",
     *     description="Get devotional",
     *     operationId="getDevotional",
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
     *             @OA\Items(ref="#/components/schemas/DevotionalView")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="NOT FOUND"
     *     )
     * )
     */
    public function getDevotional(Request $request, QueryBus $queryBus, string $id)
    {
        return new JsonResponse($queryBus->query(new GetDevotionalQuery($id)), Response::HTTP_OK);
    }
}
