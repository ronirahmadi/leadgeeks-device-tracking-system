<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\AbstractPaginator;
use Symfony\Component\HttpFoundation\Response;

class ApiResponse
{
    public static function success(
        mixed $data = null,
        string $message = 'Success',
        int $status = Response::HTTP_OK,
        array $meta = [],
    ): JsonResponse {
        [$transformedData, $paginationMeta] = self::transformData($data);

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $transformedData,
            'meta' => (object) array_merge($meta, $paginationMeta),
            'errors' => (object) [],
        ], $status);
    }

    public static function created(
        mixed $data = null,
        string $message = 'Resource created successfully',
        array $meta = [],
    ): JsonResponse {
        return self::success($data, $message, Response::HTTP_CREATED, $meta);
    }

    public static function noContent(string $message = 'No content'): JsonResponse
    {
        return self::success(null, $message, Response::HTTP_NO_CONTENT);
    }

    public static function error(
        string $message = 'An error occurred',
        int $status = Response::HTTP_BAD_REQUEST,
        array $errors = [],
        mixed $data = null,
    ): JsonResponse {
        [$transformedData] = self::transformData($data);

        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => $transformedData,
            'meta' => (object) [],
            'errors' => (object) $errors,
        ], $status);
    }

    public static function validationError(
        array $errors,
        string $message = 'Validation failed',
    ): JsonResponse {
        return self::error($message, Response::HTTP_UNPROCESSABLE_ENTITY, $errors);
    }

    public static function unauthorized(string $message = 'Unauthenticated'): JsonResponse
    {
        return self::error($message, Response::HTTP_UNAUTHORIZED);
    }

    public static function forbidden(string $message = 'Forbidden'): JsonResponse
    {
        return self::error($message, Response::HTTP_FORBIDDEN);
    }

    public static function notFound(string $message = 'Resource not found'): JsonResponse
    {
        return self::error($message, Response::HTTP_NOT_FOUND);
    }

    private static function transformData(mixed $data): array
    {
        $paginationMeta = [];

        if ($data instanceof ResourceCollection && $data->resource instanceof AbstractPaginator) {
            $paginator = $data->resource;

            return [
                $data->resolve(),
                self::paginationMeta($paginator),
            ];
        }

        if ($data instanceof JsonResource) {
            return [$data->resolve(), $paginationMeta];
        }

        if ($data instanceof AbstractPaginator) {
            return [
                $data->items(),
                self::paginationMeta($data),
            ];
        }

        return [$data, $paginationMeta];
    }

    private static function paginationMeta(AbstractPaginator $paginator): array
    {
        return [
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
        ];
    }
}
