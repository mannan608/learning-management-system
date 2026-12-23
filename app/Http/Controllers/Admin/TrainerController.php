<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrainerStoreRequest;
use App\Http\Requests\TrainerUpdateRequest;
use App\Models\Course\Course;
use App\Models\User;
use App\Services\TrainerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainerController extends Controller
{
    public function __construct(private readonly TrainerService $trainers) {}

    public function index(Request $request): View
    {
        $request->user()->can('trainer.list') || abort(403);

        return view('backend.pages.trainers.index', [
            'trainers' => $this->trainers->paginate($request),
            'title' => 'Trainers',
        ]);
    }

    public function create(Request $request): View
    {
        $request->user()->can('trainer.create') || abort(403);

        return view('backend.pages.trainers.create', [
            'trainer' => null,
            'courses' => Course::query()->orderBy('name')->pluck('name', 'id')->toArray(),
            'title' => 'Create Trainer',
        ]);
    }

    public function store(TrainerStoreRequest $request): RedirectResponse
    {
        $this->trainers->create($request->validated());

        return redirect()
            ->route('role.trainers.index', ['role' => $request->route('role')])
            ->with('success', 'Trainer created successfully.');
    }

    public function show(Request $request, string $role, User $trainer): View
    {
        $request->user()->can('trainer.view') || abort(403);
        abort_unless($trainer->hasRole('trainer'), 404);

        $trainer->load(['roles', 'primaryRole', 'teachingCourses', 'slotTeachers.courseSlot.course']);

        return view('backend.pages.trainers.show', [
            'trainer' => $trainer,
            'title' => 'Trainer Details',
        ]);
    }

    public function edit(Request $request, string $role, User $trainer): View
    {
        $request->user()->can('trainer.edit') || abort(403);
        abort_unless($trainer->hasRole('trainer'), 404);

        return view('backend.pages.trainers.edit', [
            'trainer' => $trainer->load('teachingCourses'),
            'courses' => Course::query()->orderBy('name')->pluck('name', 'id')->toArray(),
            'title' => 'Edit Trainer',
        ]);
    }

    public function update(TrainerUpdateRequest $request, string $role, User $trainer): RedirectResponse
    {
        abort_unless($trainer->hasRole('trainer'), 404);
        $this->trainers->update($trainer, $request->validated());

        return redirect()
            ->route('role.trainers.index', ['role' => $request->route('role')])
            ->with('success', 'Trainer updated successfully.');
    }

    public function destroy(Request $request, string $role, User $trainer): RedirectResponse
    {
        $request->user()->can('trainer.delete') || abort(403);
        abort_unless($trainer->hasRole('trainer'), 404);
        abort_if($request->user()->is($trainer), 403, 'You cannot delete your own account.');

        $this->trainers->delete($trainer);

        return redirect()
            ->route('role.trainers.index', ['role' => $request->route('role')])
            ->with('success', 'Trainer deleted successfully.');
    }
}
