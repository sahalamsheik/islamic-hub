@extends('layouts.app')
@section('content')
<h2>Masjid List</h2>
@auth
    @if(auth()->user()->role == 'imam' || auth()->user()->role == 'admin')
        <a href="{{ route('masjids.create') }}">Add Masjid</a>
    @endif
@endauth
<ul>
@foreach($masjids as $m)
    <li>
        <strong>{{ $m->name }}</strong> - {{ $m->address }} <br/>
        {{ $m->contact_number }} 
    </li>
@endforeach
</ul>
{{ $masjids->links() }}
@endsection
