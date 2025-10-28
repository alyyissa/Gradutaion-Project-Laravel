@foreach ($projects as $project)
<div class="col-xl-4 col-sm-6">
    <div class="product-item section-bg">
        <div class="product-item__thumb d-flex">
            <a href="product-details.html" class="link w-100">
                <img src="assets/images/thumbs/product-img1.png" alt="" class="cover-img"> 
            </a>
            <button type="button" class="product-item__wishlist"><i class="fas fa-heart"></i></button>
        </div>
        <div class="product-item__content">
            <h6 class="product-item__title">
                <a href="product-details.html" class="link">{{ $project->title }}</a>
            </h6>
            <div class="product-item__info flx-between gap-2">
                <span class="product-item__author">
                    by
                    <a class="link hover-text-decoration-underline"> 
                        {{ $project->user->name }} 
                        @if ($project->partner_name)
                            and {{ $project->partner_name }}
                        @endif
                    </a>
                </span>
            </div>
            <div class="product-item__bottom flx-between gap-2">
                <a href="product-details.html" class="btn btn-outline-light btn-sm pill">Show Project</a>
            </div>
        </div>
    </div>
</div>
@endforeach

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $projects->links() }} 
</div>
