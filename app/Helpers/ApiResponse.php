<?php

namespace App\Helpers;

class ApiResponse
{
     /**
      * Standard success response
      *
      * @param mixed $data
      * @param string $message
      * @param int $status
      * @param \Illuminate\Pagination\LengthAwarePaginator|null $paginate
      * @return \Illuminate\Http\JsonResponse
      */
    public static function success($data = null, $message = 'Success', $status = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }


    public static function error($message = 'Error', $status = 200, $data = null)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => $data,
        ], $status);
    }
}