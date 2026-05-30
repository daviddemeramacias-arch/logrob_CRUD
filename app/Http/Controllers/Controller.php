<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: "API de Cursos - Grupo 4",
    version: "1.0.0",
    description: "Sistema CRUD para la gestión de cursos."
)]
#[OA\Server(
    url: "http://127.0.0.1:8000",
    description: "Servidor Local de Desarrollo"
)]
abstract class Controller
{
    //
}

