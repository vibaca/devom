<?php


namespace Appto\Taxonomy\Infrastructure\Api\Category;

use Appto\Common\Infrastructure\Symfony\Messenger\QueryBus;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Annotations as OA;
use Appto\Taxonomy\Application\Query\Category\GetCategoryQuery;

/**
 * @Route(
 *     "/categories", name="category_"
 * )
 */
class GetCategoryController extends AbstractController
{
    /**
     * @Route(
     *     "/{id}",
     *     methods={"GET"},
     *     name="get_one"
     * )
     *
     * @OA\Get(
     *     path="/categories/{id}",
     *     tags={"Taxonomy"},
     *     summary="get Category",
     *     description="get category",
     *     operationId="getCategory",
     *      @OA\Parameter(
     *          name="id",
     *          in="path",
     *          description="ID of category to return",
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
     *             @OA\Items(ref="#/components/schemas/CategoryView")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="bad request"
     *     )
     * )
     */
    public function getOne(Request $request, QueryBus $queryBus, string $id)
    {
        return new JsonResponse($queryBus->query(new GetCategoryQuery($id)), Response::HTTP_OK);
    }
}