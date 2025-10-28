<link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">
<link rel="stylesheet" href="{{asset('css/projects/slick.css')}}">
<link rel="stylesheet" href="{{asset('css/projects/magnific-popup.css')}}">
<link rel= "stylesheet" href= "https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css" >
<link rel="stylesheet" href="{{asset('css/projects/project-list.css')}}">

<x-layout>

<section class="all-product padding-y-120">
    <div class="container container-two">
        <div class="row">
        <div class="col-lg-12">
                <div class="filter-tab gap-3 flx-between">
    <button type="button" class="filter-tab__button btn btn-outline-light pill d-flex align-items-center">
        <span class="icon icon-left"><img src="assets/images/icons/filter.svg" alt=""></span>
        <span class="font-18 fw-500">Search</span>
    </button>
    
    <div class="list-grid d-flex align-items-center gap-2">
        <button class="list-grid__button list-button d-sm-flex d-none text-body"><i class="las la-list"></i></button>
        <button class="list-grid__button grid-button d-sm-flex d-none active text-body"><i class="las la-border-all"></i></button>
        <button class="list-grid__button sidebar-btn text-body d-lg-none d-flex"><i class="las la-bars"></i></button>
    </div>
</div>
<form id="searchForm" action="{{ route('filter.projects') }}" method="GET" class="filter-form pb-4">
    <div class="row gy-3">
        <div class="col-sm-12 col-xs-6">
            <div class="flx-between gap-1">
                <label for="search" class="form-label font-16">Search</label>
            </div>
            <div class="position-relative">
                <input type="text" name="search" class="common-input border-gray-five common-input--withLeftIcon" id="search" placeholder="Search by name, skills, resources...">
                <span class="input-icon input-icon--left">
                    <img src="assets/images/icons/search-two.svg" alt="">
                </span>
            </div>
        </div>
    </div>
</form>
            </div>
            

