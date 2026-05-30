<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

/**
 * @OA\Info(
 * version="1.0.0",
 * title="API CRUD de Cursos - Grupo 4",
 * description="Documentación interactiva de la API para la exposición de asignaturas.",
 * @OA\Contact(
 * email="soporte@ejemplo.com"
 * )
 * )
 * * @OA\Server(
 * url="http://127.0.0.1:8000",
 * description="Servidor Local de Desarrollo"
 * )
 */

class CursoController extends Controller
{
    /**
     * @OA\Get(
     * path="/api/cursos",
     * summary="Listar todos los cursos",
     * description="Retorna una lista con todos los cursos guardados en la base de datos.",
     * @OA\Response(
     * response=200,
     * description="Lista de cursos obtenida con éxito."
     * )
     * )
     */


    // 1. LISTAR CURSOS
    #[OA\Get(
        path: "/api/cursos",
        operationId: "getCursosList",
        summary: "Obtener lista de cursos",
        description: "Retorna una lista con todos los cursos registrados.",
        tags: ["Cursos"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Operación exitosa",
                content: new OA\JsonContent(
                    type: "array",
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: "id", type: "integer", example: 1),
                            new OA\Property(property: "nombre", type: "string", example: "Fisica"),
                            new OA\Property(property: "paralelo", type: "string", example: "A"),
                            new OA\Property(property: "jornada", type: "string", example: "Matutina"),
                            new OA\Property(property: "aula", type: "string", example: "Laboratorio 2"),
                            new OA\Property(property: "semestre", type: "string", example: "2"),
                            new OA\Property(property: "created_at", type: "string", format: "date-time"),
                            new OA\Property(property: "updated_at", type: "string", format: "date-time")
                        ]
                    )
                )
            )
        ]
    )]
    public function index()
    {

        

        return response()->json(Curso::all(), 200);
    }

    // 2. REGISTRAR CURSO
    #[OA\Post(
        path: "/api/cursos",
        operationId: "storeCurso",
        summary: "Registrar un nuevo curso",
        description: "Crea un nuevo registro de curso en la base de datos.",
        tags: ["Cursos"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    required: ["nombre", "paralelo", "jornada", "aula"],
                    properties: [
                        new OA\Property(property: "nombre", type: "string", description: "Nombre del curso o nivel", example: "Fisica"),
                        new OA\Property(property: "paralelo", type: "string", description: "Sección o paralelo", example: "A"),
                        new OA\Property(property: "jornada", type: "string", description: "Horario/Jornada de clases", example: "Matutina"),
                        new OA\Property(property: "aula", type: "string", description: "Ubicación física o aula", example: "Laboratorio 2"),
                        new OA\Property(property: "semestre", type: "string", example: "2")
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Curso creado exitosamente",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string", example: "Curso creado exitosamente"),
                        new OA\Property(property: "data", type: "object")
                    ]
                )
            ),
            new OA\Response(response: 422, description: "Datos no válidos o faltantes")
        ]
    )]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'paralelo' => 'required|string|max:10',
            'jornada' => 'required|string|max:50',
            'aula' => 'required|string|max:50',
            'semestre' => 'required|string|max:50',
        ]);

        $curso = Curso::create($validated);

        return response()->json([
            'message' => 'Curso creado exitosamente',
            'data' => $curso
        ], 201);
    }

    // 3. VER CURSO INDIVIDUAL
    #[OA\Get(
        path: "/api/cursos/{id}",
        operationId: "getCursoById",
        summary: "Obtener detalles de un curso",
        description: "Retorna los datos de un curso específico por su ID.",
        tags: ["Cursos"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                description: "ID del curso",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Operación exitosa",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "id", type: "integer"),
                        new OA\Property(property: "nombre", type: "string"),
                        new OA\Property(property: "paralelo", type: "string"),
                        new OA\Property(property: "jornada", type: "string"),
                        new OA\Property(property: "aula", type: "string"),
                        new OA\Property(property: "semestre", type: "string")
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Curso no encontrado")
        ]
    )]
    public function show(string $id)
    {
        $curso = Curso::find($id);

        if (!$curso) {
            return response()->json(['message' => 'Curso no encontrado'], 404);
        }

        return response()->json($curso, 200);
    }

    // 4. ACTUALIZAR CURSO
    #[OA\Put(
        path: "/api/cursos/{id}",
        operationId: "updateCurso",
        summary: "Actualizar un curso existente",
        description: "Modifica los datos de un curso por su ID.",
        tags: ["Cursos"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                description: "ID del curso",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    required: ["nombre", "paralelo", "jornada", "aula", "semestre"],
                    properties: [
                        new OA\Property(property: "nombre", type: "string", example: "Fisica Modificado"),
                        new OA\Property(property: "paralelo", type: "string", example: "B"),
                        new OA\Property(property: "jornada", type: "string", example: "Vespertina"),
                        new OA\Property(property: "aula", type: "string", example: "Aula 102"),
                        new OA\Property(property: "semestre", type: "string", example: "2 mod")
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Curso actualizado exitosamente",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string", example: "Curso actualizado exitosamente"),
                        new OA\Property(property: "data", type: "object")
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Curso no encontrado"),
            new OA\Response(response: 422, description: "Datos no válidos")
        ]
    )]
    public function update(Request $request, string $id)
    {
        $curso = Curso::find($id);

        if (!$curso) {
            return response()->json(['message' => 'Curso no encontrado'], 404);
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'paralelo' => 'required|string|max:10',
            'jornada' => 'required|string|max:50',
            'aula' => 'required|string|max:50',
            'semestre' => 'required|string|max:50',
        ]);

        $curso->update($validated);

        return response()->json([
            'message' => 'Curso actualizado exitosamente',
            'data' => $curso
        ], 200);
    }

    // 5. ELIMINAR CURSO
    #[OA\Delete(
        path: "/api/cursos/{id}",
        operationId: "deleteCurso",
        summary: "Eliminar un curso",
        description: "Elimina físicamente el registro del curso de la base de datos.",
        tags: ["Cursos"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                description: "ID del curso a eliminar",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Curso eliminado exitosamente",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string", example: "Curso eliminado exitosamente")
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Curso no encontrado")
        ]
    )]
    public function destroy(string $id)
    {
        $curso = Curso::find($id);

        if (!$curso) {
            return response()->json(['message' => 'Curso no encontrado'], 404);
        }

        $curso->delete();

        return response()->json(['message' => 'Curso eliminado exitosamente'], 200);
    }
}
