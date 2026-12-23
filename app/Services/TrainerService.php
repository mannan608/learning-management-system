<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class TrainerService
{
    public function paginate(Request $request): LengthAwarePaginator
    {
        $query = User::query()
            ->with(['primaryRole:id,name', 'roles:id,name', 'teachingCourses:id,name'])
            ->whereHas('roles', fn ($q) => $q->where('name', 'trainer'));

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return $query->latest()->paginate($request->integer('per_page', 15))->withQueryString();
    }

    public function create(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $trainerRole = Role::where('name', 'trainer')->firstOrFail();

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($data['password']),
                'status' => $data['status'] ?? 'active',
                'primary_role_id' => $trainerRole->id,
            ]);

            $user->syncRoles([$trainerRole->id]);
            $user->teachingCourses()->sync($data['course_ids'] ?? []);

            return $user->load(['roles', 'primaryRole', 'teachingCourses']);
        });
    }

    public function update(User $trainer, array $data): User
    {
        return DB::transaction(function () use ($trainer, $data): User {
            $trainerRole = Role::where('name', 'trainer')->firstOrFail();

            $attributes = [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'status' => $data['status'] ?? $trainer->status,
                'primary_role_id' => $trainerRole->id,
            ];

            if (! empty($data['password'])) {
                $attributes['password'] = Hash::make($data['password']);
            }

            $trainer->update($attributes);
            $trainer->syncRoles([$trainerRole->id]);

            if (array_key_exists('course_ids', $data)) {
                $trainer->teachingCourses()->sync($data['course_ids'] ?? []);
            }

            return $trainer->load(['roles', 'primaryRole', 'teachingCourses']);
        });
    }

    public function delete(User $trainer): bool
    {
        return DB::transaction(function () use ($trainer): bool {
            $trainer->teachingCourses()->detach();
            $trainer->teachingSlots()->delete();
            $trainer->courseTrainers()->delete();
            $trainer->syncRoles([]);

            return (bool) $trainer->delete();
        });
    }
}
