<div class="card bg-base-100 shadow-sm">
    <div class="card-body">
        <h2 class="card-title">{{ $post->title }}</h2>
        <p>{{ \Illuminate\Support\Str::limit($post->body, 150) }}</p>
        <div class="card-actions justify-end">
            <button class="btn btn-primary">Loe edasi</button>
        </div>
    </div>
</div>
