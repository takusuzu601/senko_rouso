@props(['url', 'title'])

@php
    $encodedUrl = rawurlencode($url);
    $encodedTitle = rawurlencode($title);
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-2']) }}
     x-data="{
        copied: false,
        failed: false,
        async copy() {
            const url = {{ Illuminate\Support\Js::from($url) }};
            this.failed = false;
            try {
                await navigator.clipboard.writeText(url);
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            } catch (e) {
                this.failed = true;
                setTimeout(() => this.failed = false, 3000);
            }
        }
     }">
    <span class="text-xs text-gray-400 me-1" role="status"
          x-text="copied ? 'コピーしました' : (failed ? 'コピーできませんでした' : 'シェア')">シェア</span>

    <a href="https://twitter.com/intent/tweet?url={{ $encodedUrl }}&amp;text={{ $encodedTitle }}" target="_blank" rel="noopener noreferrer"
        aria-label="Xでシェア" title="Xでシェア"
        class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-gray-900 text-white hover:opacity-90 transition">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
        </svg>
    </a>

    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}" target="_blank" rel="noopener noreferrer"
        aria-label="Facebookでシェア" title="Facebookでシェア"
        class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[#1877F2] text-white hover:opacity-90 transition">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
        </svg>
    </a>

    <a href="https://social-plugins.line.me/lineit/share?url={{ $encodedUrl }}" target="_blank" rel="noopener noreferrer"
        aria-label="LINEでシェア" title="LINEでシェア"
        class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[#06C755] text-white hover:opacity-90 transition">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 2C6.486 2 2 5.66 2 10.153c0 4.027 3.558 7.4 8.363 8.04.326.07.77.215.882.494.101.253.066.65.032.906l-.143.856c-.043.253-.201.99.868.54 1.069-.451 5.766-3.396 7.866-5.814C21.612 13.65 22 11.95 22 10.153 22 5.66 17.514 2 12 2zM8.108 12.58H6.127a.53.53 0 0 1-.53-.528V8.09a.53.53 0 0 1 1.058 0v3.434h1.453a.528.528 0 0 1 0 1.056zm2.072-.528a.53.53 0 0 1-1.058 0V8.09a.53.53 0 0 1 1.058 0v3.962zm4.741 0a.528.528 0 0 1-.95.317l-2.03-2.762v2.445a.53.53 0 0 1-1.057 0V8.09a.528.528 0 0 1 .95-.318l2.03 2.763V8.09a.53.53 0 0 1 1.057 0v3.962zm3.183-2.51a.528.528 0 0 1 0 1.056h-1.453v.925h1.453a.528.528 0 0 1 0 1.057h-1.981a.53.53 0 0 1-.53-.528V8.09a.53.53 0 0 1 .53-.528h1.981a.528.528 0 0 1 0 1.057h-1.453v.924h1.453z"/>
        </svg>
    </a>

    <button type="button" @click="copy()" aria-label="リンクをコピー" title="リンクをコピー"
        class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M13.828 10.172a4 4 0 0 0-5.656 0l-4 4a4 4 0 1 0 5.656 5.656l1.102-1.101m-.758-4.899a4 4 0 0 0 5.656 0l4-4a4 4 0 0 0-5.656-5.656l-1.1 1.1"/>
        </svg>
    </button>
</div>
