<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Layout;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Contracts\View\Factory as ViewFactory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function showHomepage(ViewFactory $view_factory): View
    {
        $latest_post = Post::paginate(6);

        $activeLayout = Layout::where('is_active', true)->first();

        $view = $activeLayout
            ? 'post.index.' . $activeLayout->view_key
            : 'post.index.latest_posts_1';

        return $view_factory->make('post.index', [
            'posts'        => $latest_post,
            'activeLayout' => $view,
        ]);
    }

    public function loadMore(Request $request)
    {
        $perPage = 9;

        $posts = Post::latest()->paginate($perPage);

        return $posts;
    }

    public function show(Post $post, Request $request, ViewFactory $view_factory)
    {
        $date = Carbon::parse($post->created_at);
        $tags = $post->tags;

        // TODO Add
        $relatedPosts = collect();

        return $view_factory->make('post.show', ['post' => $post, 'relatedPosts' => $relatedPosts, 'date' => $date, 'tags' => $tags]);
    }

    public function byCategory(Category $category, ViewFactory $view_factory)
    {
        $posts = Post::query()
            ->join('category_post', 'posts.id', '=', 'category_post.post_id')
            ->where('category_post.category_id', '=', $category->id)
            ->whereDate('published_at', '<=', Carbon::now())
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        return $view_factory->make('post.index', ['posts' => $posts, 'category' => $category]);
    }

    public function search(Request $request, ViewFactory $view_factory)
    {
        $q = $request->get('q');

        $posts = Post::query()
            ->whereDate('published_at', '<=', Carbon::now())
            ->orderBy('published_at', 'desc')
            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('body', 'like', "%{$q}%");
            })
            ->paginate(10);

        return $view_factory->make('post.search', ['posts' => $posts]);
    }
}
