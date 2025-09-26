<h1>All Streams</h1>
<a href="/stream/create">Create Live Stream</a>
<ul>
@foreach($streams as $stream)
    <li><a href="/stream/{{$stream->id}}">{{$stream->title}}</a> ({{$stream->status}})</li>
@endforeach
</ul>
