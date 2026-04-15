<?php
namespace App\OpenApi;
use OpenApi\Attributes as OA;

#[OA\Info(
    title: "Mini Auth API",
    version: "1.0.0"
)]

#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    scheme: "bearer"
)]
class OpenApi {}
