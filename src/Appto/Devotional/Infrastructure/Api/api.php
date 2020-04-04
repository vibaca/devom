<?php

/**
 * @license Apache 2.0
 */

/**
 * @OA\Info(
 *     description="This is an DEVOM server.  You can find out more about Devotionals at [http://appto.eu/devom](http://appto.eu/devom)",
 *     version="1.0.0",
 *     title="Appto Devotional",
 *     @OA\Contact(
 *         name="Devom Team",
 *         email="devom@appto.eu"
 *     )
 *
 * )
 */
/**
 * @OA\Tag(
 *     name="Devotional",
 *     description="Everything about Devotionals",
 *     @OA\ExternalDocumentation(
 *         description="Find out more",
 *         url="http://appto.eu/devom"
 *     )
 * )
 * @OA\Tag(
 *     name="Program",
 *     description="Everything about Devotional Programs",
 *     @OA\ExternalDocumentation(
 *         description="Find out more about programs",
 *         url="http://appto.eu/devom"
 *     )
 * )
 * @OA\Tag(
 *     name="Editorial",
 *     description="Operations about Editorial",
 *     @OA\ExternalDocumentation(
 *         description="Find out more about editorial",
 *         url="http://appto.eu/devom"
 *     )
 * )
 * @OA\Server(
 *      url="{schema}://localhost:8030/api/v1",
 *      description="Appto Devotional API Mocking",
 *      @OA\ServerVariable(
 *          serverVariable="schema",
 *          enum={"https", "http"},
 *          default="http"
 *      )
 * )
 *
 * @OA\ExternalDocumentation(
 *     description="Find out more about Devotionals",
 *     url="http://appto.eu/devom"
 * )
 */
