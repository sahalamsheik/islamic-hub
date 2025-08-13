@extends('layouts.app')
@section('content')
<h2>Notices</h2>
@auth
    @if(in_array(auth()->user()->role, ['imam','admin'])) <a href="{{ route('notices.create') }}">Post Notice</a> @endif
@endauth
<ul>
    @foreach($notices as $n)
        <li><strong>{{ $n->title }}</strong> ({{ $n->country ?? 'All' }})<br/>{{ $n->body }}</li>
    @endforeach
</ul>
{{ $notices->links() }}
@endsection
