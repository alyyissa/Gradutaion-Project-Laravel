

<div class="col-xl-3 col-lg-4">
                <!-- ===================== Filter Sidebar Start ============================= -->
<div class="filter-sidebar">
    <button type="button" class="filter-sidebar__close p-2 position-absolute end-0 top-0 z-index-1 text-body hover-text-main font-20 d-lg-none d-block"><i class="las la-times"></i></button>
    <div class="filter-sidebar__item">
        <button type="button" class="filter-sidebar__button font-16 text-capitalize fw-500">Category</button>
        <div class="filter-sidebar__content">
            <ul class="filter-sidebar-list">
            <form method="GET" action="{{ route('filter.projects') }}" id="filterForm">
    <!-- View All Option (Radio Button) -->
    <li class="filter-sidebar-list__item">
        <div class="filter-sidebar-list__text">
            <div class="common-check common-radio">
                <input class="form-check-input" type="radio" name="view_all" id="viewAll" value="all"
                       onchange="clearCategorySelection(); document.getElementById('filterForm').submit();"
                       {{ request('view_all') == 'all' ? 'checked' : '' }}>
                <label class="form-check-label" for="viewAll"> View All</label>
            </div>
            <span class="qty">({{$totalProjects}})</span> <!-- Total projects in DB -->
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
                <span class="qty">({{ $category->projects->count() }})</span> 
            </div>
        </li>
    @endforeach
</form>
            </ul>
        </div>
    </div>
    <div class="filter-sidebar__item">
        <button type="button" class="filter-sidebar__button font-16 text-capitalize fw-500">Rating</button>
        <div class="filter-sidebar__content">
            <ul class="filter-sidebar-list">
            @foreach($graduationYears as $year)
        <li class="filter-sidebar-list__item">
            <div class="filter-sidebar-list__text">
                <div class="common-check common-radio">
                    <input class="form-check-input" type="radio" name="date_of_graduation" id="grad_{{ $year }}" value="{{ $year }}">
                    <label class="form-check-label" for="grad_{{ $year }}">{{ $year }}</label>
                </div>
            </div>
        </li>
    @endforeach
            </ul>
        </div>
    </div>
    <div class="filter-sidebar__item">
        <button type="button" class="filter-sidebar__button font-16 text-capitalize fw-500">Submitting date</button>
        <div class="filter-sidebar__content">
            <ul class="filter-sidebar-list">
                <li class="filter-sidebar-list__item">
                    <div class="filter-sidebar-list__text">
                        <div class="common-check common-radio">
                            <input class="form-check-input" type="radio" name="radio" id="anyDate">
                            <label class="form-check-label" for="anyDate"> Newest</label>
                        </div>
                    </div>
                </li>
                <li class="filter-sidebar-list__item">
                    <div class="filter-sidebar-list__text">
                        <div class="common-check common-radio">
                            <input class="form-check-input" type="radio" name="radio" id="anyDate">
                            <label class="form-check-label" for="anyDate"> Latest</label>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- ===================== Filter Sidebar End ============================= -->
            </div>