<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class TaskController extends Controller
{
    const TASK_DEFAULT_STATUS = 'pending';

    public function index() : JsonResponse
    {
       $tasks = Task::all();
       return response()->json([
          'success' => true,
          'data' => $tasks,
          'count' => $tasks->count()
       ]);
    }


    public function show(int $id) : JsonResponse
    {
        try {
            $task = Task::findOrFail($id);

            return response()->json([
               'success' => true,
               'data' => $task
            ]);
        } catch (\Exception $e){
            return response()->json([
               'success' => false,
               'message' => 'Task not found'
            ], 404);
        }
    }


    public function store(StoreTaskRequest $request) : JsonResponse
    {
        try {
            $validated = $request->validated();

            $validated['status'] = $validated['status'] ?? self::TASK_DEFAULT_STATUS;
            $task = Task::create($validated);

            return response()->json([
               'success' => true,
                'message'=> 'Task created successfully',
                'data' => new TaskResource($task)
            ], 201);

        } catch (ValidationException $e){
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
            ], 422);
        } catch (\Exception $e){
            return response()->json([
                'success' => false,
                'message' => 'Failed to create task',
                'er' => $e->getMessage()
            ], 500);
        }
    }


    public function update(UpdateTaskRequest $request, int $id): JsonResponse
    {
        try {
            $task = Task::findOrFail($id);

            $task->update($request->validated());
            $task->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Task updated successfully',
                'data' => $task
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(int $id) : JsonResponse
    {
        try {
            Task::findOrFail($id)->delete();

            return response()->json([
               'success' => true,
               'message' => 'Task delete successfully'
            ]);

        } catch (\Exception $e){
            return response()->json([
               'success' => false,
               'message' => 'Delete is failed'
            ], 404);
        }
    }
}
