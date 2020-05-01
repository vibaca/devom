<?php


namespace Appto\Taxonomy\Infrastructure\Api\Category;

use Appto\Taxonomy\Domain\Category\Category;
use Appto\Taxonomy\Domain\Category\CategoryRepository;
use Appto\Taxonomy\View\CategoryView;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Annotations as OA;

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
     *         description="Invalid status value"
     *     )
     * )
     */
    public function getOne(Request $request, CategoryRepository $categoryRepository,  MessageBusInterface $queryBus)
    {
        $category = $categoryRepository->get($request->get('id'));

        $categoryView = new CategoryView($category->id(),
            $category->title(),
            $category->description(),
            $category->position()->value());

        return new JsonResponse($categoryView, Response::HTTP_OK);
    }
}