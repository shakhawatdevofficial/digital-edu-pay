<?php

namespace App\Http\Controllers;

use App\Models\FooterSetting;
use App\Models\NavbarItem;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::latest()->paginate(15);

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.form', ['page' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
        ]);

        $baseSlug = Str::slug($validated['slug'] ?: $validated['title']) ?: 'page';
        $slug = $baseSlug;
        $count = 1;
        while (Page::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $count++;
        }

        Page::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'content' => $validated['content'] ?? '',
            'status' => $request->boolean('status', true),
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Page created successfully.');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
        ]);

        $baseSlug = Str::slug($validated['slug'] ?: $validated['title']) ?: 'page';
        $slug = $baseSlug;
        $count = 1;
        while (Page::where('slug', $slug)->where('id', '!=', $page->id)->exists()) {
            $slug = $baseSlug . '-' . $count++;
        }

        $page->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'content' => $validated['content'] ?? '',
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully.');
    }

    public function toggleStatus(Page $page)
    {
        $page->update(['status' => !$page->status]);

        return back()->with('success', 'Page status updated.');
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return back()->with('success', 'Page deleted successfully.');
    }

    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)->where('status', true)->firstOrFail();
        $navbarItems = NavbarItem::orderBy('sort_order')->orderBy('id')->get();
        $footerSetting = FooterSetting::first();

        return view('public.page', compact('page', 'navbarItems', 'footerSetting'));
    }
}
