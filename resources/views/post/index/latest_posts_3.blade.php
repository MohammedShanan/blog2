@php
    /** @var \App\Models\Post $post */
@endphp

<div class="container my-5">

    @if ($posts->isNotEmpty())
        <div id="postsGrid" class="row g-4">
            @foreach ($posts as $post)
                <div class="col-md-4">
                    <div class="post-card position-relative overflow-hidden rounded shadow-sm">
                        <a href="{{ route('post.show', $post->id) }}">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQykzoZeCE0p7LeuyHnLYCdPP2jju9d5PaMeA&s"
                                class="w-100 h-100 object-fit-cover" alt="{{ $post->title }}" loading="lazy">
                        </a>

                        <div class="post-overlay d-flex justify-content-center align-items-center">
                            <a href="{{ route('post.show', $post->id) }}" class="btn btn-primary">
                                Read More
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $posts->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <h2 class="text-muted">No posts available</h2>
        </div>
    @endif
</div>

<style>
    .post-card {
        height: 400px;
        border-radius: 12px;
        position: relative;
    }

    .post-card img {
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease-in-out;
    }

    .post-card:hover img {
        transform: scale(1.05);
    }

    .post-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.4);
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: opacity 0.3s ease-in-out;
    }

    .post-card:hover .post-overlay {
        opacity: 1;
    }

    .post-overlay .btn {
        font-weight: bold;
        padding: 0.5rem 1rem;
    }
</style>
