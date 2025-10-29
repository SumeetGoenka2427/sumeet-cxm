@extends('layouts.survey-app')

@section('content')
    {{-- <style>
        .main-wrapper {
            min-height: 100vh;
            background: #f9fafb;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            font-family: 'Inter', sans-serif;
        }

        .form-container {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            padding: 40px;
            width: 100%;
            max-width: 850px;
            transition: all 0.3s ease;
        }

        .form-container:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.1);
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #111827;
        }

        .form-header p {
            color: #6b7280;
            font-size: 0.95rem;
        }

        .form-section {
            margin-bottom: 35px;
        }

        .form-section h3 {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
        }

        .form-section i {
            font-size: 1.3rem;
        }

        .divider {
            height: 1px;
            background: #e5e7eb;
            margin: 25px 0;
        }

        .grid {
            display: grid;
            gap: 15px;
        }

        .grid.two-col {
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        }

        .grid.five-col {
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        }

        input[type="text"] {
            border: 1px solid #d1d5db;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.95rem;
            color: #111827;
            background-color: #f9fafb;
            transition: all 0.25s ease;
        }

        input[type="text"]:focus {
            border-color: #2563eb;
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
            outline: none;
        }

        .custom-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .custom-footer button {
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.25s ease;
        }

        .custom-footer button:hover {
            background: #1e40af;
        }

        .custom-footer button:disabled {
            background: #9ca3af;
            cursor: not-allowed;
        }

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

        .remaining {
            font-size: 0.9rem;
            color: #6b7280;
            font-weight: 600;
        }

        .form-footer {
            text-align: center;
            margin-top: 30px;
        }

        .save-btn {
            background: linear-gradient(90deg, #4f46e5, #3b82f6);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 10px 40px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 6px 15px rgba(59, 130, 246, 0.3);
        }

        .save-btn:hover {
            background: linear-gradient(90deg, #4338ca, #2563eb);
            transform: translateY(-2px);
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
    </style> --}}
    <livewire:survey.survey-metadata :surveyId="$surveyId" />
@endsection
