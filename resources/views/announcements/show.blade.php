<x-layouts.public :title="$announcement->title">
    <a href="{{ route('announcements.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; お知らせ一覧に戻る</a>

    <article class="mt-4 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        @if ($announcement->image)
            <div class="aspect-[16/9] w-full overflow-hidden bg-gray-100">
                <img src="{{ $announcement->image }}" alt="{{ $announcement->title }}"
                     class="w-full h-full object-cover">
            </div>
        @endif
        <div class="p-6 sm:p-8">
        <div class="text-sm text-gray-500 mb-2">
            {{ optional($announcement->published_at)->format('Y年n月j日') ?? $announcement->created_at->format('Y年n月j日') }}
        </div>
        <h1 class="text-2xl font-bold text-gray-800">{{ $announcement->title }}</h1>
        <div class="mt-6 text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $announcement->body }}</div>

        {{-- いいね & シェア --}}
        <div class="mt-8 pt-6 border-t border-gray-100"
             x-data="{
                likes: {{ (int) $announcement->likes_count }},
                liked: false,
                loading: false,
                key: 'liked_announcement_{{ $announcement->id }}',
                init() { this.liked = localStorage.getItem(this.key) === '1'; },
                async toggle() {
                    if (this.liked || this.loading) return;
                    this.loading = true;
                    try {
                        const res = await fetch('{{ route('announcements.like', $announcement) }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                'Accept': 'application/json',
                            },
                        });
                        if (res.ok) {
                            const data = await res.json();
                            this.likes = data.likes;
                            this.liked = true;
                            localStorage.setItem(this.key, '1');
                        }
                    } finally {
                        this.loading = false;
                    }
                }
             }">
            <div class="flex flex-wrap items-center gap-3">
                {{-- いいね(機能あり) --}}
                <button type="button" @click="toggle()" :disabled="liked || loading"
                    class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition disabled:cursor-default"
                    :class="liked ? 'bg-pink-50 border-pink-200 text-pink-600' : 'bg-white border-gray-300 text-gray-700 hover:border-pink-300 hover:text-pink-600'">
                    <svg class="w-5 h-5" :fill="liked ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                    </svg>
                    <span>いいね</span>
                    <span class="tabular-nums" x-text="likes"></span>
                </button>

                @if ($announcement->audio)
                    <button type="button"
                        @click="$store.audioPlayer.show({{ Illuminate\Support\Js::from(route('announcements.audio', $announcement)) }}, {{ Illuminate\Support\Js::from($announcement->title) }})"
                        class="inline-flex items-center gap-2 rounded-full border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:border-[#8CC63F] hover:text-[#4f8a1f] transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                        <span>音声を再生</span>
                    </button>
                @endif

                <x-share-buttons class="sm:ml-auto" :url="route('announcements.show', $announcement)" :title="$announcement->title" />
            </div>
        </div>
        </div>
    </article>
</x-layouts.public>
