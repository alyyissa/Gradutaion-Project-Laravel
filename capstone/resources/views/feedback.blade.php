<style>
    .send-message:hover {
    color: #233062;
}
</style>
<x-layout>
    <link rel="stylesheet" href="{{asset('css/suggesstion.css')}}">
<section id="real">
        <div class="container" style="width:100%">
            <div class="container-content">
                <div class="contnet-text">
                    <h2>Feedback and overview</h2>
                    <p>Share your experience with other users :)</p>
                </div>
                <form class="form" action="{{route('send.feedback')}}" method="POST">
                    @csrf
                    <textarea name="feedback" id="input-message" placeholder="feedback" required style="margin:20px"></textarea>
                    @if(session('success'))
                    <div class="alert alert-success">
                    {{ session('success') }}
                    </div>
                    @endif
                    <button class="send-message" style="margin-left:20px" >Send feedback</button>
                </form>
            </div>
        </div>
    </section>
</x-layout>