@extends('layouts.survey-app')

@section('content')
    <style>
        

        .progress-box {
            flex: 1;
            height: 8px;
            background: #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
            margin: 0 10px;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
            transition: width 0.4s ease;
        }


        .info-tag {
            display: block;
            margin-top: 4px;
            font-size: 0.85rem;
            color: #6b7280;
            background: #f1f5f9;
            border-left: 3px solid #2563eb;
            padding: 6px 10px;
            border-radius: 6px;
            line-height: 1.4;
        }

        .info-tag strong {
            color: #111827;
            font-weight: 600;
        }
    </style>
    <livewire:survey.survey-metadata :surveyId="$surveyId" />
@endsection
