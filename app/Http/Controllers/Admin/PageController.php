<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PageController extends Controller
{
    public function index(string $role): View
    {
        $pages = Page::latest()->paginate(15);

        return view('backend.pages.dynamic-page.index', compact('pages'));
    }

    public function create(string $role): View
    {
        return view('backend.pages.dynamic-page.create');
    }

    public function store(Request $request, string $role): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        $validated['slug'] = $this->uniqueSlug($validated['title']);

        Page::create($validated);

        return redirect()
            ->route('role.pages.index', $role)
            ->with('success', 'Page created successfully.');
    }

    public function show(string $role, Page $page): View
    {
        return view('backend.pages.dynamic-page.show', compact('page'));
    }

    public function edit(string $role, Page $page): View
    {
        return view('backend.pages.dynamic-page.edit', compact('page'));
    }

    public function update(string $role, Request $request, Page $page): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|nullable|string',
        ]);

        if (array_key_exists('title', $validated)) {
            $validated['slug'] = $this->uniqueSlug($validated['title'], $page);
        }

        $page->update($validated);

        return redirect()
            ->route('role.pages.index', $role)
            ->with('success', 'Page updated successfully.');
    }

    public function destroy(string $role, Page $page): RedirectResponse
    {
        $page->delete();

        return back()->with('success', 'Page deleted successfully.');
    }

    private function uniqueSlug(string $title, ?Page $page = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $suffix = 2;

        while (Page::where('slug', $slug)
            ->when($page, fn ($query) => $query->where('id', '!=', $page->id))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
