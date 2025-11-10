<?php

namespace App\Livewire\Survey;

use App\Models\MasterLanguage;
use Livewire\Component;
use App\Models\Survey;
use App\Models\Question;
use App\Models\SurveyLanguage as ModelsSurveyLanguage;
use App\Models\SurveyQuestionsLanguage;
use Stichoza\GoogleTranslate\GoogleTranslate;
use Illuminate\Support\Facades\DB;

class SurveyLanguage extends Component
{
    public $surveyId;
    public $survey;
    public $questions = [];
    public $selectedLanguages = [];
    public $availableLanguages = [];
    public $translations = [];
    public $loading = false;
    public $newContent = [];
    public $selectedLanguage = null;
    public $preview = false;
    public $previewLanguage = null;
    public $translationVersion = 1;

    protected $listeners = ['refreshSurveyContent' => 'refreshContent'];

    public function mount($surveyId)
    {
        $this->surveyId = $surveyId;
        $this->loadSurveyData();
    }
    public function surveyPreview()
    {
        $this->preview = true;
        $this->previewLanguage =  $this->selectedLanguage;
    }
    public function selectLanguage($code)
    {
        $this->preview = false;
        $this->selectedLanguage = $code;

        if (isset($this->translations[$code])) {
        } else {
        }
    }

    protected function loadSurveyData()
    {
        $this->survey = Survey::findOrFail($this->surveyId);

        $this->questions = Question::with('options')->where('survey_id', $this->surveyId)->get();

        $languages = ModelsSurveyLanguage::where('survey_id', $this->surveyId)->pluck('language_id')->toArray();
        $this->availableLanguages = MasterLanguage::whereIn('id', $languages)->pluck('name', 'code')->toArray();
        $this->selectedLanguages = array_keys($this->availableLanguages);
        $this->selectedLanguage = array_key_first($this->availableLanguages);

        $savedTranslations = SurveyQuestionsLanguage::whereHas('question', function ($query) {
            $query->where('survey_id', $this->surveyId);
        })->get();

        foreach ($savedTranslations as $t) {
            if ($t->option_id) {
                $this->translations[$t->language_code]['options'][$t->option_id] = $t->translated_text;
            } else {
                $this->translations[$t->language_code]['questions'][$t->question_id] = $t->translated_text;
            }
        }

        // Initialize all keys to prevent blank inputs
        foreach ($this->questions as $q) {
            foreach ($this->availableLanguages as $lang => $name) {
                $this->translations[$lang]['questions'][$q->id] = $this->translations[$lang]['questions'][$q->id] ?? '';
                foreach ($q->options as $opt) {
                    $this->translations[$lang]['options'][$opt->id] = $this->translations[$lang]['options'][$opt->id] ?? '';
                }
            }
        }
        $this->newContent = $this->detectNewContent();
    }

    public function translateQuestions()
    {
        if (empty($this->selectedLanguages)) return;

        $this->loading = true;

        foreach ($this->selectedLanguages as $lang) {
            $tr = new GoogleTranslate($lang);

            foreach ($this->questions as $q) {
                $this->translations[$lang]['questions'][$q->id] = $tr->translate($q->question);

                foreach ($q->options as $opt) {
                    $this->translations[$lang]['options'][$opt->id] = $tr->translate($opt->option);
                }
            }

            $this->saveLanguage($lang);
        }

        $this->loading = false;
        $this->loadSurveyData();
    }

    public function saveLanguage($lang)
    {
        if (!isset($this->translations[$lang])) return;

        foreach ($this->questions as $q) {
            SurveyQuestionsLanguage::updateOrCreate(
                [
                    'survey_id' => $this->surveyId,
                    'question_id' => $q->id,
                    'language_code' => $lang,
                    'option_id' => null,
                ],
                [
                    'translated_text' => $this->translations[$lang]['questions'][$q->id] ?? '',
                ]
            );

            foreach ($q->options as $opt) {
                SurveyQuestionsLanguage::updateOrCreate(
                    [
                        'survey_id' => $this->surveyId,
                        'question_id' => $q->id,
                        'option_id' => $opt->id,
                        'language_code' => $lang,
                    ],
                    [
                        'translated_text' => $this->translations[$lang]['options'][$opt->id] ?? '',
                    ]
                );
            }
        }

        $this->js("toastr.success('" . strtoupper($lang) . " translations saved')");
    }

