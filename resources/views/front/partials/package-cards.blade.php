<div class="ag-plan-grid">
@if(($packages ?? collect())->isNotEmpty())
@foreach($packages as $pkg)
@php
$basePrice = (float) preg_replace('/[^\d.]/','',(string)$pkg->price);
$salePrice = $pkg->sale_price !== null ? (float)$pkg->sale_price : null;
$effectivePrice = $salePrice !== null && $salePrice >= 0 && $salePrice < $basePrice ? $salePrice : $basePrice;
@endphp
<article class="ag-plan-card rvg-reveal {{ $loop->first ? 'ag-plan-featured' : '' }}" data-tilt>
<div class="ag-plan-top"><span class="ag-plan-icon" aria-hidden="true">{{ ['◈','✺','▥'][$loop->index % 3] }}</span><span class="ag-plan-label">{{ $pkg->label ?: 'Creative package' }}</span></div>
@if($pkg->thumbnail ?? $pkg->image)<div class="ag-plan-image"><img src="{{ asset('storage/'.($pkg->thumbnail ?? $pkg->image)) }}" alt="{{ $pkg->image_alt ?? $pkg->name }}" loading="lazy"></div>@endif
<div class="ag-card-content"><h3>{{ $pkg->name }}</h3><p>{{ $pkg->short_description }}</p><div class="ag-plan-price">₹{{ number_format($effectivePrice,0) }}@if($pkg->duration_days)<span> / {{ $pkg->duration_days }} days</span>@endif</div>@if($effectivePrice < $basePrice)<div class="ag-plan-saving"><del>₹{{ number_format($basePrice,0) }}</del><span>Save ₹{{ number_format($basePrice-$effectivePrice,0) }}</span></div>@endif
<div class="ag-plan-actions"><a class="rvg-btn" href="{{ route('packages.buy',$pkg->id) }}">Choose this plan</a><a class="ag-text-link" href="{{ route('packages.details', \Illuminate\Support\Str::slug($pkg->name)) }}">Full package details</a></div></div></article>
@endforeach
@elseif(!($packages_from_database ?? false))
@foreach(config('agency.plans',[]) as $plan)
<article class="ag-plan-card rvg-reveal {{ $loop->first ? 'ag-plan-featured' : '' }}" data-tilt><div class="ag-plan-top"><span class="ag-plan-icon" aria-hidden="true">{{ ['◈','✺','▥'][$loop->index % 3] }}</span><span class="ag-plan-label">{{ $plan['label'] }}</span></div><div class="ag-plan-image"><img src="{{ asset($plan['image']) }}" alt="{{ $plan['name'] }}" loading="lazy"></div><div class="ag-card-content"><h3>{{ $plan['name'] }}</h3><p>{{ $plan['description'] }}</p><div class="ag-plan-price">₹{{ number_format($plan['price'],0) }}<span> / {{ $plan['duration_days'] }} days</span></div><div class="ag-plan-saving"><del>₹{{ number_format($plan['original_price'],0) }}</del><span>Save ₹{{ number_format($plan['original_price']-$plan['price'],0) }}</span></div><ul class="ag-plan-list">@foreach($plan['features'] as $feature)<li>{{ $feature }}</li>@endforeach</ul><div class="ag-plan-actions"><a class="rvg-btn" href="{{ $plan['buy_url'] }}">Choose this plan</a><a class="ag-text-link" href="{{ $plan['details_url'] }}">Full package details</a></div></div></article>
@endforeach
@else<p>No packages in this category yet.</p>@endif
</div>
