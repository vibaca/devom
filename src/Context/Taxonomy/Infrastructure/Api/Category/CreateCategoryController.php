<?php

namespace Appto\Taxonomy\Infrastructure\Api\Category;

use Appto\Taxonomy\Application\Command\Category\CreateCategoryCommand;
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
class CreateCategoryController extends AbstractController
{
    /**
     * @Route(
     *     "",
     *     methods={"POST"},
     *     name="create"
     * )
     *
     * @OA\Post(
     *     path="/categories",
     *     tags={"category"},
     *     summary="Create Category",
     *     description="Create Category",
     *     operationId="addCategory",
     *     @OA\Response(
     *          response=200,
     *          description="Success"
     *     ),
     *     @OA\RequestBody(
     *          request="Category",
     *          description="Category object",
     *          required=true,
     *          @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(property="id", type="string", format="uuid"),
     *                 @OA\Property(property="title", type="string"),
     *                 @OA\Property(property="description", type="string"),
     *                 @OA\Property(property="position", type="integer"),
     *                 required={"id", "title"}
     *             )
     *          )
     *      )
     * )
     */
    public function create(Request $request, MessageBusInterface $commandBus)
    {
        $body = json_decode((string)$request->getContent());
        $commandBus->dispatch(new CreateCategoryCommand(
            $body->id,
            $body->title,
            $body->description ?? null,
            $body->position ?? 0
        ));

        return new JsonResponse(null, Response::HTTP_OK);
    }
}
