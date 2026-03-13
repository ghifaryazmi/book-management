<?php

namespace App\Swagger;

use OpenApi\Annotations as OA;

/**
 * Root OpenAPI definition. Controllers add operations under /api/*.
 * This PathItem satisfies swagger-php's requirement for at least one path (3.0.x).
 *
 * @OA\OpenApi(
 *     openapi="3.0.0",
 *     @OA\Info(
 *         title="Books Management API",
 *         version="1.0.0",
 *         description="API for Books, Authors, Publishers with JWT"
 *     ),
 *     @OA\Server(url="http://localhost:8000", description="Local")
 * )
 */
class OpenApi
{
}