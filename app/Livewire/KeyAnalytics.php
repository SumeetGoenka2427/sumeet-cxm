<?php

namespace App\Livewire;
use Livewire\Component;
use App\Models\Question;
use App\Models\SurveyQuestionLogic;
use App\Models\Option;
use App\Models\Survey;

class KeyAnalytics extends Component
{
    public $surveyId;
    public $question;
    public $responseTable = '';
    public $results = [];
    public $surveyName;
    public $showModal = false;
    public $selectedItems = [];
    public $optionId = '';
    public $selectedType;

    public function mount() {
        $this->surveyId = 8;
        $this->surveyName = Survey::find($this->surveyId)->name;
        $this->responseTable = 'survey_responses_' . $this->surveyId;
    }

    public function render() {
        $this->results = $this->getQuestionResults();
        return view('livewire.key-analytics');
    }

    public function getQuestionResults() {
        $questions = Question::where('survey_id', $this->surveyId)->with('nextJumpQuestion')->where('type', 'nps')->first();
        foreach ($questions->nextJumpQuestion as $logicQuestion) {
            $nextQuestion = $logicQuestion->nextQuestion;
            $questionSlug = $nextQuestion->slug;
            $overAllResonseCount = \DB::table($this->responseTable)->count();
            $options = Option::where('question_id', $nextQuestion->id)->get();
            foreach ($options as $option) {
                $responseCount = \DB::table($this->responseTable)->where($questionSlug, $option->id)->count();
                $result[$logicQuestion->trigger_option][] = [
                    'baseQuestion' => $logicQuestion->trigger_option,
                    'question' => $nextQuestion->question,
                    'option' => $option->option,
                    'option_id' => $nextQuestion->id.'_'.$option->id,
                    'response_count' => $responseCount,
                    'response_percentage' => $overAllResonseCount > 0 ? round(($responseCount / $overAllResonseCount) * 100, 2) : 0
                ];
            }
        }
        return $result;
    }

//     public function getQuestionResults() {
//     $questions = Question::where('survey_id', $this->surveyId)
//         ->with('nextJumpQuestion')
//         ->where('type', 'nps')
//         ->first();

//     $npsSlug = $questions->slug;

//     foreach ($questions->nextJumpQuestion as $logicQuestion) {
//         $nextQuestion = $logicQuestion->nextQuestion;
//         $questionSlug = $nextQuestion->slug;

//         // 👉 Apply NPS filter here
//         $query = \DB::table($this->responseTable);

//         if ($logicQuestion->trigger_option == 'detractor') {
//             $query->whereBetween($npsSlug, [0, 6]);
//         } elseif ($logicQuestion->trigger_option == 'passive') {
//             $query->whereBetween($npsSlug, [7, 8]);
//         } elseif ($logicQuestion->trigger_option == 'promoter') {
//             $query->whereBetween($npsSlug, [9, 10]);
//         }

//         $overAllResonseCount = $query->count();

//         $options = Option::where('question_id', $nextQuestion->id)->get();

//         foreach ($options as $option) {
//             $responseCount = (clone $query)
//                 ->where($questionSlug, $option->id)
//                 ->count();

//             $result[$logicQuestion->trigger_option][] = [
//                 'baseQuestion' => $logicQuestion->trigger_option,
//                 'question' => $nextQuestion->question,
//                 'option' => $option->option,
//                 'option_id' => $nextQuestion->id . '_' . $option->id,
//                 'response_count' => $responseCount,
//                 'response_percentage' => $overAllResonseCount > 0
//                     ? round(($responseCount / $overAllResonseCount) * 100, 2)
//                     : 0
//             ];
//         }
//     }

//     return $result ?? [];
// }

    public function loadDetails($optionId) {
        $this->selectedItems = $this->getSubQuestionResults($optionId);
        $this->showModal = true;
    }

    public function getSubQuestionResults($optionId) {
        $explodeQus = explode('_', $optionId);
        $logicQuestion = SurveyQuestionLogic::where('question_id', $explodeQus[0])->where('trigger_option', $explodeQus[1])->with('nextQuestion')->first();
        $nextQuestion = $logicQuestion->nextQuestion;
        $questionSlug = $nextQuestion->slug;
        $this->selectedType = $logicQuestion->nextQuestion->question;
        $overAllResonseCount = \DB::table($this->responseTable)->whereNotNull($questionSlug)->count();
        $options = Option::where('question_id', $nextQuestion->id)->get();
        foreach ($options as $option) {
            $responseCount = \DB::table($this->responseTable)->where($questionSlug, $option->id)->count();
            $result[] = [
                'option' => $option->option,
                'response_count' => $responseCount,
                'response_percentage' => $overAllResonseCount > 0 ? round(($responseCount / $overAllResonseCount) * 100, 2) : 0
            ];
        }
        return $result;
    }

    public function closeModal(){
        $this->showModal = false;
    }

}