    public function autoTranslateNewOptions()
    {
        $this->loading = true;
        $translatedCount = 0;
        $failedCount = 0;

        if (empty($this->availableLanguages)) {
            $this->js("toastr.warning('No languages configured for this survey.')");
            $this->loading = false;
            return;
        }

        DB::transaction(function () use (&$translatedCount, &$failedCount) {
            foreach (array_keys($this->availableLanguages) as $langCode) {
                try {
                    if (!$this->testGoogleTranslate($langCode)) {
                        $failedCount++;
                        continue;
                    }

                    $tr = new GoogleTranslate($langCode);

                    foreach ($this->questions as $question) {
                        if (!$question || !$question->id) continue;

                        // Question translation
                        $questionTranslation = SurveyQuestionsLanguage::where([
                            'survey_id' => $this->surveyId,
                            'question_id' => $question->id,
                            'language_code' => $langCode,
                            'option_id' => null,
                        ])->first();

                        if (!$questionTranslation && !empty(trim($question->question))) {
                            $translatedText = $tr->translate($question->question);

                            if ($this->validateTranslationData($question->id, null, $langCode, $translatedText)) {
                                SurveyQuestionsLanguage::create([
                                    'survey_id' => $this->surveyId,
                                    'question_id' => $question->id,
                                    'language_code' => $langCode,
                                    'option_id' => null,
                                    'translated_text' => $translatedText,
                                ]);

                                $this->translations[$langCode]['questions'][$question->id] = $translatedText;
                                $translatedCount++;
                            }
                        }

                        // Options translation
                        foreach ($question->options as $option) {
                            if (!$option || !$option->id || empty(trim($option->option))) continue;

                            $optionTranslation = SurveyQuestionsLanguage::where([
                                'survey_id' => $this->surveyId,
                                'question_id' => $question->id,
                                'option_id' => $option->id,
                                'language_code' => $langCode,
                            ])->first();

                            if (!$optionTranslation) {
                                $translatedText = $tr->translate($option->option);

                                if ($this->validateTranslationData($question->id, $option->id, $langCode, $translatedText)) {
                                    SurveyQuestionsLanguage::create([
                                        'survey_id' => $this->surveyId,
                                        'question_id' => $question->id,
                                        'option_id' => $option->id,
                                        'language_code' => $langCode,
                                        'translated_text' => $translatedText,
                                    ]);

                                    $this->translations[$langCode]['options'][$option->id] = $translatedText;
                                    $translatedCount++;
                                }
                            }
                        }
                    }
                } catch (\Exception $e) {
                    $failedCount++;
                }
            }
        });

        if ($translatedCount > 0 && $failedCount == 0) {
            $this->js("toastr.success('Successfully translated {$translatedCount} new items.')");
        } elseif ($translatedCount > 0 && $failedCount > 0) {
            $this->js("toastr.warning('Translated {$translatedCount} items successfully, {$failedCount} failed.')");
        } elseif ($failedCount > 0) {
            $this->js("toastr.error('Translation failed for {$failedCount} items.')");
        } else {
            $this->js("toastr.info('All items are already translated.')");
        }
        $this->translationVersion++;

        // Refresh data for UI
        $this->loadSurveyData(); // reload questions
        $this->newContent = $this->detectNewContent(); // refresh new content badges
        $this->loading = false;
    }

    public function detectNewContent()
    {
        $newContent = ['questions' => [], 'options' => []];

        foreach (array_keys($this->availableLanguages) as $langCode) {
            foreach ($this->questions as $question) {
                $questionTranslation = SurveyQuestionsLanguage::where([
                    'survey_id' => $this->surveyId,
                    'question_id' => $question->id,
                    'language_code' => $langCode,
                    'option_id' => null,
                ])->first();

                if (!$questionTranslation) {
                    $newContent['questions'][] = [
                        'survey_id' => $this->surveyId,
                        'question_id' => $question->id,
                        'question_text' => $question->question,
                        'language' => $langCode
                    ];
                }

                foreach ($question->options as $option) {
                    $optionTranslation = SurveyQuestionsLanguage::where([
                        'survey_id' => $this->surveyId,
                        'question_id' => $question->id,
                        'option_id' => $option->id,
                        'language_code' => $langCode,
                    ])->first();

                    if (!$optionTranslation) {
                        $newContent['options'][] = [
                            'survey_id' => $this->surveyId,
                            'option_id' => $option->id,
                            'option_text' => $option->option,
                            'question_id' => $question->id,
                            'language' => $langCode
                        ];
                    }
                }
            }
        }

        return $newContent;
    }

    public function refreshContent()
    {
        $this->loadSurveyData();
        $totalNew = count($this->newContent['questions']) + count($this->newContent['options']);
        $this->js("toastr.info('Content refreshed. Found {$totalNew} new items.')");
    }

    private function testGoogleTranslate($langCode)
    {
        try {
            $tr = new GoogleTranslate($langCode);
            $test = $tr->translate('test');
            return !empty($test) && $test !== 'test';
        } catch (\Exception $e) {
            return false;
        }
    }

    private function validateTranslationData($questionId, $optionId, $langCode, $translatedText)
    {
        if (empty($questionId) || empty($langCode) || empty(trim($translatedText))) {
            return false;
        }

        $existing = SurveyQuestionsLanguage::where([
            'question_id' => $questionId,
            'option_id' => $optionId,
            'language_code' => $langCode,
        ])->first();

        return !$existing;
    }

    public function render()
    {
        return view('livewire.survey.survey-language');
    }
}
