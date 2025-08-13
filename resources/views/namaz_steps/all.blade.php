<h3>Namaz Steps - {{ ucfirst($gender) }}</h3>

@php
    $steps = [
        'Fajr' => [
            'total' => 4,
            'Farz' => 2,
            'Sunnat' => 2,
            'steps' => [
                'Make intention for 2 Sunnat',
                'Recite Surah Al-Fatiha and another Surah',
                'Perform Ruku and Sujood',
                'Complete 2 Rakats Sunnat',
                'Repeat same steps for 2 Rakats Farz'
            ]
        ],
        'Dhuhr' => [
            'total' => 12,
            'Farz' => 4,
            'Sunnat' => 6,
            'Nafl' => 2,
            'steps' => [
                '4 Rakats Sunnat (before Farz)',
                '4 Rakats Farz',
                '2 Rakats Sunnat (after Farz)',
                '2 Rakats Nafl (optional)'
            ]
        ],
        'Asr' => [
            'total' => 8,
            'Farz' => 4,
            'Sunnat' => 4,
            'steps' => [
                '4 Rakats Sunnat (optional)',
                '4 Rakats Farz'
            ]
        ],
        'Maghrib' => [
            'total' => 7,
            'Farz' => 3,
            'Sunnat' => 2,
            'Nafl' => 2,
            'steps' => [
                '3 Rakats Farz',
                '2 Rakats Sunnat',
                '2 Rakats Nafl (optional)'
            ]
        ],
        'Isha' => [
            'total' => 17,
            'Farz' => 4,
            'Sunnat' => 6,
            'Nafl' => 4,
            'Witr' => 3,
            'steps' => [
                '4 Rakats Sunnat (before Farz)',
                '4 Rakats Farz',
                '2 Rakats Sunnat (after Farz)',
                '2 Rakats Nafl',
                '3 Rakats Witr',
                '2 Rakats Nafl (optional)'
            ]
        ]
    ];
@endphp

@foreach($steps as $prayer => $data)
    <div class="card mb-3">
        <div class="card-header bg-info text-white">
            <strong>{{ $prayer }}</strong> — Total Rakats: {{ $data['total'] }}
        </div>
        <div class="card-body">
            <ul>
                @foreach($data as $type => $value)
                    @if(is_numeric($value) && $type !== 'total')
                        <li>{{ $type }}: {{ $value }}</li>
                    @endif
                @endforeach
            </ul>
            <h5>Steps for {{ ucfirst($gender) }}</h5>
            <ol>
                @foreach($data['steps'] as $step)
                    <li>{{ $step }}{{ $gender == 'female' ? ' (with modest posture)' : '' }}</li>
                @endforeach
            </ol>
        </div>
    </div>
@endforeach
