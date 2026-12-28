<?php

namespace App\Base;

class ServiceWrapper
{
    public function __invoke(\Closure $action): ServiceResult
    {
        try {
            $actionResult = $action();

            return new ServiceResult(
                ok: true,
                data: $actionResult,
                message: 'Success'
            );
        } catch (\Throwable $th) {
            return new ServiceResult(
                ok: false,
                data: null,
                message: $th->getMessage()
            );
        }
    }
}