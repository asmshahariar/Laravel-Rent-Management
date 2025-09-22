@props(['placement'])

@php
    // Don't show ads to Pro users
    if (auth()->check() && auth()->user()->isPro()) {
        $ad = null;
    } else {
        $ad = \App\Models\Ad::active()
            ->byPlacement($placement)
            ->where(function($query) {
                $query->whereNull('start_date')
                      ->orWhere('start_date', '<=', now());
            })
            ->where(function($query) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', now());
            })
            ->inRandomOrder()
            ->first();
    }
@endphp

@if($ad)
    <div class="ad-container ad-{{ $placement }}" data-ad-id="{{ $ad->id }}">
        @if($ad->link)
            <a href="{{ $ad->link }}" target="_blank" rel="nofollow" class="ad-link" onclick="trackAdClick({{ $ad->id }})">
        @endif
        
        <div class="ad-content">
            @if($ad->image)
                <img src="{{ Storage::url($ad->image) }}" alt="{{ $ad->title }}" class="ad-image">
            @endif
            
            <div class="ad-text">
                <h3 class="ad-title">{{ $ad->title }}</h3>
                @if($ad->description)
                    <p class="ad-description">{{ $ad->description }}</p>
                @endif
                @if($ad->button_text)
                    <span class="ad-button">{{ $ad->button_text }}</span>
                @endif
            </div>
        </div>
        
        @if($ad->link)
            </a>
        @endif
        
        <div class="ad-label">Advertisement</div>
    </div>

    <script>
        // Track ad view
        fetch('{{ route("ads.track.view", $ad) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        });
        
        // Track ad click
        function trackAdClick(adId) {
            fetch('{{ route("ads.track.click", $ad) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
            });
        }
    </script>
@endif

<style>
.ad-container {
    position: relative;
    margin: 20px 0;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    overflow: hidden;
    background: #fff;
}

.ad-link {
    display: block;
    text-decoration: none;
    color: inherit;
}

.ad-content {
    padding: 15px;
}

.ad-image {
    width: 100%;
    height: auto;
    display: block;
    margin-bottom: 10px;
}

.ad-title {
    font-size: 16px;
    font-weight: 600;
    margin: 0 0 8px 0;
    color: #1f2937;
}

.ad-description {
    font-size: 14px;
    color: #6b7280;
    margin: 0 0 10px 0;
    line-height: 1.4;
}

.ad-button {
    display: inline-block;
    background: #f59e0b;
    color: white;
    padding: 8px 16px;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
}

.ad-label {
    position: absolute;
    top: 5px;
    right: 5px;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 10px;
    font-weight: 500;
}

/* Placement-specific styles */
.ad-header {
    max-width: 728px;
    margin: 0 auto;
}

.ad-sidebar {
    max-width: 300px;
    margin: 0 auto;
}

.ad-footer {
    max-width: 728px;
    margin: 0 auto;
}

.ad-in-content {
    max-width: 728px;
    margin: 20px auto;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .ad-header,
    .ad-footer,
    .ad-in-content {
        max-width: 100%;
        margin: 10px 0;
    }
    
    .ad-sidebar {
        max-width: 100%;
    }
}
</style>
