<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Services\Interfaces\UserServiceInterface;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Exception;

use App\Http\Resources\UserResource;

class UserController extends Controller
{
    use ApiResponseTrait;

    protected $userService;

    public function __construct(UserServiceInterface $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        try {
            $users = $this->userService->getAll();
            return $this->sendResponse(UserResource::collection($users), 'Users retrieved successfully.');
        } catch (Exception $e) {
            return $this->sendError('Error retrieving users', ['error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = $this->userService->findById($id);
            if (is_null($user)) {
                return $this->sendError('User not found.');
            }
            return $this->sendResponse(new UserResource($user), 'User retrieved successfully.');
        } catch (Exception $e) {
            return $this->sendError('Error retrieving user', ['error' => $e->getMessage()], 500);
        }
    }

    public function store(StoreUserRequest $request)
    {
        try {
            $user = $this->userService->create($request->validated());
            return $this->sendResponse(new UserResource($user), 'User created successfully.', 201);
        } catch (Exception $e) {
            return $this->sendError('Error creating user', ['error' => $e->getMessage()], 500);
        }
    }

    public function update(UpdateUserRequest $request, $id)
    {
        try {
            $user = $this->userService->update($id, $request->validated());
            return $this->sendResponse(new UserResource($user), 'User updated successfully.');
        } catch (Exception $e) {
            return $this->sendError('Error updating user', ['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $this->userService->delete($id);
            return $this->sendResponse([], 'User deleted successfully.');
        } catch (Exception $e) {
            return $this->sendError('Error deleting user', ['error' => $e->getMessage()], 500);
        }
    }
}
