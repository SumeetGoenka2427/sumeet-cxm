<div>
    <h2 class="text-2xl font-bold mb-4">Survey List</h2>

    <div class="dashboardMain" style="padding-top:76px">
        <div class="container-fluid">
            <!-- Modal -->
            <!-- Button to trigger modal -->
            <button class="px-4 py-2 rounded-lg shadow-md transition bg-blue-600 text-white" wire:click="openModal">
                Create Survey
            </button>

            <!-- Survey Table -->
            <div class="mt-4">
                <table class="w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border border-gray-300 px-4 py-2 text-left">#</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Survey Name</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Edit</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Preview</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($surveys as $index => $survey)
                            <tr class="hover:bg-gray-100">
                                <td class="border border-gray-300 px-4 py-2">{{ $index + 1 }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $survey->name }}</td>
                                <td class="border border-gray-300 px-4 py-2"><a href="{{ route('create-survey', ['surveyId' => $survey->id]) }}" class="">
                                        Edit Survey
                                    </a></td>
                                <td class="border border-gray-300 px-4 py-2"><a href="{{ route('survey-preview', ['surveyId' => $survey->id]) }}" class="">
                                        Preview Survey
                                    </a></td>

                                <td class="border border-gray-300 px-4 py-2">{{ $survey->created_at->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center border border-gray-300 px-4 py-2">No surveys
                                    available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>



            <!-- Modal -->
            @if ($showModal)
                <div class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50">
                    <div class="bg-white p-6 rounded-lg shadow-lg w-96">
                        <h2 class="text-xl font-semibold mb-4">Create Survey</h2>

                        <input type="text" class="w-full border rounded px-3 py-2" placeholder="Survey Name"
                            wire:model.defer="surveyName">

                        <div class="mt-4 flex justify-end space-x-2">
                            <button class="px-4 py-2 bg-gray-300 rounded-lg" wire:click="closeModal">Cancel</button>
                            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg" wire:click="saveSurvey">
                                Save
                            </button>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
