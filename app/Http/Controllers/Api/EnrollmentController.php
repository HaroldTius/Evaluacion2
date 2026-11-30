<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEnrollmentRequest;
use App\Http\Requests\UpdateEnrollmentRequest;
use App\Models\Enrollment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EnrollmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'string'],
            'user_id' => ['sometimes', 'integer'],
            'course_id' => ['sometimes', 'integer'],
        ]);

        $enrollments = Enrollment::with(['user', 'course'])
            ->where($filters)
            ->get();

        return response()->json($enrollments);
    }

    public function store(StoreEnrollmentRequest $request): JsonResponse
    {
        $enrollment = Enrollment::create($request->validated());

        return response()->json($enrollment->refresh()->load(['user', 'course']), 201);
    }

    public function show(Enrollment $enrollment): JsonResponse
    {
        return response()->json($enrollment->load(['user', 'course']));
    }

    public function update(UpdateEnrollmentRequest $request, Enrollment $enrollment): JsonResponse
    {
        $enrollment->update($request->validated());

        return response()->json($enrollment->load(['user', 'course']));
    }

    public function destroy(Enrollment $enrollment): Response
    {
        $enrollment->delete();

        return response()->noContent();
    }
}
