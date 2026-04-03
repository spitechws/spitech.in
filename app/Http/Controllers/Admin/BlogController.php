<?php

namespace App\Http\Controllers\Admin;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BlogController extends BaseAdminController
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
        $this->middleware('permission:view-blog-posts')->only(['index', 'show']);
        $this->middleware('permission:manage-blog-posts')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    /**
     * Display all blog posts
     */
    public function index()
    {
        $posts = BlogPost::latest()->paginate(20);
        return view('admin.blog.index', compact('posts'));
    }

    /**
     * Show form to create new blog post
     */
    public function create()
    {
        return view('admin.blog.create');
    }

    /**
     * Store new blog post
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:blog_posts,slug',
            'short_description' => 'nullable|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|max:2048',
            'author_name' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:100',
            'tags' => 'nullable|array',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
            'order' => 'integer',
        ]);

        // Handle image upload using base helper
        if ($request->hasFile('featured_image')) {
            try {
                $result = $this->uploadFile($request->file('featured_image'), 'blog');
                if ($result['success']) {
                    $validated['featured_image'] = $result['path'];
                } else {
                    return back()->withErrors(['featured_image' => $result['error'] ?? 'Failed to upload image'])->withInput();
                }
            } catch (\Exception $e) {
                \Log::error('Blog image upload error: ' . $e->getMessage());
                return back()->withErrors(['featured_image' => 'Failed to upload image'])->withInput();
            }
        }

        // Auto-generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // Set default values
        $validated['author_name'] = $validated['author_name'] ?? 'Admin';
        $validated['tags'] = $request->tags ?? [];
        $validated['order'] = $request->order ?? 0;

        BlogPost::create($validated);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post created successfully.');
    }

    /**
     * Display blog post details
     */
    public function show(BlogPost $post)
    {
        return view('admin.blog.show', compact('post'));
    }

    /**
     * Show form to edit blog post
     */
    public function edit(BlogPost $post)
    {
        return view('admin.blog.edit', compact('post'));
    }

    /**
     * Update blog post
     */
    public function update(Request $request, BlogPost $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:blog_posts,slug,' . $post->id,
            'short_description' => 'nullable|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|max:2048',
            'author_name' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:100',
            'tags' => 'nullable|array',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
            'order' => 'integer',
        ]);

        // Handle image upload using base helper
        if ($request->hasFile('featured_image')) {
            try {
                $result = $this->uploadAndReplace($request->file('featured_image'), $post->featured_image, 'blog');
                if ($result['success']) {
                    $validated['featured_image'] = $result['path'];
                } else {
                    return back()->withErrors(['featured_image' => $result['error'] ?? 'Failed to upload image'])->withInput();
                }
            } catch (\Exception $e) {
                \Log::error('Blog image upload error: ' . $e->getMessage());
                return back()->withErrors(['featured_image' => 'Failed to upload image'])->withInput();
            }
        }

        // Auto-generate slug if changed
        if ($request->filled('title') && empty($request->slug)) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $validated['author_name'] = $validated['author_name'] ?? 'Admin';
        $validated['tags'] = $request->tags ?? [];
        $validated['order'] = $request->order ?? 0;

        $post->update($validated);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post updated successfully.');
    }

    /**
     * Delete blog post
     */
    public function destroy(BlogPost $post)
    {
        try {
            // Delete featured image if exists
            $this->deleteFile($post->featured_image);

            $post->delete();

            return redirect()->route('admin.blog.index')
                ->with('success', 'Blog post deleted successfully.');
        } catch (\Exception $e) {
            \Log::error('Blog post deletion error: ' . $e->getMessage());
            return redirect()->route('admin.blog.index')
                ->with('error', 'Failed to delete blog post. Please try again.');
        }
    }
}
