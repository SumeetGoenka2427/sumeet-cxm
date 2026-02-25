@extends('cxdemo.layout')

@section('content')
    <form method="POST" action="{{ route('survey.q1.improve', $id) }}">
        @csrf

        <h3 class="p-2">Q1.2 Where would you like to see improvement in?</h3>

        @php
            $options = [
                'Features did not meet expectations',
                'Difficult to use / navigate',
                'Presentation was unclear',
                'Support / explanation was insufficient',
            ];
        @endphp

        <div class="customRadioSwitch p-2">
            @foreach ($options as $i => $text)
                <span class="d-block mb-2">
                    <input type="radio" name="q1_improve" value="{{ $text }}" id="imp{{ $i }}" required>
                    <label for="imp{{ $i }}">{{ $text }}</label>
                </span>
            @endforeach
        </div>

        {{-- <button class="btn btn-primary mt-4 w-100">Next</button> --}}
        {{-- <div class="text-center mt-5 py-3 px-2 nextButton">
            <button class="btn btn-primary w-100">
                Next <i class="bi bi-arrow-right"></i>
            </button>
        </div> --}}
    </form>

    <script>
        document.querySelectorAll('input[name="q1_improve"]').forEach((radio) => {
            radio.addEventListener('change', function() {
                // submit first
                this.form.submit();

                // then disable (after submit is triggered)
                document
                    .querySelectorAll('input[name="q1_improve"]')
                    .forEach(r => r.disabled = true);
            });
        });
    </script>
@endsection
