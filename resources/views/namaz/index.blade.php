@extends('layouts.app')
@section('content')

<h2>Namaz Timings - {{ $country }}</h2>

{{-- Live Time --}}
<div>
    <strong>Current Local Time:</strong>
    <span id="liveTime"></span>
</div>

{{-- Namaz Timings --}}
@if($timing)
    <h3>Today's Timings</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Prayer</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            @foreach($timing->timings_json as $prayer => $time)
                <tr>
                    <td>{{ $prayer }}</td>
                    <td>{{ $time }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No timing data for this country. Use admin to upload or replace with API.</p>
@endif

{{-- Current Prayer --}}
<h3>Current Prayer: {{ $currentPrayer }}</h3>

{{-- Gender Toggle --}}
<div class="mb-3">
    <button onclick="showSteps('male')" class="btn btn-primary">Show Male Steps</button>
    <button onclick="showSteps('female')" class="btn btn-secondary">Show Female Steps</button>
</div>

{{-- Include All Steps --}}
<div id="stepsMale">
    @include('namaz_steps.all', ['gender' => 'male'])
</div>
<div id="stepsFemale" style="display:none;">
    @include('namaz_steps.all', ['gender' => 'female'])
</div>

<script>
function showSteps(gender) {
    document.getElementById('stepsMale').style.display = gender === 'male' ? 'block' : 'none';
    document.getElementById('stepsFemale').style.display = gender === 'female' ? 'block' : 'none';
}

// Live Clock
setInterval(() => {
    const now = new Date().toLocaleTimeString('en-US', { timeZone: 'Asia/Kathmandu' });
    document.getElementById('liveTime').innerText = now;
}, 1000);
</script>

@endsection
