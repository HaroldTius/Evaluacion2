<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CourseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'category' => ['sometimes', 'string'],
            'active' => ['sometimes', 'boolean'],
            'search' => ['sometimes', 'string'],
        ]);

        $courses = Course::query()
            ->when(isset($filters['category']), fn ($query) => $query->where('category', $filters['category']))
            ->when(isset($filters['active']), fn ($query) => $query->where('is_active', $filters['active']))
            ->when(isset($filters['search']), fn ($query) => $query->where('title', 'like', '%'.$filters['search'].'%'))
            ->orderBy('title')
            ->get();

        return response()->json($courses);
    }

    public function store(StoreCourseRequest $request): JsonResponse
    {
        $course = Course::create($request->validated());

        return response()->json($course->refresh(), 201);
    }

    public function show(Course $course): JsonResponse
    {
        return response()->json($course->load('materials'));
    }

    public function update(UpdateCourseRequest $request, Course $course): JsonResponse
    {
        $course->update($request->validated());

        return response()->json($course);
    }

    public function destroy(Course $course): JsonResponse|Response
    {
        if ($course->enrollments()->where('status', 'activa')->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar un curso con inscripciones activas.',
            ], 409);
        }

        $course->delete();

        return response()->noContent();
    }

    public function materials(Course $course): JsonResponse
    {
        return response()->json($course->materials);
    }
}
