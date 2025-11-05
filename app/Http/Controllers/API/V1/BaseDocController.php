<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;

/**
 * @OA\Info(
 *    title="Ecommerce API",
 *    version="1.0.0",
 *    description="API documentation for ecommerce platform"
 * )
 * @OA\SecurityScheme(
 *    securityScheme="bearerAuth",
 *    type="http",
 *    scheme="bearer"
 * )
 */
class BaseDocController extends Controller
{
    // This class only holds global Swagger annotations.
}
