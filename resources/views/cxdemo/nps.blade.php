@extends('cxdemo.layout')

@section('content')
    @php
        $ratings = [
            0 => ['img' => 'img1.png', 'class' => 'sademoji'],
            1 => ['img' => 'img1.png', 'class' => 'sademoji'],
            2 => ['img' => 'img1.png', 'class' => 'sademoji'],
            3 => ['img' => 'img1.png', 'class' => 'sademoji'],
            4 => ['img' => 'img4.png', 'class' => 'sademoji'],
            5 => ['img' => 'img4.png', 'class' => 'sademoji'],
            6 => ['img' => 'img4.png', 'class' => 'sademoji'],
            7 => ['img' => 'img8.png', 'class' => 'nuturalemoji'],
            8 => ['img' => 'img8.png', 'class' => 'nuturalemoji'],
            9 => ['img' => 'img9.png', 'class' => 'happyemoji'],
            10 => ['img' => 'img10.png', 'class' => 'happyemoji'],
        ];
    @endphp

    <form method="POST" action="{{ route('survey.q1.store', $id) }}">
        @csrf

        <div class="p-2">
            <h3>
                Q1. Based on your recent interaction with us, how likely are you to recommend
                QDegrees Services to your friends & colleagues (0–10)?
            </h3>

            <ul class="ratingList justify-content-center pt-3 ">
                {{-- 0 – 6 --}}
                @foreach ($ratings as $score => $data)
                    @if ($score <= 6)
                        <li class="countNumber {{ $data['class'] }}">
                            <input type="radio" name="nps" value="{{ $score }}" id="rate{{ $score }}"
                                required>
                            <label for="rate{{ $score }}">
                                <img src="{{ asset('cx-demo/images/' . $data['img']) }}" width="36">
                                <b>{{ $score }}</b>
                            </label>
                        </li>
                    @endif
                @endforeach
            </ul>

            <ul class="ratingList justify-content-center pt-2 ">
                {{-- 7 – 10 --}}
                @foreach ($ratings as $score => $data)
                    @if ($score >= 7)
                        <li class="countNumber {{ $data['class'] }}">
                            <input type="radio" name="nps" value="{{ $score }}" id="rate{{ $score }}"
                                required>
                            <label for="rate{{ $score }}">
                                <img src="{{ asset('cx-demo/images/' . $data['img']) }}" width="36">
                                <b>{{ $score }}</b>
                            </label>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>

        {{-- <div class="text-center mt-5 py-3 px-2 nextButton">
            <button class="btn btn-primary w-100">
                Next <i class="bi bi-arrow-right"></i>
            </button>
        </div> --}}
    </form>

    <script>
        document.querySelectorAll('input[name="nps"]').forEach((radio) => {
            radio.addEventListener('change', function() {
                this.form.submit();
            });
        });
    </script>
@endsection
