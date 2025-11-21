<?php

namespace App\Livewire\Survey;

use App\Models\Option;
use App\Models\Question;
use App\Models\Survey;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

class SurveyAi extends Component
{
    public $surveyId;
    public $questions;


    public function saveSurvey()
    {
        try {
            // STEP 0: Save Survey Using AI Title
            $surveyTitle = $this->questionsData['surveys'][0]['title'] ?? 'Untitled Survey';

            $survey = Survey::create([
                'name'          => $surveyTitle,
                'client_id'     => Auth::id(),
            ]);

            $this->surveyId = $survey->id;
        } catch (\Exception $e) {
            $this->js("toastr.error('Failed to create survey.')");
            return;
        }

        DB::beginTransaction();

        try {
            $sort_order = 0;

            foreach ($this->questions as $q) {
                $sort_order++;

                // ----- Set Scale & Design based on Type -----
                $scale = null;
                $design = null;

                if (in_array($q['type'], ['nps', 'rating', 'csat', 'ces'])) {
                    // Assign correct scale
                    $scale = match ($q['type']) {
                        'nps'    => 10,
                        default  => 5,
                    };

                    $design = '3';
                }

                // ----- SAVE QUESTION -----
                $question = Question::create([
                    'survey_id'  => $this->surveyId,
                    'type'       => $q['type'],
                    'sort_order' => $sort_order,
                    'question'   => $q['question_text'],
                    'scale'      => $scale ?? null,
                    'design'     => $design ?? null,
                    'slug'       => Str::uuid(),
                ]);

                // ----- SAVE OPTIONS for MCQ / RADIO -----
                if (in_array($q['type'], ['mcq', 'radio'])) {
                    foreach ($q['options'] as $option) {

                        Option::create([
                            'question_id' => $question->id,
                            'option'      => $option['text'] ?? '',
                            'option_type' => $q['type'],
                            'image'       => null,
                        ]);
                    }
                }

                if ($q['type'] === 'matrix') {
                    foreach ($q['rows'] as $row) {
                        $rowText = is_array($row) ? $row['text'] : $row;
                        $rowId = is_array($row) ? $row['id'] ?? null : null;

                        Option::updateOrCreate(
                            ['id' => $rowId],
                            [
                                'question_id' => $question->id,
                                'option'      => $rowText,
                                'option_type' => 'matrix_row',
                                'image'       => null,
                            ]
                        );
                    }

                    foreach ($q['columns'] as $col) {
                        $colText = is_array($col) ? $col['text'] : $col;
                        $colId = is_array($col) ? $col['id'] ?? null : null;

                        Option::updateOrCreate(
                            ['id' => $colId],
                            [
                                'question_id' => $question->id,
                                'option'      => $colText,
                                'option_type' => 'matrix_column',
                                'image'       => null,
                            ]
                        );
                    }
                }
            }

            DB::commit();

            $this->js("toastr.success('Survey saved successfully!')");
            return redirect()->route('survey-add-logic', base64_encode($this->surveyId));
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            $this->js("toastr.error('Something went wrong while saving. Please try again.')");
        }
    }


    public function render()
    {
        return view('livewire.survey.survey-ai');
    }
}
