@extends('layouts.freelancer')

@section('title', 'Skills Management - AS-Tech Community')

@section('dashboard_content')
<div class="dashboard__content">
    <div class="row y-gap-30">
        <div class="col-12">
            <h1 class="text-30 lh-12 fw-700">Skills Management</h1>
            <p class="text-15 text-light-1">Add and manage your professional skills to attract the right clients</p>
        </div>
    </div>

    <div class="row pt-30">
        <div class="col-lg-8">
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Your Skills</h2>
                    <div class="ml-auto text-13 text-light-1">
                        {{ count($freelancer->skills ?? []) }}/50 skills
                    </div>
                </div>
                
                <div class="py-30 px-30">
                    <form action="{{ route('freelancer.skills.update') }}" method="POST" id="skills-form">
                        @csrf
                        
                        <!-- Current Skills -->
                        <div class="mb-30">
                            <div id="current-skills" class="d-flex flex-wrap x-gap-10 y-gap-10">
                                @if($freelancer->skills && count($freelancer->skills) > 0)
                                    @foreach($freelancer->skills as $index => $skill)
                                        <div class="skill-tag" data-index="{{ $index }}">
                                            <input type="hidden" name="skills[]" value="{{ $skill }}">
                                            <div class="px-15 py-8 bg-light-7 rounded-8 d-flex items-center x-gap-8">
                                                <span class="text-14 fw-500">{{ $skill }}</span>
                                                <button type="button" class="remove-skill text-red-1 text-12" onclick="removeSkill({{ $index }})">
                                                    <i class="icon-close"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-center text-light-1 py-40 w-100" id="no-skills-message">
                                        <i class="icon-play text-40 text-light-1 mb-15"></i>
                                        <p class="text-16">No skills added yet. Add some skills to showcase your expertise!</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Add New Skill -->
                        <div class="border-top-light pt-30">
                            <h3 class="text-16 fw-500 mb-15">Add New Skill</h3>
                            <div class="d-flex x-gap-15">
                                <input type="text" name="new_skill" id="new-skill-input" placeholder="Enter a skill (e.g. PHP, JavaScript, UI/UX Design)" class="form-control flex-1" maxlength="100">
                                <button type="button" class="button -sm -purple-1 text-white" onclick="addSkill()">
                                    <i class="icon-plus mr-5"></i>
                                    Add
                                </button>
                            </div>
                        </div>

                        <!-- Update Button -->
                        <div class="border-top-light pt-30 mt-30">
                            <div class="row">
                                <div class="col-auto">
                                    <button type="submit" class="button -md -purple-1 text-white">
                                        <i class="icon-check mr-10"></i>
                                        Update Skills
                                    </button>
                                </div>
                                <div class="col-auto">
                                    <a href="{{ route('freelancer.dashboard') }}" class="button -md -outline-purple-1 text-purple-1">
                                        Back to Dashboard
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Skill Suggestions -->
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4 mb-30">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Popular Skills</h2>
                </div>
                
                <div class="py-30 px-30">
                    @foreach($skillSuggestions as $category => $skills)
                        <div class="mb-25">
                            <h4 class="text-14 fw-500 text-purple-1 mb-10">{{ $category }}</h4>
                            <div class="d-flex flex-wrap x-gap-8 y-gap-8">
                                @foreach(array_slice($skills, 0, 6) as $skill)
                                    <button type="button" class="suggestion-skill px-10 py-5 bg-light-7 text-13 rounded-6 hover-bg-purple-1 hover-text-white" onclick="addSuggestedSkill('{{ $skill }}')">
                                        {{ $skill }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Tips -->
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Tips</h2>
                </div>
                
                <div class="py-30 px-30">
                    <div class="y-gap-20">
                        <div class="d-flex x-gap-15">
                            <div class="size-40 rounded-full bg-green-1 d-flex items-center justify-center flex-shrink-0">
                                <i class="icon-check text-16 text-white"></i>
                            </div>
                            <div>
                                <h5 class="text-14 fw-500 mb-5">Be Specific</h5>
                                <p class="text-13 text-light-1">Add specific technologies, frameworks, and tools you're proficient with.</p>
                            </div>
                        </div>

                        <div class="d-flex x-gap-15">
                            <div class="size-40 rounded-full bg-blue-1 d-flex items-center justify-center flex-shrink-0">
                                <i class="icon-star text-16 text-white"></i>
                            </div>
                            <div>
                                <h5 class="text-14 fw-500 mb-5">Stay Current</h5>
                                <p class="text-13 text-light-1">Keep your skills updated with the latest technologies in your field.</p>
                            </div>
                        </div>

                        <div class="d-flex x-gap-15">
                            <div class="size-40 rounded-full bg-orange-1 d-flex items-center justify-center flex-shrink-0">
                                <i class="icon-target text-16 text-white"></i>
                            </div>
                            <div>
                                <h5 class="text-14 fw-500 mb-5">Quality Over Quantity</h5>
                                <p class="text-13 text-light-1">Focus on skills you're truly proficient in rather than listing everything.</p>
                            </div>
                        </div>
                    </div>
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

.skill-tag {
    transition: all 0.3s ease;
}

.skill-tag:hover {
    transform: translateY(-2px);
}

.remove-skill {
    background: none;
    border: none;
    cursor: pointer;
    padding: 2px;
    line-height: 1;
    transition: color 0.2s ease;
}

.remove-skill:hover {
    color: #dc2626 !important;
}

.suggestion-skill {
    background: #f8f9fa;
    border: 1px solid transparent;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
}

.suggestion-skill:hover {
    background-color: #6440fb !important;
    color: white !important;
    transform: translateY(-1px);
}

.size-40 {
    width: 40px;
    height: 40px;
}

.rounded-6 {
    border-radius: 6px;
}

.flex-1 {
    flex: 1;
}

.flex-shrink-0 {
    flex-shrink: 0;
}

.border-top-light {
    border-top: 1px solid #f0f0f0;
}

.bg-green-1 { background-color: #05a34a; }
.bg-blue-1 { background-color: #3b82f6; }
.bg-orange-1 { background-color: #f97316; }
</style>
@endpush

@push('scripts')
<script>
let skillIndex = {{ count($freelancer->skills ?? []) }};

function addSkill() {
    const input = document.getElementById('new-skill-input');
    const skill = input.value.trim();
    
    if (!skill) {
        alert('Please enter a skill');
        return;
    }
    
    // Check if skill already exists
    const existingSkills = Array.from(document.querySelectorAll('#current-skills input[name="skills[]"]')).map(input => input.value.toLowerCase());
    if (existingSkills.includes(skill.toLowerCase())) {
        alert('This skill is already added');
        return;
    }
    
    // Check skill limit
    if (existingSkills.length >= 50) {
        alert('Maximum 50 skills allowed');
        return;
    }
    
    addSkillToList(skill);
    input.value = '';
}

function addSuggestedSkill(skill) {
    // Check if skill already exists
    const existingSkills = Array.from(document.querySelectorAll('#current-skills input[name="skills[]"]')).map(input => input.value.toLowerCase());
    if (existingSkills.includes(skill.toLowerCase())) {
        alert('This skill is already added');
        return;
    }
    
    // Check skill limit
    if (existingSkills.length >= 50) {
        alert('Maximum 50 skills allowed');
        return;
    }
    
    addSkillToList(skill);
}

function addSkillToList(skill) {
    const currentSkills = document.getElementById('current-skills');
    const noSkillsMessage = document.getElementById('no-skills-message');
    
    if (noSkillsMessage) {
        noSkillsMessage.remove();
    }
    
    const skillDiv = document.createElement('div');
    skillDiv.className = 'skill-tag';
    skillDiv.setAttribute('data-index', skillIndex);
    skillDiv.innerHTML = `
        <input type="hidden" name="skills[]" value="${skill}">
        <div class="px-15 py-8 bg-light-7 rounded-8 d-flex items-center x-gap-8">
            <span class="text-14 fw-500">${skill}</span>
            <button type="button" class="remove-skill text-red-1 text-12" onclick="removeSkill(${skillIndex})">
                <i class="icon-close"></i>
            </button>
        </div>
    `;
    
    currentSkills.appendChild(skillDiv);
    skillIndex++;
    
    updateSkillCount();
}

function removeSkill(index) {
    const skillElement = document.querySelector(`[data-index="${index}"]`);
    if (skillElement) {
        skillElement.remove();
        updateSkillCount();
        
        // Show no skills message if no skills left
        const currentSkills = document.getElementById('current-skills');
        if (currentSkills.children.length === 0) {
            currentSkills.innerHTML = `
                <div class="text-center text-light-1 py-40 w-100" id="no-skills-message">
                    <i class="icon-play text-40 text-light-1 mb-15"></i>
                    <p class="text-16">No skills added yet. Add some skills to showcase your expertise!</p>
                </div>
            `;
        }
    }
}

function updateSkillCount() {
    const count = document.querySelectorAll('#current-skills input[name="skills[]"]').length;
    const countElement = document.querySelector('.py-20.px-30.border-bottom-light .ml-auto');
    if (countElement) {
        countElement.textContent = `${count}/50 skills`;
    }
}

// Allow adding skills by pressing Enter
document.getElementById('new-skill-input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        addSkill();
    }
});
</script>
@endpush
