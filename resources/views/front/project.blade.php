@extends('component.main', ['seos'=>$seos ?? null])
@section('page_class','rvg-premium')
@section('content')
@include('front.partials.page-hero',['eyebrow'=>'The portfolio','title'=>'Different businesses. Distinctive possibilities.','intro'=>'Design, digital campaigns and websites from the Real Victory studio. Explore our published work and capabilities.'])
<section class="rvg-portfolio-filter"><div class="rvg-wrap">
@if(($projects ?? collect())->isNotEmpty() || ($projects_from_database ?? false))
<nav class="rvg-filters" aria-label="Project categories"><a class="rvg-filter" href="{{ route('project') }}" @if(!request('category')) aria-current="page" @endif>All work</a>@foreach($categories as $category)<a class="rvg-filter" href="{{ route('project',['category'=>$category]) }}" @if(request('category')===$category) aria-current="page" @endif>{{ $category }}</a>@endforeach</nav>
@endif
</div></section>
@include('front.partials.work-ribbon')
@if(isset($projects) && method_exists($projects,'links'))<div class="rvg-wrap rvg-portfolio-pagination">{{ $projects->links() }}</div>@endif
@include('front.partials.cta')
@endsection
