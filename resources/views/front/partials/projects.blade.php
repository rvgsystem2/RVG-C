<div class="ag-projects">
@foreach($projects as $project)
<article class="ag-project rvg-reveal" data-project-category="{{ $project->project_category_name }}" data-tilt><div class="ag-project-photo">@if($project->thumb_image)<img src="{{ asset('storage/'.$project->thumb_image) }}" alt="{{ $project->title ?? $project->project_category_name }}" loading="lazy">@else<div class="ag-project-placeholder" aria-hidden="true"><span>{{ $project->project_category_name }}</span><b>RVG.</b></div>@endif<span class="ag-project-badge">{{ $project->project_category_name }}</span></div><div class="ag-project-info"><h3>{{ $project->title ?? $project->project_category_name }}</h3><p>{{ \Illuminate\Support\Str::limit(strip_tags($project->sort_description),160) }}</p>@if($project->project_url && preg_match('/^https?:\/\//i',$project->project_url))<a class="ag-text-link" href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer">View project</a>@endif</div></article>
@endforeach
</div>
