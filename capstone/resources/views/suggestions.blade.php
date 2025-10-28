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
                    <h2>Help us to improve the webiste by sharing your bright thoughts!</h2>
                    <p>Don't be shy :)</p>
                    <p>The message will be sent to the admins</p>
                </div>
                <form class="form" action="{{route('send.message')}}" method="POST">
                    @csrf
                    <textarea name="message" id="input-message" placeholder="Message" required style="margin: 20px;"></textarea>
                    <button class="send-message" style="margin-left:20px">Send Message</button>
                </form>
            </div>
        </div>
    </section>
</x-layout>