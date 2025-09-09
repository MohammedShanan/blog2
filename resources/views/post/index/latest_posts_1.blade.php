@php
    /** @var \App\Models\Post $post */
@endphp

<div class="container my-5">

    @if ($posts->isNotEmpty())
        <div id="postsGrid" class="row g-4">
            @foreach ($posts->take(9) as $post)
                <div class="col-md-4">
                    <div class="post-card position-relative overflow-hidden rounded shadow-sm">
                        <a href="{{ route('post.show', $post->id) }}">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQykzoZeCE0p7LeuyHnLYCdPP2jju9d5PaMeA&s"
                                class="w-100 h-100 object-fit-cover" alt="{{ $post->title }}" loading="lazy">
                        </a>

                        <div class="post-overlay p-3 d-flex flex-column justify-content-end">
                            <span class="badge bg-primary mb-2">
                                {{ $post->category->name ?? 'Uncategorized' }}
                            </span>
                            <h5 class="fw-bold text-white">
                                <a href="{{ route('post.show', $post->id) }}" class="text-white text-decoration-none">
                                    {{ $post->title }}
                                </a>
                            </h5>
                            <small class="text-light">
                                <i class="bi bi-calendar me-1"></i>
                                {{ $post->created_at->format('M d, Y') }}
                                <span class="ms-2">
                                    <i class="bi bi-person-circle me-1"></i>{{ $post->author->name ?? 'Admin' }}
                                </span>
                            </small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Load More Button -->
        @if ($posts->count() > 5)
            <div class="text-center mt-4">
                <button id="loadMoreBtn" class="btn btn-primary px-4 py-2 rounded-pill">
                    Load More Posts
                </button>
            </div>
        @endif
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
        bottom: 0;
        left: 0;
        width: 100%;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0));
        color: #fff;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const loadMoreBtn = document.getElementById("loadMoreBtn");
        const postsGrid = document.getElementById("postsGrid");
        let nextPage = 2;

        if (!loadMoreBtn) return;

        loadMoreBtn.addEventListener("click", () => {
            axios.get("posts/load-more", {
                    params: {
                        page: nextPage
                    }
                })
                .then(res => {
                    const posts = res.data.data;

                    posts.forEach(post => {
                        postsGrid.insertAdjacentHTML("beforeend", `
                        <div class="col-md-4">
                            <div class="post-card position-relative overflow-hidden rounded shadow-sm">
                                <!-- Image -->
                                <a href="/posts/${post.id}">
                                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQykzoZeCE0p7LeuyHnLYCdPP2jju9d5PaMeA&s"
                                         class="w-100 h-100 object-fit-cover"
                                         alt="${post.title}">
                                </a>
                                <!-- Overlay -->
                                <div class="post-overlay p-3 d-flex flex-column justify-content-end">
                                    <span class="badge bg-primary mb-2">${post.category?.name ?? 'Uncategorized'}</span>
                                    <h5 class="fw-bold text-white">
                                        <a href="/posts/${post.id}" class="text-white text-decoration-none">${post.title}</a>
                                    </h5>
                                    <small class="text-light">
                                        <i class="bi bi-calendar me-1"></i>${new Date(post.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}
                                        <span class="ms-2"><i class="bi bi-person-circle me-1"></i>${post.author?.name ?? 'Admin'}</span>
                                    </small>
                                </div>
                            </div>
                        </div>
                    `);
                    });

                    nextPage++;

                    if (!res.data.next_page_url) {
                        loadMoreBtn.style.display = "none";
                    }
                })
                .catch(err => console.error(err));
        });
    });
</script>
