<?php

namespace App\Http\Controllers\Api;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRoleRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

#[Group('Admin', 'Requires the admin role.')]
class AdminUserController extends Controller
{
    /** GET /admin/users */
    #[Endpoint('List users', 'Admin only. Includes the role of each user.')]
    public function index(): AnonymousResourceCollection
    {
        return UserResource::collection(User::query()->orderBy('id')->paginate(15));
    }

    /** PATCH /admin/users/{user}/role */
    #[Endpoint('Change a user role', 'Admin only. You cannot change your own role.')]
    public function updateRole(UpdateUserRoleRequest $request, User $user): JsonResponse|UserResource
    {
        if ($request->user()->is($user)) {
            return response()->json(['message' => 'You cannot change your own role.'], 422);
        }

        $user->role = Role::from($request->validated('role'));
        $user->save();

        return UserResource::make($user);
    }
}
