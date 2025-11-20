<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MetadataField;
use App\Models\SurveyAccessToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SurveyMetadataController extends Controller
{
    public function show(Request $request, $encodedId)
    {
        $decodedId = base64_decode($encodedId, true);
        if (! $decodedId || ! is_numeric($decodedId)) {
            return response()->json(['error' => 'Invalid survey ID.'], 400);
        }

        $token = $request->header('Access-Token');
        if (! $token) {
            return response()->json(['error' => 'Access token missing.'], 401);
        }

        $tokenHash = hash('sha256', $token);
        $access = SurveyAccessToken::where('survey_id', $decodedId)
            ->where('token_hash', $tokenHash)
            ->first();

        if (! $access) {
            return response()->json(['error' => 'Invalid or expired token.'], 403);
        }

        $meta = MetadataField::where('survey_id', $decodedId)->first();

        if (! $meta) {
            return response()->json(['error' => 'Metadata not found.'], 404);
        }

        $response = [
            'survey_id' => $decodedId,
            'key_field_1' => $meta->key_field_1,
            'key_field_2' => $meta->key_field_2,
            'filters' => array_filter([
                $meta->filter_1,
                $meta->filter_2,
                $meta->filter_3,
                $meta->filter_4,
                $meta->filter_5,
            ]),
            'custom_fields' => array_values(array_filter([
                $meta->meta_1,
                $meta->meta_2,
                $meta->meta_3,
                $meta->meta_4,
                $meta->meta_5,
                $meta->meta_6,
                $meta->meta_7,
                $meta->meta_8,
                $meta->meta_9,
                $meta->meta_10,
                $meta->meta_11,
                $meta->meta_12,
                $meta->meta_13,
                $meta->meta_14,
                $meta->meta_15,
            ])),
        ];

        return response()->json($response);
    }
}
