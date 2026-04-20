<?php

namespace App\Livewire;

use Livewire\Component;
use Joelwmale\LivewireQuill\Traits\HasQuillEditor;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class AlertTemplate extends Component
{
    use WithFileUploads, HasQuillEditor, WithPagination;

    public $showTemplateModal = false;

    public $content = '';
    public $template;
    public $name;
    public $status;
    public $channels = [];
    public $priority;
    public $templateId;
    public $mode = 'create';
    public $search = '';
    public $channelFilter = '';



    public function openCreate()
    {
        $this->resetForm();
        $this->mode = 'create';

        $this->dispatch('openTemplateModal', $this->mode);
    }

    #[On('contentChanged')]
    public function contentChanged($editorId, $content)
    {
        if ($editorId === 'alertTemplateQuill') {
            $this->content = $content;
        }
    }


    public function openEdit($id)
    {
        $this->loadTemplate($id);
        $this->mode = 'edit';
        $this->dispatch('openTemplateModal', $this->mode);
    }

    public function openView($id)
    {
        $this->loadTemplate($id);
        $this->mode = 'view';
        $this->dispatch('openTemplateModal', $this->mode);
    }


    public function loadTemplate($tempId)
    {
        $template = \App\Models\AlertTemplate::findOrFail($tempId);

        $this->templateId = $template->id;

        $this->dispatch('fill-template-modal', $data = [
            'name' => $template->name,
            'priority' => $template->priority,
            'channels' => $template->channels ?? [],
            'content' => $template->content,
            'status' => $template->status,
        ]);
    }


    #[On('save-template-from-js')]
    public function saveTemplateFromJs($data)
    {
        dd($data);
        $this->name = $data['name'];
        $this->priority = $data['priority'];
        $this->channels = $data['channels'];
        $this->content = $data['content'];
        $this->status = $data['status'];

        $this->validate([
            'name' => 'required',
            'content' => 'required',
            'channels' => 'required|array',
            'priority' => 'required',
            'status' => 'required',
        ]);

        \App\Models\AlertTemplate::updateOrCreate(
            ['id' => $this->templateId],
            [
                'name' => $this->name,
                'content' => $this->content, // still coming from quill listener
                'channels' => $this->channels,
                'priority' => $this->priority,
                'status' => $this->status,
            ]
        );

        $this->dispatch('closeTemplateModal');
    }


    public function edit($id)
    {
        $template = \App\Models\AlertTemplate::find($id);

        $this->templateId = $template->id;
        $this->name = $template->name;
        $this->content = $template->content;
        $this->channels = $template->channels;
        $this->priority = $template->priority;
    }

    public function delete($id)
    {
        \App\Models\AlertTemplate::find($id)?->delete();
        $this->loadTemplates();
    }

    public function resetForm()
    {
        $this->reset(['templateId', 'name', 'content', 'channels', 'priority']);
    }
    public function toggleChannel($channel)
    {
        $this->channels = (array) $this->channels;

        if (in_array($channel, $this->channels, true)) {
            $this->channels = array_values(
                array_filter($this->channels, fn($c) => $c !== $channel)
            );
        } else {
            $this->channels[] = $channel;
        }
    }


    public function render()
    {
        $templates = \App\Models\AlertTemplate::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->when($this->channelFilter, function ($query) {
                $query->whereJsonContains('channels', $this->channelFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.alert-template', compact('templates'));
    }
}
