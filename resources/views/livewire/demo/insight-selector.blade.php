<div>
    <div class="mb-2 fs-6 fw-semibold">
        Select Insight:
    </div>
    <style>
        .manageFont span {
            font-size: 14px;
            font-weight: 500;
            display: block;
        }

        .manageFont a {
            font-size: 14px;
            font-weight: 500;
            display: block;
            text-decoration: none;
            color: #007bff;
            padding: 10px;
            background: aliceblue;
            border-radius: 4px;
        }
    </style>
    <div class=""style="max-height: 160px; overflow-y: auto;padding-right: 10px;">
        <div class="mb-4 text-sm manageFont">
            @foreach ($questions as $index => $question)
                <div class="mb-1">
                    <a href="#" wire:click.prevent="generateInsight('{{ $question }}')"
                        onclick="scrollToAnswer()" class="text-blue-600 hover:underline">
                        {{ $question }}
                    </a>
                </div>
            @endforeach
        </div>
        <div wire:loading wire:target="generateInsight" class="text-sm text-gray-500 mb-3">
            Generating insight... please wait.
        </div>

        @if ($selectedQuestion && $answer)
            <div id="answerSection" class="mt-4 text-sm manageFont">
                <span class="mb-2 text-gray-700">{{ $selectedQuestion }}</span>

                @if (is_array($answer))
                    @foreach ($answer as $key => $value)
                        @if (is_array($value) || is_object($value))
                            <div class="mb-2">
                                <div class="text-gray-600">{{ $key }}</div>
                                <pre class="bg-gray-100 p-2 rounded text-xs">{{ json_encode($value, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        @else
                            <div class="mb-2">
                                <span class="text-gray-600">{{ $key }}: <b class="fw-semibold">
                                        {{ $value }}</b></span>
                            </div>
                        @endif
                    @endforeach
                @else
                    <div class="mb-2">
                        <pre class="bg-gray-100 p-2 rounded text-xs">{{ json_encode($answer, JSON_PRETTY_PRINT) }}</pre>
                    </div>
                @endif
            </div>
        @endif
    </div>
    <script>
        function scrollToAnswer() {
            // Delay scrolling to allow Livewire to update the DOM
            setTimeout(() => {
                const answerSection = document.getElementById('answerSection');
                if (answerSection) {
                    answerSection.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            }, 200); // wait 1 second for Livewire to render the answer
        }
    </script>


</div>
