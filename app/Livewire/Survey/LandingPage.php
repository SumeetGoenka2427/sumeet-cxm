<?php

namespace App\Livewire\Survey;

use App\Models\Question;
use App\Models\Survey;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class LandingPage extends Component
{
    public $surveyId, $surveyName, $score_type;
    public $showTemplateModal = false;

    public function openTemplateModal()
    {
        $this->showTemplateModal = true;
    }

    public function closeTemplateModal()
    {
        $this->showTemplateModal = false;
    }
    public function saveSurvey()
    {
        $this->validate([
            'surveyName' => 'required|string|max:255',
        ]);

        $userId = Auth::id();
        if (!$userId) {
            abort(403);
        }
        $survey = Survey::create([
            'name' => $this->surveyName,
            'client_id' => $userId,
        ]);



        $redirectUrl = 'create-survey';

        return redirect()->route(
            $redirectUrl,
            ['surveyId' => base64_encode($survey->id)]
        );
        $this->closeModal();
    }

    public function published($surveyId)
    {
        $survey = Survey::find($surveyId);

        if (!$survey) {
            return;
        }

        $survey->is_published = $survey->is_published == '1' ? '0' : '1';
        $survey->save();

        if ($survey->is_published == '1') {
            $this->ensureResponseTableExists($surveyId);
            // $this->ensureNrTableExists($surveyId);
        }
    }

    protected function ensureResponseTableExists($surveyId)
    {
        $tableName = "survey_responses_{$surveyId}";

        if (!Schema::hasTable($tableName)) {
            Schema::create($tableName, function ($table) {
                $table->id();
                $table->unsignedBigInteger('survey_id')->nullable();
                $table->string('survey_response', 45)->nullable();
                $table->string('lang_code', 45)->nullable();
                $table->string('device_id', 100)->nullable();
                $table->longText('device_info')->nullable();
                $table->json('info_fields')->nullable();
                $table->timestamps();
            });
        } else {
            $baseColumns = [
                'survey_id' => 'unsignedBigInteger',
                'survey_response' => 'string',
                'lang_code' => 'string',
                'device_id' => 'string',
                'device_info' => 'longText',
                'info_fields' => 'json',
            ];

            foreach ($baseColumns as $col => $type) {
                if (!Schema::hasColumn($tableName, $col)) {
                    Schema::table($tableName, function ($table) use ($col, $type) {
                        $table->$type($col)->nullable();
                    });
                }
            }
        }

        $questions = Question::where('survey_id', $surveyId)->pluck('slug');
        foreach ($questions as $slug) {
            if (!Schema::hasColumn($tableName, $slug)) {
                Schema::table($tableName, function ($table) use ($slug) {
                    $table->text($slug)->nullable();
                });
            }
        }
    }

    // protected function ensureNrTableExists($surveyId)
    // {
    //     $tableName = "survey_responses_nr_{$surveyId}";

    //     if (!Schema::hasTable($tableName)) {
    //         Schema::create($tableName, function ($table) {
    //             $table->id();
    //             $table->string('name', 50)->nullable();
    //             $table->string('number', 15)->nullable();
    //             $table->tinyInteger('is_click')->default(0)->nullable(false);
    //             $table->tinyInteger('is_triggered')->default(0)->nullable(false);
    //             $table->string('tokken', 10)->nullable();
    //             $table->timestamps();
    //         });
    //     } else {
    //         $columns = [
    //             'name' => fn($table) => $table->string('name', 50)->nullable(),
    //             'number' => fn($table) => $table->string('number', 15)->nullable(),
    //             'is_click' => fn($table) => $table->tinyInteger('is_click')->default(0)->nullable(false),
    //             'is_triggered' => fn($table) => $table->tinyInteger('is_triggered')->default(0)->nullable(false),
    //             'tokken' => fn($table) => $table->string('tokken', 10)->nullable(),
    //         ];

    //         foreach ($columns as $col => $definition) {
    //             if (!Schema::hasColumn($tableName, $col)) {
    //                 Schema::table($tableName, function ($table) use ($definition) {
    //                     $definition($table);
    //                 });
    //             }
    //         }
    //     }
    // }

    public function render()
    {
        $userId = Auth::id();

        $surveys = Survey::with('questions')
            ->where('client_id', $userId)
            ->latest()
            ->limit(9)
            ->get()
            ->map(function ($survey) {

                $tableName = 'survey_responses_' . $survey->id;

                $survey->response_count = 0;
                $survey->score = null;
                $survey->score_type = null;

                try {
                    if (DB::getSchemaBuilder()->hasTable($tableName)) {

                        $survey->response_count = DB::table($tableName)->count();

                        $question = $survey->questions
                            ->whereIn('type', ['nps', 'csat', 'ces'])
                            ->first();

                        if ($question && $survey->response_count > 0) {

                            $slug = $question->slug;
                            $type = $question->type;
                            $survey->score_type = $type; // ✅ send to frontend

                            $scores = DB::table($tableName)
                                ->whereNotNull($slug)
                                ->pluck($slug)
                                ->toArray();

                            $total = count($scores);

                            if ($total > 0) {

                                switch ($type) {

                                    case 'nps':
                                        $promoters = collect($scores)->filter(fn($s) => $s >= 9)->count();
                                        $detractors = collect($scores)->filter(fn($s) => $s <= 6)->count();

                                        $survey->score = round((($promoters - $detractors) / $total) * 100);
                                        break;

                                    case 'csat':
                                        // usually 4 & 5 are satisfied
                                        $positive = collect($scores)->filter(fn($s) => $s >= 4)->count();

                                        $survey->score = round(($positive / $total) * 100);
                                        break;

                                    case 'ces':
                                        // lower score = better (1-7 scale usually)
                                        $avg = collect($scores)->avg();

                                        $survey->score = round($avg, 2);
                                        break;
                                }
                            }
                        }
                    }
                } catch (\Exception $e) {
                    $survey->response_count = 0;
                    $survey->score = null;
                    $survey->score_type = null;
                }

                return $survey;
            });

        return view('livewire.survey.landing-page', compact('surveys'));
    }
}
