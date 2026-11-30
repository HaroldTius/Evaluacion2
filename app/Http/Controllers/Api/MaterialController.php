<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMaterialRequest;
use App\Http\Requests\UpdateMaterialRequest;
use App\Models\Material;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MaterialController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'type' => ['sometimes', 'string'],
            'course_id' => ['sometimes', 'integer'],
        ]);

        $materials = Material::query()
            ->when(isset($filters['type']), fn ($query) => $query->where('type', $filters['type']))
            ->when(isset($filters['course_id']), fn ($query) => $query->where('course_id', $filters['course_id']))
            ->get();

        return response()->json($materials);
    }

    public function store(StoreMaterialRequest $request): JsonResponse
    {
        $material = Material::create($request->validated());

        return response()->json($material->refresh(), 201);
    }

    public function show(Material $material): JsonResponse
    {
        return response()->json($material->load('course'));
    }

    public function update(UpdateMaterialRequest $request, Material $material): JsonResponse
    {
        $material->update($request->validated());

        return response()->json($material);
    }

    public function destroy(Material $material): Response
    {
        $material->delete();

        return response()->noContent();
    }
}