<div class="col-xl-3 col-lg-4">

                <div class="filter-sidebar">
    <button type="button" class="filter-sidebar__close p-2 position-absolute end-0 top-0 z-index-1 text-body hover-text-main font-20 d-lg-none d-block">
        <i class="las la-times"></i>
    </button>
    <p id="searchMessage" style="display: none;"></p>
    <form method="GET" action="{{ route('filter.projects') }}" id="filterForm">

        <!-- Categories Filter -->
        <div class="filter-sidebar__item">
            <button type="button" class="filter-sidebar__button font-16 text-capitalize fw-500">Category</button>
            <div class="filter-sidebar__content">
                <ul class="filter-sidebar-list">
                    <!-- View All Option (Radio Button) -->
                    <li class="filter-sidebar-list__item">
                        <div class="filter-sidebar-list__text">
                            <div class="common-check common-radio">
                                <input class="form-check-input" type="radio" name="view_all" id="viewAll" value="all"
                                    onchange="clearCategorySelection(); document.getElementById('filterForm').submit();"
                                    {{ request('view_all') == 'all' ? 'checked' : '' }}>
                                <label class="form-check-label" for="viewAll"> View All</label>
                            </div>
                            <span class="qty">({{ $totalProjects }})</span> <!-- Total projects in DB -->
                        </div>
                    </li>

                    @foreach ($categories as $category)
                        <li class="filter-sidebar-list__item">
                            <div class="filter-sidebar-list__text">
                                <div class="common-check common-radio">
                                    <input class="form-check-input category-filter" type="checkbox" 
                                        name="categories[]" id="category{{ $category->id }}" 
                                        value="{{ $category->id }}" 
                                        onchange="uncheckViewAll(); document.getElementById('filterForm').submit();"
                                        {{ is_array(request('categories')) && in_array($category->id, request('categories')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="category{{ $category->id }}"> 
                                        {{ $category->name }}
                                    </label>
                                </div>
                                <span class="qty">({{ $category->projects_count }})</span> 
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Graduation Year Filter -->
        <div class="filter-sidebar__item">
    <button type="button" class="filter-sidebar__button font-16 text-capitalize fw-500">Graduation Year</button>
    <div class="filter-sidebar__content">
        <ul class="filter-sidebar-list">
        @foreach($graduationYears as $year)
    <li class="filter-sidebar-list__item">
        <div class="filter-sidebar-list__text">
            <div class="common-check common-checkbox">
                <input class="form-check-input" type="checkbox" style="border-radius: 50%;" 
                       name="date_of_graduation[]" 
                       id="grad_{{ $year }}" 
                       value="{{ $year }}" 
                       onchange="uncheckViewAll(); document.getElementById('filterForm').submit();"
                       {{ is_array(request('date_of_graduation')) && in_array($year, request('date_of_graduation')) ? 'checked' : '' }}>
                <label class="form-check-label" for="grad_{{ $year }}">{{ $year }}</label>
            </div>
            <span class="qty">({{ $projectCounts[$year] ?? 0 }})</span>
        </div>
    </li>
@endforeach
        </ul>
    </div>
</div>


        <!-- Semester Filter -->
        <div class="filter-sidebar__item">
    <button type="button" class="filter-sidebar__button font-16 text-capitalize fw-500">Semester</button>
    <div class="filter-sidebar__content">
        <ul class="filter-sidebar-list">
        @foreach($semesters as $semester)
    <li class="filter-sidebar-list__item">
        <div class="filter-sidebar-list__text">
            <div class="common-check common-checkbox">
                <input class="form-check-input semester-filter" type="checkbox" style="border-radius: 50%;"
                       name="semester[]" 
                       id="sem_{{ $semester }}" 
                       value="{{ $semester }}"
                       onchange="uncheckViewAll(); document.getElementById('filterForm').submit();"
                       {{ is_array(request('semester')) && in_array($semester, request('semester')) ? 'checked' : '' }}>
                <label class="form-check-label" for="sem_{{ $semester }}">{{ ucfirst($semester) }}</label>
            </div>
        </div>
    </li>
@endforeach
        </ul>
    </div>
</div>
    </form>
</div>

            </div>
                
            
            <div class="col-xl-9 col-lg-8">
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-product" role="tabpanel" aria-labelledby="pills-product-tab" tabindex="0">
                        <div class="row gy-4 list-grid-wrapper">
                            
                        @if($projects->isEmpty())
    <div class="col-12 text-center">
        <p class="text-muted">No results found.</p>
    </div>
@else
    @foreach ($projects as $project)
        <div class="col-xl-4 col-sm-6">
            <div class="product-item section-bg">
                <div class="product-item__thumb d-flex">
                    <a href="/project-view/{{$project->projectId}}" class="link w-100">
                        <img src="{{ asset('projects/projectImages/'.$project->main_picture)  }}" alt="lil class="cover-img"> 
                    </a>
                </div>
                <div class="product-item__content">
                    <h6 class="product-item__title">
                        {{$project->title}}
                    </h6>
                    <div class="product-item__info flx-between gap-2">
                        <span class="product-item__author">
                            by
                            <a class="link hover-text-decoration-underline"> {{$project->user->name}} 
                            @if ($project->partner_email && $project->partner)
    and {{ $project->partner->name }}
@endif
                            </a>
                        </span>
                        
                    </div>
                    <div class="product-item__info flx-between gap-2">
                        <span class="product-item__author">
                           Category: {{$project->category->name}}
                        </span>
                        
                    </div>
                    <div class="product-item__bottom flx-between gap-2">
                        <div>
                            <div class="d-flex align-items-center gap-1" >
                                <ul class="star-rating" style="padding-left:0px">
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
        
        <!-- Display the rating count -->
        <span class="star-rating__text text-body"> ({{ $project->rating_count }})</span>
    </span>
</li>
                                </ul>
                            </div>
                        </div>
                        <a href="/project-view/{{$project->projectId}}" class="btn btn-outline-light btn-sm pill">Show Project</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endif

                        <!-- Pagination Start -->
                        <div class="d-flex justify-content-center mt-4">
    {{ $projects->appends(request()->query())->links('pagination::bootstrap-4') }}
</div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</x-layout>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

    $('.list-button').on('click', function () {
    $('body').addClass('list-view'); 
    $(this).addClass('active'); 
    $('.grid-button').removeClass('active'); 
  }); 
  $('.grid-button').on('click', function () {
    $('body').removeClass('list-view'); 
    $('.list-button').removeClass('active'); 
    $(this).addClass('active'); 
  }); 
  $('.sidebar-btn').on('click', function () {
    $('.filter-sidebar').addClass('show'); 
    $('.side-overlay').addClass('show'); 
    $('body').addClass('scroll-hide-sm'); 
  }); 
  $('.filter-sidebar__close, .side-overlay').on('click', function () {
    $('.filter-sidebar').removeClass('show'); 
    $('.side-overlay').removeClass('show'); 
    $('body').removeClass('scroll-hide-sm'); 
  }); 

  $(document).ready(function () {
    $("#search").on("keyup", function () {
        var searchQuery = $(this).val();
        var selectedCategories = [];
        var selectedYears = [];
        var selectedSemesters = [];

        // Get checked category filters
        $(".category-filter:checked").each(function () {
            selectedCategories.push($(this).val());
        });

        // Get checked graduation year filters
        $(".grad-year-filter:checked").each(function () {
            selectedYears.push($(this).val());
        });

        // Get checked semester filters
        $(".semester-filter:checked").each(function () {
            selectedSemesters.push($(this).val());
        });

        $.ajax({
            url: "{{ route('filter.projects') }}",
            type: "GET",
            data: {
                search: searchQuery,
                categories: selectedCategories,
                date_of_graduation: selectedYears,
                semester: selectedSemesters
            },
            success: function (response) {
                $(".body").html(response); // Replace the project list with filtered results
            }
        });
    });
});

function clearCategorySelection() {
        document.querySelectorAll('.category-filter').forEach(checkbox => {
            checkbox.checked = false;
        });
    }

    function uncheckViewAll() {
        
        document.getElementById('viewAll').checked = false;
    }
    
</script>
<script>
      $('.filter-tab__button').on('click', function () {
    $('.filter-form').slideToggle(); 
    $(this).toggleClass('active'); 
  });
  $('.filter-sidebar__button').on('click', function () {
    $(this).toggleClass('active')
    $(this).siblings('.filter-sidebar__content').slideToggle(); 
  }); 
</script>

