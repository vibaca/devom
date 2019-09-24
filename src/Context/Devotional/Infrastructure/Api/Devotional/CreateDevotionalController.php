<?php

namespace Appto\Devotional\Infrastructure\Api\Devotional;

use Appto\Devotional\Application\Command\Devotional\CreateDevotionalCommand;
use Appto\Devotional\Domain\Devotional\Content;
use Appto\Devotional\Domain\Devotional\DevotionalId;
use Appto\Devotional\Domain\Devotional\Title;
use Appto\Devotional\Domain\Passage\Passage;
use Appto\Devotional\Domain\Publisher\AuthorId;
use Appto\Devotional\Domain\Publisher\PublisherId;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use OpenApi\Annotations as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route(
 *     "/devotionals",
 * )
 *
 * @OA\Info(title="Devotional API", version="1.0.0")
 */
class CreateDevotionalController extends AbstractController
{
    /**
     * @Route(
     *     "",
     *     methods={"POST"},
     * )
     *
     * @OA\Post(
     *     path="/",
     *     summary="Create Devotional",
     *     description="Create devotional, if created return it!",
     *     @OA\RequestBody(
     *         description="Client side devotional object",
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *         @OA\Schema(ref="#/components/schemas/DevotionalDefinition")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success"
     *     )
     * )
     */
    public function execute(Request $request, MessageBusInterface $commandBus){
        $body = $request->get('body');
        $commandBus->dispatch(new CreateDevotionalCommand(

        ));
        return new JsonResponse(new SuccessResponse(), Response::HTTP_OK);
    }
}
