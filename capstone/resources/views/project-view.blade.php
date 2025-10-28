<link rel="stylesheet" href="{{asset('css/projects/project-list.css')}}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<x-layout>
<section class="breadcrumb border-bottom p-0 d-block section-bg position-relative z-index-1">

<div class="breadcrumb-two">
<img src="{{asset('img/homepage/breadcrumb-gradient-bg.png')}}" alt="" class="bg--gradient">
    <div class="container container-two">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="breadcrumb-two-content">
                
                    <ul class="breadcrumb-list flx-align gap-2 mb-2">
                        <li class="breadcrumb-list__item font-14 text-body">
                            <a href="/home" class="breadcrumb-list__link text-body hover-text-main">Home</a>
                        </li>
                        <li class="breadcrumb-list__item font-14 text-body">
                            <span class="breadcrumb-list__icon font-10"><i class="fas fa-chevron-right"></i></span>
                        </li>
                        <li class="breadcrumb-list__item font-14 text-body">
                            <a href="/projects-page" class="breadcrumb-list__link text-body hover-text-main">Projects</a>
                        </li>
                        <li class="breadcrumb-list__item font-14 text-body">
                            <span class="breadcrumb-list__icon font-10"><i class="fas fa-chevron-right"></i></span>
                        </li>
                        
                    </ul>
                    
                    <h3 class="breadcrumb-two-content__title mb-3 text-capitalize">Title: {{$project->title}}</h3>

                    <div class="breadcrumb-content flx-align gap-3">
                        <div class="breadcrumb-content__item text-heading fw-500 flx-align gap-2">
                            <span class="text">By {{$project->user->name}} @if ($project->partner_email && $project->partner)
    and {{ $project->partner->name }}
@endif
                            </span>
                            <span class="text">,Done in {{$project->semester}} </span>
                            <span class="text">{{$project->date_of_graduation}} </span>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container container-two">
    <div class="breadcrumb-tab flx-wrap align-items-start gap-lg-4 gap-2">
        <ul class="nav tab-bordered nav-pills" id="pills-tab" role="tablist" style="margin-bottom:10px">
            <li class="nav-item" role="presentation">
              Project Details
            </li>
            <li class="nav-item" role="presentation">
    <span class="d-flex align-items-center gap-1">
        <span class="star-rating">
            @php
                // Round the rating to the nearest integer
                $roundedRating = round($project->rating); 
            @endphp

            @for($i = 1; $i <= 5; $i++)
                <span class="star-rating__item font-11">
                    <i class="fas fa-star {{ $i <= $roundedRating ? 'text-warning' : 'text-muted' }}"></i>
                </span>
            @endfor
        </span>
        
        <!-- Display the rounded rating -->
        <span class="star-rating__text text-body"> {{ $roundedRating }}</span>
        
        <!-- Display the rating count -->
        <span class="star-rating__text text-body"> ({{ $project->rating_count }})</span>
    </span>
</li>
            <!--<li class="nav-item" role="presentation">
              <button class="nav-link" id="pills-comments-tab" data-bs-toggle="pill" data-bs-target="#pills-comments" type="button" role="tab" aria-controls="pills-comments" aria-selected="false">Comments (50)</button>
            </li>-->
        </ul>
        
    </div>
</div>

</section>
<div class="product-details mt-32 padding-b-120">
    <div class="container container-two">
        <div class="row gy-4">
            <div class="col-lg-12">
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-product-details" role="tabpanel" aria-labelledby="pills-product-details-tab" tabindex="0">
                        <!-- Product Details Content Start -->
<div class="product-details">
    <div class="product-details__thumb">
    <div id="projectCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <!-- Main Picture -->
        <div class="carousel-item active">
            <img src="{{ asset('projects/projectImages/' . $project->main_picture) }}" class="d-block w-100" alt="Main Image">
        </div>
        
        <!-- Additional Pictures -->
        @foreach ($project->pictures as $picture)
            <div class="carousel-item">
                <img src="{{ asset('projects/projectImages/' . $picture) }}" class="d-block w-100" alt="Project Image">
            </div>
        @endforeach
    </div>

    <!-- Carousel Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#projectCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true" style="background-color: black;"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#projectCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true" style="background-color: black;"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>
    </div>
    <div class="product-details__buttons flx-align justify-content-center gap-3">
    @if ($project->deploy_link)
    <a href="{{ $project->deploy_link }}" target="_blank" class="btn btn-main d-inline-flex align-items-center gap-2 pill px-sm-5 justify-content-center">
        Live Preview 
        <img src="assets/images/icons/eye-outline.svg" alt=""> 
    </a>
@endif
@if ($project->file_path)
    <a href="{{ route('project.file.download', $project->file_path) }}"" 
       class="btn btn-main d-inline-flex align-items-center gap-2 pill px-sm-5 justify-content-center" 
       download>
        Download Project
        <img src="assets/images/icons/eye-outline.svg" alt=""> 
    </a>
@endif
    </div>

    <p class="product-details__desc">{{$project->description}}</p>

    <div class="product-details__item">
        <h5 class="product-details__title mb-3">Template Features</h5>
        <ul class="product-list">
        @php
        $features = json_decode($project->template_features, true); // Decode the JSON string to an array
    @endphp
    @foreach (json_decode($project->template_features) as $feature)
        <li class="product-list__item">{{ $feature }}</li>
    @endforeach

        </ul>
    </div>
    <div class="product-details__item">
        <h5 class="product-details__title mb-3">Resources</h5>
        <ul class="product-list">

    @foreach ($project->resources as $resource)
        <li class="product-list__item">{{ $resource }}</li>
    @endforeach
