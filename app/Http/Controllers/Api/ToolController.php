<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Oracle\ItoolRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function __construct(private readonly ItoolRepository $repository)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $area = $request->query('area');

        return response()->json([
            'data' => $this->repository->getTools(is_string($area) ? $area : null),
        ]);
    }
}
