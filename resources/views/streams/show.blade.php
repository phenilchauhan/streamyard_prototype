<h1>{{$stream->title}}</h1>

@if($stream->type=='live')
    <video id="localVideo" autoplay muted playsinline></video>
@endif

@if($stream->type=='pre-recorded')
    <video src="{{ asset('storage/' . $stream->video_path) }}" controls autoplay></video>
@endif

<script>
navigator.mediaDevices.getUserMedia({ video: true, audio: true })
.then(stream => {
    document.getElementById('localVideo').srcObject = stream;
})
.catch(console.error);
</script>
