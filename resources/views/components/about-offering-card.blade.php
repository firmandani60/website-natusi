<article class="rounded-[22px] bg-[#283976]/90 hover:bg-[#2F4388]/95 border border-white/10 hover:border-white/20 backdrop-blur-sm p-7 sm:p-8 min-h-[260px] sm:min-h-[285px] flex flex-col justify-start transition-colors duration-200 shadow-lg">
    @if($offer->image_path)
        <img src="{{ asset('storage/'.$offer->image_path) }}" alt="{{ $offer->title }}" class="w-full h-32 object-cover rounded-xl mb-5">
    @endif
    <div class="w-12 h-12 rounded-xl bg-white/10 border border-white/10 flex items-center justify-center text-[#7AB4FF] mb-6 shrink-0">
        @if($offer->icon === 'web')
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="12" rx="2" /><path stroke-linecap="round" d="M2 20h20" />
            </svg>
        @elseif($offer->icon === 'mobile')
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <rect x="7" y="2.5" width="10" height="19" rx="2.2" /><path stroke-linecap="round" d="M11 18h2" />
            </svg>
        @elseif($offer->icon === 'optimization')
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
            </svg>
        @else
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="12" rx="2" /><path stroke-linecap="round" stroke-linejoin="round" d="M8 20h8M12 16v4" />
            </svg>
        @endif
    </div>
    <h3 class="text-lg sm:text-[20px] font-bold text-white tracking-tight leading-snug">{{ $offer->title }}</h3>
    <p class="mt-3 text-sm text-blue-100/80 leading-relaxed">{{ $offer->description }}</p>
</article>
