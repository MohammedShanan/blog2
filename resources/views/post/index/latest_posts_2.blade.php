@php
    /** @var \App\Models\Post $post */
@endphp

<div class="container my-5">
    @if ($posts->isNotEmpty())
        <div class="list-group shadow-sm">
            @foreach ($posts as $post)
                <a href="{{ route('post.show', $post->id) }}"
                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">{{ $post->title }}</h5>
                        <small class="text-muted">
                            <i class="bi bi-calendar me-1"></i>
                            {{ $post->created_at->format('M d, Y') }}
                            <span class="ms-2">
                                <i class="bi bi-person-circle me-1"></i>{{ $post->author->name ?? 'Admin' }}
                            </span>
                        </small>
                    </div>
                    <span class="badge bg-primary">
                        {{ $post->category->name ?? 'Uncategorized' }}
                    </span>
                </a>
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <h2 class="text-muted">No posts available</h2>
        </div>
    @endif
</div>
