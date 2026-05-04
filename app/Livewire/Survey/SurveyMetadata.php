<?php

namespace App\Livewire\Survey;

use App\Exports\SurveyMetadataSampleExport;
use Livewire\Component;
use App\Models\MetadataField;
use App\Models\SurveyAccessToken;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class SurveyMetadata extends Component
{
    public $surveyId;
    public $surveyHash;

    public $keyFields = [
        ['key_field_1' => '', 'key_field_2' => ''],
    ];

    public $filterFields = [
        ['filter_1' => '', 'filter_2' => '', 'filter_3' => '', 'filter_4' => '', 'filter_5' => '', 'filter_6' => '', 'filter_7' => '', 'filter_8' => '', 'filter_9' => '', 'filter_10' => ''],
    ];

    public $customFields = [
        ['name' => '', 'validation' => ''],
    ];

    public $remaining = 14;
    public $hasMetadata = false;
    public $viewMode = false;

    public $token_masked = null;
    public $token_plain_once = null;
    public $token_exists = false;

    public function mount($surveyId)
    {
        $this->surveyId = $surveyId;
        $this->surveyHash = base64_encode($surveyId);
        $this->loadSavedData();
    }

    public function loadSavedData()
    {
        $meta = MetadataField::where('survey_id', $this->surveyId)->first();

        $this->hasMetadata = (bool) $meta;

        if ($meta) {

            $this->keyFields = [[
                'key_field_1' => $meta->key_field_1 ?? '',
                'validation_1' => $meta->validation_1 ?? '',
                'key_field_2' => $meta->key_field_2 ?? '',
                'validation_2' => $meta->validation_2 ?? '',
            ]];

            $this->filterFields = [[
                'filter_1' => $meta->filter_1 ?? '',
                'validation_1' => $meta->filter_validation_1 ?? '',

                'filter_2' => $meta->filter_2 ?? '',
                'validation_2' => $meta->filter_validation_2 ?? '',

                'filter_3' => $meta->filter_3 ?? '',
                'validation_3' => $meta->filter_validation_3 ?? '',

                'filter_4' => $meta->filter_4 ?? '',
                'validation_4' => $meta->filter_validation_4 ?? '',

                'filter_5' => $meta->filter_5 ?? '',
                'validation_5' => $meta->filter_validation_5 ?? '',

                'filter_6' => $meta->filter_6 ?? '',
                'validation_6' => $meta->filter_validation_6 ?? '',

                'filter_7' => $meta->filter_7 ?? '',
                'validation_7' => $meta->filter_validation_7 ?? '',

                'filter_8' => $meta->filter_8 ?? '',
                'validation_8' => $meta->filter_validation_8 ?? '',

                'filter_9' => $meta->filter_9 ?? '',
                'validation_9' => $meta->filter_validation_9 ?? '',

                'filter_10' => $meta->filter_10 ?? '',
                'validation_10' => $meta->filter_validation_10 ?? '',
            ]];

            $this->customFields = [];

            foreach (range(1, 15) as $i) {

                $fieldName = $meta->{"meta_$i"} ?? null;
                $validation = $meta->{"meta_validation_$i"} ?? '';

                if ($fieldName) {
                    $this->customFields[] = [
                        'name' => $fieldName,
                        'validation' => $validation,
                    ];
                }
            }

            if (empty($this->customFields)) {
                $this->customFields = [['name' => '', 'validation' => '']];
            }
        } else {
            $this->keyFields = [[
                'key_field_1' => '',
                'validation_1' => '',
                'key_field_2' => '',
                'validation_2' => '',
            ]];

            $this->filterFields = [[
                'filter_1' => '',
                'validation_1' => '',
                'filter_2' => '',
                'validation_2' => '',
                'filter_3' => '',
                'validation_3' => '',
                'filter_4' => '',
                'validation_4' => '',
                'filter_5' => '',
                'validation_5' => '',
                'filter_6' => '',
                'validation_6' => '',
                'filter_7' => '',
                'validation_7' => '',
                'filter_8' => '',
                'validation_8' => '',
                'filter_9' => '',
                'validation_9' => '',
                'filter_10' => '',
                'validation_10' => '',
            ]];

            $this->customFields = [['name' => '', 'validation' => '']];
        }

        $this->remaining = 15 - count($this->customFields);

        $token = SurveyAccessToken::where('survey_id', $this->surveyId)->first();

        $this->token_exists = (bool) $token;
        $this->token_masked = $token->token_masked ?? null;

        $this->viewMode = $this->hasMetadata && $this->token_exists;
    }

    public function editMetaFields()
    {
        if (! $this->token_exists) {
            $this->viewMode = false;
        } else {
            $this->js("toastr.error('Metadata cannot be edited after token generation.')");
        }
    }

    public function addCustomField()
    {
        if (count($this->customFields) < 15) {
            $this->customFields[] = ['name' => '', 'validation' => ''];
            $this->remaining = 15 - count($this->customFields);
        }
    }

    public function saveAll()
    {
        $key1 = $this->keyFields[0]['validation_1'] ?? null;
        $key2 = $this->keyFields[0]['validation_2'] ?? null;

        if (
            !in_array($key1, ['email', 'phone']) &&
            !in_array($key2, ['email', 'phone'])
        ) {
            $this->js("toastr.error('At least one key field must be Email or Phone')");
            return;
        }
        $tokenExists = SurveyAccessToken::where('survey_id', $this->surveyId)->exists();
        if ($tokenExists) {
            $this->js("toastr.error('Metadata is locked and cannot be changed after an access token was generated.')");
            return;
        }

        $metaData = [
            'survey_id'  => $this->surveyId,

            'key_field_1' => $this->keyFields[0]['key_field_1'] ?? '',
            'validation_1' => $this->keyFields[0]['validation_1'] ?? '',

            'key_field_2' => $this->keyFields[0]['key_field_2'] ?? '',
            'validation_2' => $this->keyFields[0]['validation_2'] ?? '',

            'filter_1' => $this->filterFields[0]['filter_1'] ?? '',
            'filter_validation_1' => $this->filterFields[0]['validation_1'] ?? '',

            'filter_2' => $this->filterFields[0]['filter_2'] ?? '',
            'filter_validation_2' => $this->filterFields[0]['validation_2'] ?? '',

            'filter_3' => $this->filterFields[0]['filter_3'] ?? '',
            'filter_validation_3' => $this->filterFields[0]['validation_3'] ?? '',

            'filter_4' => $this->filterFields[0]['filter_4'] ?? '',
            'filter_validation_4' => $this->filterFields[0]['validation_4'] ?? '',

            'filter_5' => $this->filterFields[0]['filter_5'] ?? '',
            'filter_validation_5' => $this->filterFields[0]['validation_5'] ?? '',

            'filter_6' => $this->filterFields[0]['filter_6'] ?? '',
            'filter_validation_6' => $this->filterFields[0]['validation_6'] ?? '',

            'filter_7' => $this->filterFields[0]['filter_7'] ?? '',
            'filter_validation_7' => $this->filterFields[0]['validation_7'] ?? '',

            'filter_8' => $this->filterFields[0]['filter_8'] ?? '',
            'filter_validation_8' => $this->filterFields[0]['validation_8'] ?? '',

            'filter_9' => $this->filterFields[0]['filter_9'] ?? '',
            'filter_validation_9' => $this->filterFields[0]['validation_9'] ?? '',

            'filter_10' => $this->filterFields[0]['filter_10'] ?? '',
            'filter_validation_10' => $this->filterFields[0]['validation_10'] ?? '',
        ];

        foreach (range(1, 15) as $i) {
            $metaData["meta_$i"] = $this->customFields[$i - 1]['name'] ?? null;
            $metaData["meta_validation_$i"] = $this->customFields[$i - 1]['validation'] ?? null;
        }

        MetadataField::updateOrCreate(
            ['survey_id' => $this->surveyId],
            $metaData
        );

        $this->hasMetadata = true;
        $this->viewMode = true;

        $this->createSurveyTables();
        $this->js("toastr.success('Survey metadata saved successfully!')");
    }

    protected function createSurveyTables()
    {
        $this->ensureNrTableExists();
        $this->ensureFilterHierarchyTableExists();
        $this->ensureCustomFieldsTableExists();
    }

    protected function ensureNrTableExists()
    {
        $tableName = "survey_responses_nr_{$this->surveyId}";

        if (!Schema::hasTable($tableName)) {

            Schema::create($tableName, function (Blueprint $table) {

                $table->id();

                if (!empty($this->keyFields[0]['key_field_1']))
                    $table->string('key_1')->nullable();

                if (!empty($this->keyFields[0]['key_field_2']))
                    $table->string('key_2')->nullable();

                for ($i = 1; $i <= 10; $i++) {
                    if (!empty($this->filterFields[0]["filter_$i"])) {
                        $table->integer("f$i")->nullable();
                    }
                }
                $table->boolean('is_triggered')->default(false);
                $table->boolean('is_clicked')->default(false);
                $table->string('tokken')->nullable();

                $table->timestamps();
            });
        }
    }

    protected function ensureFilterHierarchyTableExists()
    {
        $tableName = "filter_hierarchy_{$this->surveyId}";

        if (!Schema::hasTable($tableName)) {

            Schema::create($tableName, function (Blueprint $table) {

                $table->id();

                $table->integer('level');
                $table->string('value');
                $table->unsignedBigInteger('parent_id')->nullable();

                $table->timestamps();
            });
        }
    }

    protected function ensureCustomFieldsTableExists()
    {
        $tableName = "custom_fields_{$this->surveyId}";

        if (!Schema::hasTable($tableName)) {

            Schema::create($tableName, function (Blueprint $table) {

                $table->id();

                $table->unsignedBigInteger('main_record_id');

                foreach ($this->customFields as $index => $field) {

                    if (!empty($field['name'])) {
                        $col = $index + 1;
                        $table->string("cf$col")->nullable();
                    }
                }

                $table->timestamps();
            });
        }
    }
    public function downloadSample()
    {
        return Excel::download(
            new SurveyMetadataSampleExport($this->surveyId),
            'survey_metadata_sample.xlsx'
        );
    }

    public function generateToken()
    {
        $authId = Auth::id();
        $existing = SurveyAccessToken::where('survey_id', $this->surveyId)
            ->where('auth_id', $authId)
            ->first();

        if ($existing) {
            $this->token_masked = $existing->token_masked;
            $this->token_plain_once = null;
            $this->token_exists = true;
            $this->js("toastr.info('Token already exists for this auth.')");
            return;
        }

        $meta = MetadataField::where('survey_id', $this->surveyId)->first();
        if (! $meta) {
            $this->js("toastr.error('Please save metadata first.')");
            return;
        }

        $plain = Str::random(60);
        $hash = hash('sha256', $plain);
        $masked = substr($plain, 0, 6) . '****' . substr($plain, -6);

        SurveyAccessToken::create([
            'survey_id' => $this->surveyId,
            'auth_id' => $authId,
            'token_hash' => $hash,
            'token_masked' => $masked,
        ]);

        $this->token_masked = $masked;
        $this->token_plain_once = $plain;
        $this->token_exists = true;
        $this->viewMode = true;

        $this->js("toastr.success('Access token generated. Save the shown token now — it will NOT be shown again.')");
    }

    public function render()
    {
        return view('livewire.survey.survey-metadata');
    }
}
