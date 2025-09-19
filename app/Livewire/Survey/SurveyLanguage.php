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

    protected $listeners = ['refreshSurveyContent' => 'refreshContent'];

    public function mount($surveyId)
    {
        $this->surveyId = $surveyId;
        $this->survey = Survey::findOrFail($surveyId);

        $this->questions = Question::with('options')->where('survey_id', $surveyId)->get();

        $langauges = ModelsSurveyLanguage::where('survey_id', $surveyId)->pluck('language_id')->toArray();
        $this->availableLanguages = MasterLanguage::whereIn('id', $langauges)->pluck('name', 'code')->toArray();
        $this->selectedLanguages = array_keys($this->availableLanguages);

        // Get saved translations by joining with questions table to filter by survey_id
        $savedTranslations = SurveyQuestionsLanguage::whereHas('question', function ($query) use ($surveyId) {
            $query->where('survey_id', $surveyId);
        })->get();

        foreach ($savedTranslations as $t) {
            if ($t->option_id) {
                $this->translations[$t->language_code]['options'][$t->option_id] = $t->translated_text;
            } else {
                $this->translations[$t->language_code]['questions'][$t->question_id] = $t->translated_text;
            }
        }

        // Detect new content that needs translation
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
    }


    public function saveLanguage($lang)
    {
        if (!isset($this->translations[$lang])) return;

        foreach ($this->questions as $q) {
            SurveyQuestionsLanguage::updateOrCreate(
                [
                    'survey_id' =>  $this->surveyId,
                    'question_id' => $q->id,
                    'language_code'    => $lang,
                    'option_id'   => null,
                ],
                [
                    'translated_text' => $this->translations[$lang]['questions'][$q->id] ?? '',
                ]
            );

            // Save Options Translation (only if exists)
            if (isset($this->translations[$lang]['options'])) {
                foreach ($q->options as $opt) {
                    SurveyQuestionsLanguage::updateOrCreate(
                        [
                            'survey_id' =>  $this->surveyId,
                            'question_id' => $q->id,
                            'option_id'   => $opt->id,
                            'language_code'    => $lang,
                        ],
                        [
                            'translated_text' => $this->translations[$lang]['options'][$opt->id] ?? '',
                        ]
                    );
                }
            }
        }

        $this->dispatch('toastr', [
            'type' => 'success',
            'message' => strtoupper($lang) . ' translations saved'
        ]);
    }

    /**
     * Manually translate new options that don't have translations yet
     * This is triggered only when user clicks the translate button
     */
    public function autoTranslateNewOptions()
    {
        $this->loading = true;
        $translatedCount = 0;
        $failedCount = 0;

        try {
            // Validate that we have languages configured
            if (empty($this->availableLanguages)) {
                $this->js("toastr.warning('No languages configured for this survey.')");
                $this->loading = false;
                return;
            }

            // Use database transaction to ensure data consistency
            DB::transaction(function () use (&$translatedCount, &$failedCount) {

                // Process each language
                foreach (array_keys($this->availableLanguages) as $langCode) {

                    try {
                        // Test if Google Translate is working for this language
                        if (!$this->testGoogleTranslate($langCode)) {
                            $failedCount++;
                            continue;
                        }

                        $tr = new GoogleTranslate($langCode);

                        foreach ($this->questions as $question) {
                            // Validate question exists
                            if (!$question || !$question->id) {
                                continue;
                            }

                            // Check for missing question translation
                            $questionTranslation = SurveyQuestionsLanguage::where([
                                'question_id' => $question->id,
                                'language_code' => $langCode,
                                'option_id' => null,
                            ])->first();

                            if (!$questionTranslation && !empty(trim($question->question))) {
                                try {
                                    $translatedText = $tr->translate($question->question);

                                    if ($this->validateTranslationData($question->id, null, $langCode, $translatedText)) {
                                        SurveyQuestionsLanguage::create([
                                            'question_id' => $question->id,
                                            'language_code' => $langCode,
                                            'option_id' => null,
                                            'translated_text' => $translatedText,
                                        ]);

                                        // Update local array
                                        if (!isset($this->translations[$langCode])) {
                                            $this->translations[$langCode] = ['questions' => [], 'options' => []];
                                        }
                                        $this->translations[$langCode]['questions'][$question->id] = $translatedText;
                                        $translatedCount++;
                                    }
                                } catch (\Exception $e) {
                                    $failedCount++;
                                    // Continue with other translations
                                }
                            }

                            // Check for missing option translations
                            foreach ($question->options as $option) {
                                // Validate option exists
                                if (!$option || !$option->id || empty(trim($option->option))) {
                                    continue;
                                }

                                $optionTranslation = SurveyQuestionsLanguage::where([
                                    'question_id' => $question->id,
                                    'option_id' => $option->id,
                                    'language_code' => $langCode,
                                ])->first();

                                if (!$optionTranslation) {
                                    $retryCount = 0;
                                    $maxRetries = 2;
                                    $translated = false;

                                    while ($retryCount < $maxRetries && !$translated) {
                                        try {
                                            $translatedText = $tr->translate($option->option);

                                            if ($this->validateTranslationData($question->id, $option->id, $langCode, $translatedText)) {
                                                SurveyQuestionsLanguage::create([
                                                    'question_id' => $question->id,
                                                    'option_id' => $option->id,
                                                    'language_code' => $langCode,
                                                    'translated_text' => $translatedText,
                                                ]);

                                                // Update local translations array
                                                if (!isset($this->translations[$langCode])) {
                                                    $this->translations[$langCode] = ['questions' => [], 'options' => []];
                                                }
                                                $this->translations[$langCode]['options'][$option->id] = $translatedText;
                                                $translatedCount++;
                                                $translated = true;
                                            }
                                        } catch (\Exception $e) {
                                            $retryCount++;
                                            if ($retryCount >= $maxRetries) {
                                                $failedCount++;
                                            }
                                            // Small delay before retry
                                            usleep(500000); // 0.5 seconds
                                        }
                                    }
                                }
                            }
                        }
                    } catch (\Exception $e) {
                        $failedCount++;
                        // Continue with other languages
                    }
                }
            });

            // Provide user feedback
            if ($translatedCount > 0 && $failedCount == 0) {
                $this->js("toastr.success('Successfully translated {$translatedCount} new items.')");
            } elseif ($translatedCount > 0 && $failedCount > 0) {
                $this->js("toastr.warning('Translated {$translatedCount} items successfully, {$failedCount} failed.')");
            } elseif ($failedCount > 0) {
                $this->js("toastr.error('Translation failed for {$failedCount} items.')");
            } else {
                $this->js("toastr.info('All items are already translated.')");
            }
        } catch (\Exception $e) {
            $this->js("toastr.error('Translation process failed: " . $e->getMessage() . "')");
        }

        // Always refresh content detection and reload translations
        try {
            $this->newContent = $this->detectNewContent();
            $this->reloadTranslations();
        } catch (\Exception $e) {
            // Silent fail for refresh operations
        }

        $this->loading = false;
    }

    /**
     * Detect and highlight new untranslated content
     */
    public function detectNewContent()
    {
        $newContent = [
            'questions' => [],
            'options' => []
        ];

        // Use the available languages from the current system
        foreach (array_keys($this->availableLanguages) as $langCode) {

            foreach ($this->questions as $question) {
                // Check for missing question translation
                $questionTranslation = SurveyQuestionsLanguage::where([
                    'question_id' => $question->id,
                    'language_code' => $langCode,
                    'option_id' => null,
                ])->first();

                if (!$questionTranslation) {
                    $newContent['questions'][] = [
                        'question_id' => $question->id,
                        'question_text' => $question->question,
                        'language' => $langCode
                    ];
                }

                // Check for missing option translations
                foreach ($question->options as $option) {
                    $optionTranslation = SurveyQuestionsLanguage::where([
                        'question_id' => $question->id,
                        'option_id' => $option->id,
                        'language_code' => $langCode,
                    ])->first();

                    if (!$optionTranslation) {
                        $newContent['options'][] = [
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

    /**
     * Refresh the component data to detect new content
     */
    public function refreshContent()
    {
        // Reload questions with options
        $this->questions = Question::with('options')->where('survey_id', $this->surveyId)->get();

        // Refresh new content detection
        $this->newContent = $this->detectNewContent();

        $totalNew = count($this->newContent['questions']) + count($this->newContent['options']);
        $this->js("toastr.info('Content refreshed. Found {$totalNew} new items.')");
    }

    /**
     * Check if Google Translate is working
     */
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

    /**
     * Validate translation data before saving
     */
    private function validateTranslationData($questionId, $optionId, $langCode, $translatedText)
    {
        // Check required fields
        if (empty($questionId) || empty($langCode) || empty(trim($translatedText))) {
            return false;
        }

        // Check if translation already exists
        $existing = SurveyQuestionsLanguage::where([
            'question_id' => $questionId,
            'option_id' => $optionId,
            'language_code' => $langCode,
        ])->first();

        return !$existing; // Return true if no existing translation
    }

    /**
     * Reload translations from database
     */
    public function reloadTranslations()
    {
        // Clear existing translations
        $this->translations = [];

        // Reload saved translations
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
    }



    public function render()
    {
        // Always refresh content detection on render to catch any changes
        $this->newContent = $this->detectNewContent();

        return view('livewire.survey.survey-language');
    }
}
