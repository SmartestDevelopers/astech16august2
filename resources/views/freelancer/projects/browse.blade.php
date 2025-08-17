@extends('layouts.freelancer')

@section('title', 'Browse Projects - AS-Tech Community')

@section('dashboard_content')
<div class="dashboard__content">
    <div class="row y-gap-30">
        <div class="col-12">
            <h1 class="text-30 lh-12 fw-700">Browse Projects</h1>
            <p class="text-15 text-light-1">Find projects that match your skills and interests</p>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="row pt-30">
        <div class="col-12">
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4">
                <div class="py-30 px-30">
                    <form method="GET" class="row y-gap-20">
                        <div class="col-lg-4">
                            <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Search Projects</label>
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Search by title, description, or skills">
                        </div>
                        
                        <div class="col-lg-2">
                            <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Category</label>
                            <select name="category" class="form-control">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" @selected(request('category') == $category)>{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-2">
                            <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Budget Min</label>
                            <input type="number" name="budget_min" class="form-control" value="{{ request('budget_min') }}" placeholder="Min budget">
                        </div>

                        <div class="col-lg-2">
                            <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Budget Max</label>
                            <input type="number" name="budget_max" class="form-control" value="{{ request('budget_max') }}" placeholder="Max budget">
                        </div>

                        <div class="col-lg-2">
                            <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Experience</label>
                            <select name="experience_level" class="form-control">
                                <option value="">All Levels</option>
                                <option value="beginner" @selected(request('experience_level') == 'beginner')>Beginner</option>
                                <option value="intermediate" @selected(request('experience_level') == 'intermediate')>Intermediate</option>
                                <option value="expert" @selected(request('experience_level') == 'expert')>Expert</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="button -md -purple-1 text-white">
                                <i class="icon-search mr-10"></i>
                                Search Projects
                            </button>
                            <a href="{{ route('freelancer.projects.browse') }}" class="button -md -outline-purple-1 text-purple-1 ml-15">
                                Clear Filters
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Projects List -->
    <div class="row y-gap-30 pt-30">
        <div class="col-12">
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Available Projects ({{ $projects->total() }})</h2>
                </div>
                <div class="py-30 px-30">
                    @if($projects->count() > 0)
                        <div class="y-gap-30">
                            @foreach($projects as $project)
                                <div class="projectCard border-bottom-light pb-30">
                                    <div class="row y-gap-15">
                                        <div class="col-lg-8">
                                            <div class="d-flex items-start justify-between mb-15">
                                                <h4 class="text-20 fw-600 text-dark-1">
                                                    <a href="{{ route('freelancer.projects.show', $project->id) }}" class="text-dark-1">
                                                        {{ $project->title }}
                                                    </a>
                                                </h4>
                                                @if(in_array($project->id, $appliedProjectIds))
                                                    <span class="px-12 py-4 bg-green-100 text-green-800 rounded-6 text-12 fw-500">
                                                        Applied
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="d-flex x-gap-15 y-gap-5 mb-15">
                                                <span class="px-10 py-2 bg-light-7 rounded-6 text-13 fw-500">
                                                    {{ $project->category }}
                                                </span>
                                                <span class="px-10 py-2 bg-blue-100 text-blue-800 rounded-6 text-13 fw-500">
                                                    {{ ucfirst($project->experience_level) }}
                                                </span>
                                                @if($project->deadline)
                                                    <span class="px-10 py-2 bg-orange-100 text-orange-800 rounded-6 text-13 fw-500">
                                                        <i class="icon-calendar mr-5"></i>
                                                        Due: {{ $project->deadline->format('M d') }}
                                                    </span>
                                                @endif
                                            </div>

                                            <p class="text-15 text-light-1 mb-15">{{ Str::limit($project->description, 200) }}</p>

                                            @if($project->skills_required && count($project->skills_required) > 0)
                                                <div class="mb-15">
                                                    <h6 class="text-14 fw-500 mb-5">Required Skills:</h6>
                                                    <div class="d-flex flex-wrap x-gap-8 y-gap-8">
                                                        @foreach(array_slice($project->skills_required, 0, 6) as $skill)
                                                            <span class="px-8 py-3 bg-purple-100 text-purple-800 rounded-4 text-12 fw-500">
                                                                {{ $skill }}
                                                            </span>
                                                        @endforeach
                                                        @if(count($project->skills_required) > 6)
                                                            <span class="px-8 py-3 bg-gray-100 text-gray-600 rounded-4 text-12">
                                                                +{{ count($project->skills_required) - 6 }} more
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif

                                            <div class="d-flex x-gap-20 text-13 text-light-1">
                                                <div>
                                                    <i class="icon-person mr-5"></i>
                                                    {{ $project->client->name }}
                                                </div>
                                                <div>
                                                    <i class="icon-send mr-5"></i>
                                                    {{ $project->applications->count() }} proposals
                                                </div>
                                                <div>
                                                    <i class="icon-clock mr-5"></i>
                                                    {{ $project->created_at->diffForHumans() }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 text-lg-right">
                                            <div class="text-24 fw-700 text-purple-1 mb-10">{{ $project->budget_range }}</div>
                                            <div class="text-13 text-light-1 mb-15">{{ $project->duration }}</div>
                                            
                                            <div class="d-flex x-gap-10 justify-lg-end">
                                                <a href="{{ route('freelancer.projects.show', $project->id) }}" class="button -sm -outline-purple-1 text-purple-1">
                                                    View Details
                                                </a>
                                                @if(!in_array($project->id, $appliedProjectIds))
                                                    <a href="{{ route('freelancer.projects.show', $project->id) }}" class="button -sm -purple-1 text-white">
                                                        Apply Now
                                                    </a>
                                                @else
                                                    <span class="button -sm -green-1 text-white cursor-default">
                                                        Applied ✓
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="row justify-center pt-40">
                            <div class="col-auto">
                                {{ $projects->appends(request()->query())->links() }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-60">
                            <i class="icon-search text-60 text-light-1 mb-20"></i>
                            <h3 class="text-24 fw-500 mb-15">No Projects Found</h3>
                            <p class="text-16 text-light-1 mb-30">
                                @if(request()->hasAny(['search', 'category', 'budget_min', 'budget_max', 'experience_level']))
                                    Try adjusting your search filters to find more projects.
                                @else
                                    No projects are currently available. Check back later for new opportunities!
                                @endif
                            </p>
                            @if(request()->hasAny(['search', 'category', 'budget_min', 'budget_max', 'experience_level']))
                                <a href="{{ route('freelancer.projects.browse') }}" class="button -md -purple-1 text-white">
                                    Clear Filters
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    font-size: 14px;
    line-height: 1.5;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-control:focus {
    outline: 0;
    border-color: #6440fb;
    box-shadow: 0 0 0 0.2rem rgba(100, 64, 251, 0.25);
}

.projectCard {
    transition: all 0.3s ease;
}

.projectCard:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.rounded-6 {
    border-radius: 6px;
}

.rounded-4 {
    border-radius: 4px;
}

.border-bottom-light {
    border-bottom: 1px solid #f0f0f0;
}

.cursor-default {
    cursor: default;
}

.bg-green-100 { background-color: #dcfce7; }
.text-green-800 { color: #166534; }
.bg-blue-100 { background-color: #dbeafe; }
.text-blue-800 { color: #1e40af; }
.bg-orange-100 { background-color: #fed7aa; }
.text-orange-800 { color: #9a3412; }
.bg-purple-100 { background-color: #f3e8ff; }
.text-purple-800 { color: #6b21a8; }
.bg-gray-100 { background-color: #f3f4f6; }
.text-gray-600 { color: #4b5563; }
</style>
@endpush
