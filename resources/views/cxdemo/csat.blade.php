@extends('cxdemo.layout')

@section('content')
    @php
        $options = [
            'Very Difficult' => 'img1.png',
            'Difficult' => 'img4.png',
            'Neutral' => 'img8.png',
            'Easy' => 'img9.png',
            'Very Easy' => 'img10.png',
        ];
    @endphp

    @php
        $emojiClasses = [
            'Very Difficult' => 'sademoji',
            'Difficult' => 'sademoji',
            'Neutral' => 'nuturalemoji',
            'Easy' => 'happyemoji',
            'Very Easy' => 'happyemoji',
        ];
    @endphp
    <form method="POST" action="{{ route('survey.q3.store', $id) }}">
        @csrf

        <div class="p-2">
            <h3>Q3. Overall how easy was it to understand the product/service during the demo?</h3>

            <ul class="ratingList rating5">
                @foreach ($options as $label => $img)
                    <li class="countNumber {{ $emojiClasses[$label] ?? '' }}">
                        <input type="radio" name="q3_ease" value="{{ $label }}" id="ease{{ $loop->index }}" required>

                        <label for="ease{{ $loop->index }}">
                            <img src="{{ asset('cx-demo/images/' . $img) }}" width="36">
                            <b>{{ $label }}</b>
                        </label>
                    </li>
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
        let submitted = false;

        document.querySelectorAll('input[name="q3_ease"]').forEach((radio) => {
            radio.addEventListener('change', function() {
                if (submitted) return;

                submitted = true;
                this.form.submit();
            });
        });
    </script>
@endsection
