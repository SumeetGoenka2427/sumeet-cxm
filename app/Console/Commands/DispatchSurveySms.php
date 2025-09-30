<?php

namespace App\Console\Commands;

use App\Jobs\SendSurveySms;
use App\Models\ImportLog;
use App\Models\Survey;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DispatchSurveySms extends Command
{
    protected $signature = 'survey:dispatch-sms';
    protected $description = 'Dispatch survey SMS for imported surveys that are pending';

    public function handle()
    {
        $this->info('Starting Survey SMS Dispatch...');

        $surveys = Survey::where('is_published', '1')->get();

        foreach ($surveys as $survey) {
            $tableName = "survey_responses_nr_{$survey->id}";

            if (!Schema::hasTable($tableName)) {
                continue;
            }

            $count = DB::table($tableName)->where('is_triggered', 0)->count();

            if ($count > 0) {
                dispatch(new SendSurveySms($survey->id, $tableName));
            }

        }

        $this->info('Survey SMS Dispatch complete.');
    }
}
