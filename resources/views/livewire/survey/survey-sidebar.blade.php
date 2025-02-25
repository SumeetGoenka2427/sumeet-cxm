<div class="sideBar p-4 bg-gray-100 rounded-lg shadow-md w-64">
    <div class="sideBarMenu">
        <h5 class="dashboard-heading text-lg font-semibold mb-4">Add Question</h5>
        <ul class="dashboard-menu mt-3 space-y-2">
            <li>
                <a href="#" class="" wire:click="addQuestion('nps')">NPS</a>
            </li>
            <li>
                <a href="#" class="" wire:click="addQuestion('mcq')">MCQ</a>
            </li>
            <li>
                <a href="#" class="" wire:click="addQuestion('radio')">Radio</a>
            </li>
            <li>
                <a href="#" class="" wire:click="addQuestion('text')">Text</a>
            </li>
            <li>
                <a href="#" class="" wire:click="addQuestion('rating')">Rating</a>
            </li>
            <li>
                <a href="#" class="" wire:click="addQuestion('input')">Input </a>
            </li>
            <li>
                <a href="#" class="" wire:click="addQuestion('matrix')">Matrix</a>
            </li>
            <li>
                <a href="#" class="" wire:click="addQuestion('file')">File Upload</a>
            </li>
            <li>
                <a href="#" class="" wire:click="addQuestion('datetime')">Date/Time</a>
            </li>

            <livewire:survey.survey-config />
        </ul>
    </div>

</div>
