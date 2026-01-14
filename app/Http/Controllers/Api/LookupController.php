<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Oracle\ItoolRepository;
use Illuminate\Http\JsonResponse;

class LookupController extends Controller
{
    public function __construct(private readonly ItoolRepository $repository)
    {
    }

    public function areas(): JsonResponse
    {
        return response()->json([
            'data' => $this->repository->getAreas(),
        ]);
    }

    public function roles(): JsonResponse
    {
        return response()->json([
            'data' => $this->repository->getRoles(),
        ]);
    }

    public function toolTypes(): JsonResponse
    {
        return response()->json([
            'data' => $this->repository->getToolTypes(),
        ]);
    }

    public function servers(): JsonResponse
    {
        return response()->json([
            'data' => $this->repository->getServers(),
        ]);
    }
}
