@extends('layouts.app')
@section('content')
<h2>Q&A</h2>
<a href="{{ route('qas.create') }}">Ask a question</a>
<ul>
    @foreach($qas as $q)
        <li>
            <strong>Q:</strong> {{ $q->question }} <br/>
            <strong>A:</strong> {{ $q->answer ?? 'Not answered yet' }}
            @if(auth()->user()->role == 'imam' && $q->status != 'answered')
                <form method="POST" action="{{ route('qas.answer',$q->id) }}">
                    @csrf
                    <textarea name="answer"></textarea>
                    <button>Answer</button>
                </form>
            @endif
        </li>
    @endforeach
</ul>
{{ $qas->links() }}
@endsection
