
<x-layout>
    <x-home.starterPage/>



    <x-home.category-card>
    @foreach($categories as $category)
    <div class="card1 swiper-slide">
        <div class="image-content">
            <span class="overlay"></span>
            <div class="image-card">
                <img  class="card-image" src="category_images/{{ $category->image }}">
            </div>
        </div>
        <div class="card-content">
            <p class="priv-course">Category</p>
            <h2 class="title1">{{ $category->name }}</h2>
            <button class="card-button"><a href="/projects-page" style="text-decoration: none; color: black;">View More</a></button>
        </div>
        </div>
        @endforeach
    </x-home.category-card>
    
    <x-home.content3/>

    <x-home.user-say>
        @foreach ($feedbacks as $feedback)
        
            <div class="col-xs-12 col-sm-6 col-md-6">
                <div class="testimonial-panel">
                    <div class="testimonial--meta-img">
                        <img src="profile_pictures/{{ $feedback->user->image }}" alt="author image">
                    </div>
                    <div class="testimonial--body">
                        <div class="testimonial--content">
                            <p>{{$feedback->feedback}}</p>
                        </div>
                        <div class="testimonial--meta">
                            <h4>{{$feedback->user->name}}</h4>
                         </div>
                    </div>
                </div>
            </div>
            @endforeach
    </x-home.user-say>
    <x-home.content4/>
    <x-home.prefooter/>
</x-layout>