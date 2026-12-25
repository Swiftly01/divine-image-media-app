{{-- Inline styles are used because the panel has no custom Tailwind theme --}}
<div
    x-data="{
        url: @js($meta->url),
        status: '',
        async copy() {
            try {
                await navigator.clipboard.writeText(this.url)
                this.status = 'Link copied'
            } catch (error) {
                // Fallback for non-HTTPS pages where the clipboard API is unavailable
                this.$refs.link.select()
                this.status = document.execCommand('copy') ? 'Link copied' : 'Press Ctrl+C to copy the link'
            }
        },
    }"
    style="display: flex; flex-direction: column; gap: 1rem;"
>
    {{-- Link preview card --}}
    <div style="border: 1px solid rgba(128, 128, 128, 0.3); border-radius: 0.75rem; overflow: hidden;">
        <img src="{{ $meta->image }}" alt="" style="width: 100%; aspect-ratio: 1.91 / 1; object-fit: {{ $meta->hasLargeImage ? 'cover' : 'contain' }};">
        <div style="padding: 0.75rem; overflow-wrap: anywhere;">
            <p style="font-size: 0.75rem; opacity: 0.6;">{{ parse_url($meta->url, PHP_URL_HOST) }}</p>
            <p style="font-weight: 600;">{{ $meta->title }}</p>
            <p style="font-size: 0.875rem; opacity: 0.75;">{{ $meta->description }}</p>
        </div>
    </div>

    {{-- Platform buttons --}}
    <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.5rem;">
        @foreach ($platforms as $platform)
            <x-filament::button
                tag="a"
                color="gray"
                :href="$platform->shareUrl($meta->url, $meta->title)"
                target="_blank"
                rel="noopener noreferrer"
                :x-on:click="$platform->needsCopiedLink() ? 'copy()' : null"
            >
                {{ $platform->label() }}
            </x-filament::button>
        @endforeach
    </div>

    <p style="font-size: 0.75rem; opacity: 0.6;">Instagram: the link is copied for you, so paste it into a message or a story link sticker.</p>

    {{-- Copy link --}}
    <div style="display: flex; gap: 0.5rem;">
        <x-filament::input.wrapper style="flex: 1;">
            <x-filament::input type="text" x-ref="link" :value="$meta->url" readonly aria-label="Article link" />
        </x-filament::input.wrapper>
        <x-filament::button x-on:click="copy()">Copy link</x-filament::button>
    </div>

    <p x-text="status" aria-live="polite" style="font-size: 0.875rem;"></p>
</div>
