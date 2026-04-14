<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Facades\DB;
use App\Models\MetadataField;
use Illuminate\Support\Facades\Log;

class SurveyDataImport implements ToCollection
{
    protected $surveyId;
    protected $meta;

    public function __construct($surveyId)
    {
        $this->surveyId = $surveyId;
        $this->meta = MetadataField::where('survey_id', $surveyId)->first();
    }

    public function collection(Collection $rows)
    {
        if ($rows->count() < 2) return;

        $header = $rows[0]->toArray();
        unset($rows[0]);

        foreach ($rows as $row) {

            $rowData = array_combine($header, $row->toArray());

            DB::beginTransaction();

            try {

                // =========================
                // 1. FILTER HIERARCHY
                // =========================
                $parentId = null;
                $filterIds = [];

                for ($i = 1; $i <= 5; $i++) {

                    $filterName = $this->meta->{"filter_$i"};

                    if (!$filterName || empty($rowData[$filterName])) {
                        $filterIds[$i] = null;
                        continue;
                    }

                    $value = trim($rowData[$filterName]);

                    $existing = DB::table("filter_hierarchy_{$this->surveyId}")
                        ->where('level', $i)
                        ->where('value', $value)
                        ->where('parent_id', $parentId)
                        ->first();

                    if ($existing) {
                        $id = $existing->id;
                    } else {
                        $id = DB::table("filter_hierarchy_{$this->surveyId}")
                            ->insertGetId([
                                'level' => $i,
                                'value' => $value,
                                'parent_id' => $parentId,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                    }

                    $filterIds[$i] = $id;
                    $parentId = $id;
                }

                // =========================
                // 2. MAIN TABLE
                // =========================
                $mainId = DB::table("survey_responses_nr_{$this->surveyId}")
                    ->insertGetId([

                        'key_1' => $rowData[$this->meta->key_field_1] ?? null,
                        'key_2' => $rowData[$this->meta->key_field_2] ?? null,

                        'f1' => $filterIds[1] ?? null,
                        'f2' => $filterIds[2] ?? null,
                        'f3' => $filterIds[3] ?? null,
                        'f4' => $filterIds[4] ?? null,
                        'f5' => $filterIds[5] ?? null,

                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                // =========================
                // 3. CUSTOM FIELDS
                // =========================
                $customData = [
                    'main_record_id' => $mainId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                for ($i = 1; $i <= 15; $i++) {

                    $metaField = $this->meta->{"meta_$i"};

                    if ($metaField && isset($rowData[$metaField])) {
                        $customData["cf$i"] = $rowData[$metaField];
                    }
                }

                DB::table("custom_fields_{$this->surveyId}")
                    ->insert($customData);

                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();
                Log::error($e);
            }
        }
    }
}
