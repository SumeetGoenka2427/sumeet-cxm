@extends('cxdemo.layout')

@section('content')
    <form method="POST" action="{{ route('survey.q4.store', $id) }}">
        @csrf

        <div class="p-2">
            <h3>Q4. Any suggestions or recommendations that you would like us to work upon?</h3>

            <textarea name="q4_text" class="form-control" rows="4" placeholder="Type your suggestions here..."></textarea>
        </div>

        <div class="text-center mt-5 py-3 px-2 nextButton">
            <button class="btn btn-primary w-100">
                Next <i class="bi bi-arrow-right"></i>
            </button>
        </div>
    </form>
@endsection
