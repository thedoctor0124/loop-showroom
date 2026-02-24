<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PageController extends Controller
{
    public function index()
    {
        $pages = auth()->user()->pages()->latest()->paginate(10);

        return view('pages.index', compact('pages'));
    }

    public function create()
    {
        return view('pages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'password' => 'nullable|string|min:4',
            'is_published' => 'boolean',
        ]);

        $validated['slug'] = Page::generateUniqueSlug($validated['title']);
        $validated['user_id'] = auth()->id();

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $validated['is_published'] = $request->boolean('is_published');

        $page = Page::create($validated);

        return redirect()->route('pages.show', $page)->with('success', 'Page created successfully.');
    }

    public function show(Page $page)
    {
        $this->authorize('view', $page);

        return view('pages.show', compact('page'));
    }

    public function edit(Page $page)
    {
        $this->authorize('update', $page);

        return view('pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $this->authorize('update', $page);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'password' => 'nullable|string|min:4',
            'is_published' => 'boolean',
            'remove_password' => 'boolean',
        ]);

        $validated['slug'] = Page::generateUniqueSlug($validated['title'], $page->id);
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->boolean('remove_password')) {
            $validated['password'] = null;
        } elseif (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        unset($validated['remove_password']);

        $page->update($validated);

        return redirect()->route('pages.show', $page)->with('success', 'Page updated successfully.');
    }

    public function destroy(Page $page)
    {
        $this->authorize('delete', $page);

        $page->delete();

        return redirect()->route('pages.index')->with('success', 'Page deleted successfully.');
    }

    public function viewPage(Page $page)
    {
        if (!$page->is_published && $page->user_id !== auth()->id()) {
            abort(404);
        }

        if ($page->hasPassword() && $page->user_id !== auth()->id()) {
            $sessionKey = "page_unlocked_{$page->id}";

            if (!session($sessionKey)) {
                return view('pages.password-gate', compact('page'));
            }
        }

        return view('pages.view', compact('page'));
    }

    public function unlock(Request $request, Page $page)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        if (!Hash::check($request->password, $page->password)) {
            return back()->withErrors(['password' => 'The password is incorrect.']);
        }

        session(["page_unlocked_{$page->id}" => true]);

        return redirect()->route('pages.view', $page->slug);
    }
}
