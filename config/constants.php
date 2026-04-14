<?php

return [
    'site_title' => 'Survey CXM',

    'SMS_TEMPLATES' => [
        "sample" => 'Please take a quick moment to share your recent experience with QDegrees by clicking {$link}',
        "survey" => 'Greetings from {$client}. We value your trust. Please tell us about your experience with us. Click {$link}',
        "OTP" => 'Please use this OTP to login (QDegrees): {#var#}',
        "ccc" => 'Dear Customer, We regret the inconvenience caused during your {#alphanumeric#} experience with QDegrees Services.
                  Your feedback was shared with the concerned team and corrective action was taken to avoid further recurrence. Thank you for helping us in improving our services.
                  - QDegrees',
        "cc3" => 'Dear Customer, We regret the inconvenience caused during your experience with QDegrees Services. Your feedback was shared with the concerned team and corrective action was taken to avoid further recurrence. Thank you for helping us in improving our services. - QDegrees',
    ],

    'stateMap' => [
        'Andhra Pradesh' => 'IN-AP',
        'Arunachal Pradesh' => 'IN-AR',
        'Assam' => 'IN-AS',
        'Bihar' => 'IN-BR',
        'Chhattisgarh' => 'IN-CT',
        'Goa' => 'IN-GA',
        'Gujarat' => 'IN-GJ',
        'Haryana' => 'IN-HR',
        'Himachal Pradesh' => 'IN-HP',
        'Jharkhand' => 'IN-JH',
        'Karnataka' => 'IN-KA',
        'Kerala' => 'IN-KL',
        'Madhya Pradesh' => 'IN-MP',
        'Maharashtra' => 'IN-MH',
        'Manipur' => 'IN-MN',
        'Meghalaya' => 'IN-ML',
        'Mizoram' => 'IN-MZ',
        'Nagaland' => 'IN-NL',
        'Odisha' => 'IN-OR',
        'Punjab' => 'IN-PB',
        'Rajasthan' => 'IN-RJ',
        'Sikkim' => 'IN-SK',
        'Tamil Nadu' => 'IN-TN',
        'Telangana' => 'IN-TG',
        'Tripura' => 'IN-TR',
        'Uttar Pradesh' => 'IN-UP',
        'Uttarakhand' => 'IN-UT',
        'West Bengal' => 'IN-WB',
        'Andaman and Nicobar Islands' => 'IN-AN',
        'Chandigarh' => 'IN-CH',
        'Dadra and Nagar Haveli and Daman and Diu' => 'IN-DN',
        'Delhi' => 'IN-DL',
        'Jammu and Kashmir' => 'IN-JK',
        'Ladakh' => 'IN-LA',
        'Lakshadweep' => 'IN-LD',
        'Puducherry' => 'IN-PY',
    ],

    'SMS_VOC' => [
        "1" => 'Dear Customer, we would appreciate your feedback regarding your recent experience with our service team. Thank you for your time.',

        "2" => 'Dear Customer, your feedback helps us improve. Please share your recent experience with our customer service team.',

        "3" => 'Dear Customer, we value your association with us. Kindly share your experience with our customer support team.',

        "4" => 'Dear Customer, your opinion matters to us. Please let us know about your experience with our sales staff.',
    ],

    'ticket_status' => [
        '1' => 'Open',
        '2' => 'In Progress',
        '3' => 'Closed',
    ],

    'ticket_badges' => [
        '1' => 'badge-progress',
        '2' => 'badge-purple',
        '3' => 'badge-resolved',
    ],
    'status' => [
        1 => 'Active',
        2 => 'Inactive',
    ],

    'SURVEY_TYPE' => [
        'CSAT' => 'CSAT - Customer Satisfaction',
        'NPS' => 'NPS - Net Promoter Score',
        'CES' => 'CES - Customer Effort Score',
        'POST_PURCHASE' => 'Post-Purchase Survey',
    ],
    'PRIORITY_TYPE' => [
        'High' => [
            'label' => 'High Priority',
            'class' => 'badge-urgent',
            'desc' => 'Critical service breakdown damaging brand trust—immediate action needed to prevent churn.'
        ],

        'Medium' => [
            'label' => 'Medium Priority',
            'class' => 'badge-progress',
            'desc' => 'Service gap eroding satisfaction—should be addressed to improve retention.'
        ],

        'Low' => [
            'label' => 'Low Priority',
            'class' => 'badge-resolved',
            'desc' => 'Minor preference or observation—log for future consideration.'
        ],

    ],
];