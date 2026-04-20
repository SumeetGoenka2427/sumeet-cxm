<?php

namespace App\Livewire\Survey;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\ChannelSetting;


class ChannelSettings extends Component
{
    // Active tab
    public $activeTab = 'sms';

    // SMS
    public $sms_provider;
    public $sms_credentials = [];
    public $sender_id;
    public $dlt_entity_id;

    public $smsProviders = [];

    // EMAIL (SES)
    public $email_provider;
    public $email_credentials = [];
    public $from_email;
    public $from_name;
    public $region;

    public $emailProviders = [];

    public function mount()
    {
        // SMS Providers
        $this->smsProviders = [
            'smsmenow' => 'SMSMeNow',
            'twilio' => 'Twilio',
            'msg91' => 'MSG91',
        ];

        // Email Providers
        $this->emailProviders = [
            'ses' => 'Amazon SES',
        ];

        $setting = ChannelSetting::where('user_id', Auth::id())->first();

        if ($setting) {
            $sms = $setting->sms ?? [];
            $email = $setting->email ?? [];

            // SMS
            $this->sms_provider = $sms['provider'] ?? null;
            $this->sms_credentials = $sms['credentials'] ?? [];
            $this->sender_id = $sms['sender_id'] ?? null;
            $this->dlt_entity_id = $sms['dlt_entity_id'] ?? null;

            // EMAIL
            $this->email_provider = $email['provider'] ?? null;
            $this->email_credentials = $email['credentials'] ?? [];
            $this->from_email = $email['from_email'] ?? null;
            $this->from_name = $email['from_name'] ?? null;
            $this->region = $email['region'] ?? null;
        }
    }

    // RESET CREDENTIALS ON CHANGE
    public function updatedSmsProvider()
    {
        $this->sms_credentials = [];
    }

    public function updatedEmailProvider()
    {
        $this->email_credentials = [];
    }

    // SMS DYNAMIC FIELDS
    public function getSmsFields()
    {
        return match ($this->sms_provider) {
            'smsmenow' => ['user', 'api', 'sender'],
            'twilio' => ['account_sid', 'auth_token', 'from_number'],
            'msg91' => ['auth_key'],
            default => [],
        };
    }

    // EMAIL DYNAMIC FIELDS
    public function getEmailFields()
    {
        return match ($this->email_provider) {
            'ses' => ['access_key', 'secret_key'],
            default => [],
        };
    }

    // VALIDATION
    protected function rules()
    {
        return [
            // SMS
            'sms_provider' => 'nullable|string',
            'sms_credentials' => 'nullable|array',
            'sender_id' => 'nullable|max:6',
            'dlt_entity_id' => 'nullable|string',

            // EMAIL
            'email_provider' => 'nullable|string',
            'email_credentials' => 'nullable|array',
            'from_email' => 'nullable|email',
            'from_name' => 'nullable|string',
            'region' => 'nullable|string',
        ];
    }

    public function save()
    {
        try {

            $this->validate();

            // FILTER SMS
            $smsAllowed = $this->getSmsFields();

            $filteredSmsCredentials = collect($this->sms_credentials)
                ->only($smsAllowed)
                ->toArray();

            // FILTER EMAIL
            $emailAllowed = $this->getEmailFields();

            $filteredEmailCredentials = collect($this->email_credentials)
                ->only($emailAllowed)
                ->toArray();

            // SAVE
            ChannelSetting::updateOrCreate(
                ['user_id' => auth()->id()],
                [
                    'sms' => [
                        'provider' => $this->sms_provider,
                        'credentials' => $filteredSmsCredentials,
                        'sender_id' => strtoupper($this->sender_id),
                        'dlt_entity_id' => $this->dlt_entity_id,
                    ],
                    'email' => [
                        'provider' => $this->email_provider,
                        'credentials' => $filteredEmailCredentials,
                        'from_email' => $this->from_email,
                        'from_name' => $this->from_name,
                        'region' => $this->region,
                    ],
                ]
            );

            // SUCCESS MESSAGE
            $message = 'Settings saved successfully';
            $this->js("toastr.success('{$message}')");
        } catch (\Illuminate\Validation\ValidationException $e) {

            // VALIDATION ERROR
            $message = 'Please fix validation errors';

            $this->js("toastr.error('{$message}')");
            throw $e;
        } catch (\Throwable $e) {

            // GENERAL ERROR
            $message = 'Something went wrong. Please try again';

            $this->js("toastr.error('{$message}')");
        }
    }

    // VIEW
    public function render()
    {
        return view('livewire.survey.channel-settings');
    }
}
