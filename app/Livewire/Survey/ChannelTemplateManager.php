<?php

namespace App\Livewire\Survey;

use App\Models\ChannelSetting;
use Livewire\Component;
use App\Models\MetadataField;
use App\Models\ChannelTemplate;
use App\Models\Survey;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ChannelTemplateManager extends Component
{
    public $channel_type = 'sms';
    public $showForm = false;
    public $survey_id;
    public $provider;
    public $link;
    public $surveys = [];
    public $template_name;
    public $external_template_id;
    public $message = '{$link}';
    public $variables = [];
    public $variableMapping = [];
    public $metadataFields = [];
    public $templates = [];
    public $editId = null;
    public $smsProviders = [];
    public $emailProviders = [];

    public function mount()
    {
        $this->smsProviders = [
            'smsmenow' => 'SMSMeNow',
            'twilio' => 'Twilio',
            'msg91' => 'MSG91',
        ];

        $this->emailProviders = [
            'ses' => 'Amazon SES',
        ];

        $this->loadTemplates();
        // $this->testSes();

        $this->surveys = Survey::where('client_id', auth()->id())
            ->pluck('name', 'id')
            ->toArray();
    }

    public function loadTemplates()
    {
        $this->templates = ChannelTemplate::with('survey')
            // ->where('channel_type', $this->channel_type)
            ->latest()
            ->get();
    }

    public function updatedChannelType()
    {
        $this->resetForm();
        $this->loadTemplates();
        $this->provider = null;
    }

    public function surveyChanged()
    {
        $this->loadMetadataFields();
        $this->reset(['message', 'variables', 'variableMapping']);
    }

    public function editChanged()
    {
        $this->loadMetadataFields();
    }

    public function updated($property, $value)
    {
        if (str_starts_with($property, 'variableMapping.') && str_ends_with($property, '.type')) {

            $parts = explode('.', $property);
            $safeKey = $parts[1];

            $this->variableMapping[$safeKey]['value'] = '';

            if ($value === 'meta' && empty($this->metadataFields)) {
                $this->loadMetadataFields();
            }
        }
    }

    public function loadMetadataFields()
    {
        $meta = MetadataField::where('survey_id', $this->survey_id)->first();

        if ($meta) {
            $this->metadataFields = collect($meta)
                ->filter(
                    fn($v, $k) =>
                    $v && !in_array($k, ['id', 'survey_id', 'created_at', 'updated_at'])
                )
                ->values()
                ->toArray();
        } else {
            $this->metadataFields = [];
        }
    }

    public function updatedMessage($value)
    {
        $linkRemoved = !str_contains($value, '{$link}');

        $clean = str_replace('{$link}', '', $value);

        preg_match_all('/\{(.*?)\}/', $clean, $matches);

        $rawVars = array_unique($matches[1] ?? []);

        $newVars = [];
        $newMapping = [];

        foreach ($rawVars as $var) {

            if ($var === '$link') {
                continue;
            }

            $safeKey = preg_replace('/[^a-zA-Z0-9_]/', '_', $var);

            $newVars[] = $var;

            $newMapping[$safeKey] = $this->variableMapping[$safeKey] ?? [
                'original' => $var,
                'type' => '',
                'value' => ''
            ];
        }

        if ($linkRemoved) {
            $this->js("toastr.error('{link} cannot be removed')");
        }

        // ✅ Restore {$link}
        $this->message = str_contains($value, '{$link}')
            ? $value
            : trim($clean) . ' {$link}';

        $this->variables = $newVars;
        $this->variableMapping = $newMapping;
    }

    public function save()
    {
        try {
            $cleanMessage = str_replace('{$link}', '', $this->message);

            $finalMessage = trim($cleanMessage) . ' {$link}';

            $mapping = $this->variableMapping ?? [];

            $mapping['link'] = [
                'original' => '$link',
                'type' => 'dynamic',
                'value' => 'survey_link'
            ];

            $data = [
                'user_id' => auth()->id(),
                'survey_id' => $this->survey_id,
                'channel_type' => $this->channel_type,
                'template_name' => $this->template_name,
                'external_template_id' => $this->external_template_id,
                'message' => $finalMessage,
                'variables' => !empty($mapping) ? json_encode($mapping) : null,
                'provider' => $this->provider,
            ];

            if ($this->editId) {
                ChannelTemplate::find($this->editId)?->update($data);
                $msg = 'Template updated successfully';
            } else {
                ChannelTemplate::create($data);
                $msg = 'Template created successfully';
            }

            $this->resetForm();
            $this->loadTemplates();

            $this->js("toastr.success('{$msg}')");
        } catch (\Throwable $e) {
            $this->js("toastr.error('Something went wrong')");
        }
    }

    public function edit($id)
    {
        $template = ChannelTemplate::findOrFail($id);

        $this->editId = $id;
        $this->channel_type = $template->channel_type;
        $this->survey_id = $template->survey_id;
        $this->template_name = $template->template_name;
        $this->external_template_id = $template->external_template_id;
        $this->message = $template->message;

        $this->variableMapping = json_decode($template->variables, true) ?? [];
        preg_match_all('/{(.*?)}/', $this->message, $matches);
        $this->variables = $matches[1] ?? [];

        $this->editChanged();
    }

    public function delete($id)
    {
        ChannelTemplate::find($id)?->delete();

        $this->loadTemplates();

        $msg = 'Template deleted successfully';
        $this->js("toastr.success('{$msg}')");
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->survey_id = '';
        $this->template_name = '';
        $this->external_template_id = '';
        $this->message = '{$link}';
        $this->variableMapping = [];
    }

    public function testSes()
    {
        try {
            $templateId = 2;

            $setting = ChannelSetting::where('user_id', auth()->id())->first();

            if (!$setting || empty($setting->email)) {
                throw new \Exception('Email settings not configured');
            }

            $email = $setting->email;
            $credentials = $email['credentials'] ?? [];

            config([
                'mail.default' => 'ses',
                'services.ses' => [
                    'key' => $credentials['access_key'] ?? null,
                    'secret' => $credentials['secret_key'] ?? null,
                    'region' => $email['region'] ?? 'ap-south-1',
                ],
                'mail.from.address' => $email['from_email'] ?? null,
                'mail.from.name' => $email['from_name'] ?? 'Test',
            ]);

            $template = ChannelTemplate::findOrFail($templateId);

            $body = $template->message;

            Mail::html($body, function ($message) {
                $message->to('sumeet.goenka@qdegrees.org')
                    ->subject('SES Test Email');
            });

            $this->js("toastr.success('SES template email sent successfully')");
        } catch (\Throwable $e) {
            Log::error('SES Test Failed: ' . $e->getMessage());
            $this->js("toastr.error('SES failed: " . addslashes($e->getMessage()) . "')");
        }
    }

    public function render()
    {
        return view('livewire.survey.channel-template-manager');
    }
}