</ul>

    </div>
    <div class="product-details__item">
        <h5 class="product-details__title mb-3">Skills & Techniques</h5>
        <ul class="product-list">
        @foreach ($project->skills_and_techniques as $skill)
        <li class="product-list__item">{{ $skill }}</li>
    @endforeach
        </ul>
    </div>
    <div class="product-details__item">
    @auth
    @if (!\App\Models\Rating::where('user_Id', auth()->id())->where('project_Id', $project->projectId)->exists())
    
    <form action="{{ route('projects.rate', $project->projectId) }}" method="POST">
        @csrf
        <label for="rating">Rate this project:</label>
        <select name="rating" id="rating" required>
            <option value="5">⭐⭐⭐⭐⭐</option>
            <option value="4">⭐⭐⭐⭐</option>
            <option value="3">⭐⭐⭐</option>
            <option value="2">⭐⭐</option>
            <option value="1">⭐</option>
        </select>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
    @endif
@endauth
<hr>
<h3>Comments</h3>
<hr>
<div>
    @auth
    <!-- Add New Comment Form -->
    <form action="{{ route('comments.store') }}" method="POST">
        @csrf
        <input type="hidden" name="project_id" value="{{ $project->projectId }}" >
        <textarea name="comment" placeholder="Write a comment..." required style="width: 80%;"></textarea>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
    @endauth
</div>

<!-- Display Existing Comments -->
@if($comments->isNotEmpty())
    @foreach($comments as $comment)
        <div style="border-bottom: 1px solid #ddd; padding: 10px;">
            <img src="{{ asset('profile_pictures/' . $comment->user->image) }}" alt="User Image" width="40" height="40" style="border-radius: 50%;">
            <strong>{{ $comment->user->name }}</strong>
            <p>{{ $comment->comment }}</p>
            <small>{{ $comment->created_at->diffForHumans() }}</small>
            @auth
            @if(auth()->user()->userId === $comment->user->userId || auth()->user()->role === 'main_admin' || auth()->user()->role === 'admin' || auth()->user()->userId === $project->userId)
                <form action="{{ route('comments.destroy', $comment->commentId) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: none; border: none; color: red; cursor: pointer;">
                        🗑️ <!-- Red bin icon -->
                    </button>
                </form>
            @endif
            @endauth
        </div>
    @endforeach
@else
    <p>No comments available.</p> <!-- Optional message when no comments are present -->
@endif


    </div>

</div>
<!-- Product Details Content End -->
                    </div>
                    
                        
    <!-- Comment Start 
    <div class="comment mt-64 mb-64">
        <h5 class="mb-32">2 Comments</h5>
        <ul class="comment-list">
            <li class="comment-list__item d-flex align-items-start gap-sm-4 gap-3">
                <div class="comment-list__thumb flex-shrink-0">
                    <img src="assets/images/thumbs/comment1.png" class="cover-img" alt="">
                </div>
                <div class="comment-list__content">
                    <div class="flx-between gap-2 align-items-start">
                        <div>
                            <h6 class="comment-list__name font-18 mb-sm-2 mb-1">Jenny Wilson</h6>
                            <span class="comment-list__date font-14">Jan 21, 2024 at 11:25 pm</span>
                        </div>
                        <a class="comment-list__reply fw-500 flx-align gap-2 hover-text-decoration-underline" href="#comment-box"> 
                            Reply 
                            <span class="icon"><img src="assets/images/icons/reply-icon.svg" alt=""></span>
                        </a>
                    </div>
                    <p class="comment-list__desc mt-3">Lorem ipsum dolor sit amet consectetur. Nec nunc pellentesque massa pretium. Quam sapien nec venenatis vivamus sed cras faucibus mi viverra. Quam faucibus morbi cras vitae neque. Necnunc pellentesque massa pretium.</p>
                </div>
            </li>
            <li>
                <ul class="comment-list comment-list--two">
                    <li class="comment-list__item d-flex align-items-start gap-sm-4 gap-3">
                        <div class="comment-list__thumb flex-shrink-0">
                            <img src="assets/images/thumbs/comment2.png" class="cover-img" alt="">
                        </div>
                        <div class="comment-list__content">
                            <div class="flx-between gap-2 align-items-start">
                                <div>
                                    <h6 class="comment-list__name font-18 mb-sm-2 mb-1">Courtney Henry</h6>
                                    <span class="comment-list__date font-14">Jan 21, 2024 at 11:25 pm</span>
                                </div>
                                <a class="comment-list__reply fw-500 flx-align gap-2 hover-text-decoration-underline" href="#comment-box"> 
                                    Reply 
                                    <span class="icon"><img src="assets/images/icons/reply-icon.svg" alt=""></span>
                                </a>
                            </div>
                            <p class="comment-list__desc mt-3">Lorem ipsum dolor sit amet consectetur. Nec nunc pellentesque massa pretium. Quam sapien nec venenatis vivamus sed cras faucibus.</p>
                        </div>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
     -->


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<x-home.prefooter/>
</x-layout>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>