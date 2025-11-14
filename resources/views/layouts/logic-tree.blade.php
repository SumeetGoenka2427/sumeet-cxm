@php
    // default level = 1 if not passed
    $level = isset($level) ? $level : 1;
@endphp

<ul class="ps-3 level-{{ $level }} {{ $level > 1 ? 'hidden' : '' }}">
    @foreach ($logics as $logic)
        <li class="list-unstyled mb-2">
            <div class="cardBox option-card p-3" onclick="toggleChildren(this)">
                <div><strong>When:</strong> {{ $logic->option->option ?? $logic->trigger_option }}</div>
                <div><strong>Next:</strong> {{ $logic->nextQuestion->question ?? 'End of flow' }}</div>

                @if ($logic->is_required)
                    <span class="badge bg-success mt-1">Required</span>
                @else
                    <span class="badge bg-secondary mt-1">Optional</span>
                @endif
            </div>

            @php
                $childLogics = $questionIndex->where('question_id', $logic->next_question_id);
            @endphp
            @if ($childLogics->count() > 0)
                @include('layouts.logic-tree', [
                    'logics' => $childLogics,
                    'questionIndex' => $questionIndex,
                    'level' => $level + 1,
                ])
            @endif
        </li>
    @endforeach
</ul>
