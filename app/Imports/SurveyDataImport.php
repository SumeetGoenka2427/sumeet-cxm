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
        if (!$this->meta || $rows->count() < 2) return;

        $header = $rows->first()->toArray();
        $rows = $rows->skip(1);

        DB::beginTransaction(); // ✅ move outside loop

        try {

            foreach ($rows as $row) {

                $rowArray = $row->toArray();

                // Prevent array_combine crash
                if (count($header) !== count($rowArray)) {
                    continue;
                }

                $rowData = array_combine($header, $rowArray);

                // =========================
                // 1. FILTER HIERARCHY
                // =========================
                $parentId = null;
                $filterIds = [];

                for ($i = 1; $i <= 5; $i++) {

                    $filterName = $this->meta->{"filter_$i"};

                    if (!$filterName || empty($rowData[$filterName])) {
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
                // 2. MAIN TABLE (DYNAMIC)
                // =========================
                $mainData = [
                    'key_1' => $rowData[$this->meta->key_field_1] ?? null,
                    'key_2' => $rowData[$this->meta->key_field_2] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // ✅ Only insert filters that exist in metadata
                for ($i = 1; $i <= 5; $i++) {
                    if (!empty($this->meta->{"filter_$i"})) {
                        $mainData["f$i"] = $filterIds[$i] ?? null;
                    }
                }

                $mainId = DB::table("survey_responses_nr_{$this->surveyId}")
                    ->insertGetId($mainData);

                // =========================
                // 3. CUSTOM FIELDS
                // =========================
                $customData = [
                    'main_record_id' => $mainId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $hasCustomData = false;

                for ($i = 1; $i <= 15; $i++) {

                    $metaField = $this->meta->{"meta_$i"};

                    if ($metaField && isset($rowData[$metaField])) {
                        $customData["cf$i"] = $rowData[$metaField];
                        $hasCustomData = true;
                    }
                }

                // ✅ Insert only if any custom field exists
                if ($hasCustomData) {
                    DB::table("custom_fields_{$this->surveyId}")
                        ->insert($customData);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Survey Import Failed: ' . $e->getMessage());
        }
    }
}
