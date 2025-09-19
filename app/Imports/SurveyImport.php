<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SurveyImport implements ToCollection
{
    protected $tableName;
    protected $surveyId;
    protected $fileName;
    protected $importedCount = 0;

    public function __construct($tableName, $surveyId, $fileName)
    {
        $this->tableName = $tableName;
        $this->surveyId = $surveyId;
        $this->fileName = $fileName;
    }
    public function collection(Collection $rows)
    {
        $headers = $rows->first();
        $lastIdBefore = DB::table($this->tableName)->max('id') ?? 0;

        $rows->skip(1)->each(function ($row) use ($headers) {
            $data = [];

            foreach ($headers as $index => $columnName) {
                $key = strtolower(str_replace(' ', '_', $columnName));

                if ($key === 'name') {
                    $data['name'] = $row[$index] ?? null;
                }
                if ($key === 'number') {
                    $data['number'] = $row[$index] ?? null;
                }
            }

            if (!empty($data['number'])) {
                $exists = DB::table($this->tableName)
                    ->where('number', $data['number'])
                    ->exists();

                if ($exists) {
                    return; 
                }
            }

            $token = substr(Str::uuid()->toString(), 0, 6) . Str::random(4);
            $data['tokken'] = $token;
            $data['created_at'] = now();
            $data['updated_at'] = now();

            DB::table($this->tableName)->insert($data);
            $this->importedCount++;
        });



        $lastIdAfter = DB::table($this->tableName)->max('id') ?? 0;

        DB::table('import_logs')->insert([
            'file' =>   $this->fileName,
            'tp' => $this->surveyId,
            'last_id_before' => $lastIdBefore,
            'last_id_after' => $lastIdAfter,
            'no_of_records' => count($rows) - 1,
            'no_of_records_imported' => $this->importedCount,
            'verdict' => $this->importedCount > 0 ? 'Success' : 'No records imported',
            'status' => $this->importedCount > 0 ? 1 : 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
