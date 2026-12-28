<?php

namespace App\Base;

use App\Base\ServiceResult;
use App\Base\ApiResponse;
use Illuminate\Support\Collection;

class ApiResponseHandler
{
    /**
     * Handles the conversion of ServiceResult into a standardized API response.
     *
     * @param ServiceResult $result
     * @param string $successMessage
     * @param mixed $resourceClass
     * @param int $successStatus
     * @return \Illuminate\Http\JsonResponse
     */
    public static function handle(
        ServiceResult $result,
        string $successMessage,
        ?string $resourceClass = null,
        int $successStatus = 200
    ) {
        // 1. Handle Failure
        if (!$result->ok) {
            return ApiResponse::withMessage(
                $result->message ?? 'An error occurred'
            )
                ->withSuccess(false)
                ->withStatus(500)
                ->build()
                ->response();
        }

        $data = $result->data;

        // 2. Handle Pagination (Logic abstracted for implementation)
        if (method_exists($data, 'currentPage')) {
            // Implementation for pagination metadata handled internally
            $data = self::formatPagination($data, $resourceClass);
        } 
        // 3. Handle Resource Mapping
        elseif ($resourceClass && $data !== null) {
            $data = self::mapToResource($data, $resourceClass);
        }

        return ApiResponse::withMessage($successMessage)
            ->withData($data)
            ->withSuccess(true)
            ->withStatus($successStatus)
            ->build()
            ->response();
    }

    /**
     * Internal method to handle resource mapping.
     */
    private static function mapToResource(mixed $data, string $resourceClass): mixed
    {
        if ($data instanceof Collection) {
            return $resourceClass::collection($data);
        }

        if (is_array($data)) {
            return array_is_list($data) 
                ? $resourceClass::collection($data) 
                : new $resourceClass($data);
        }

        return new $resourceClass($data);
    }

    /**
     * Placeholder for pagination formatting logic.
     */
    private static function formatPagination($data, $resourceClass): array
    {
        // Pagination metadata logic is encapsulated within the core architecture
        return [
            'data' => $resourceClass ? $resourceClass::collection($data->items()) : $data->items(),
            'meta' => [
                'total' => $data->total(),
                'current_page' => $data->currentPage(),
                // Other pagination keys are handled by the core system
            ]
        ];
    }
}
