@extends('cxdemo.layout')

@section('content')
    <form method="POST" action="{{ route('survey.q1.like', $id) }}">
        @csrf

        <h3 class="p-2">Q1.2 What did you like most about the demo?</h3>

        @php
            $options = ['Excellent Features', 'Ease of use', 'Presentation was good', 'Support/Explanation'];
        @endphp

        <div class="customRadioSwitch p-2">
            @foreach ($options as $i => $text)
                <span class="d-block mb-2">
                    <input type="radio" name="q1_like" value="{{ $text }}" id="like{{ $i }}" required>
                    <label for="like{{ $i }}">{{ $text }}</label>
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
        document.querySelectorAll('input[name="q1_like"]').forEach((radio) => {
            radio.addEventListener('change', function() {
                document
                    .querySelectorAll('input[name="q1_like"]')
                    .forEach(r => r.disabled = true);

                this.form.submit();
            });
        });
    </script>
@endsection
