<?php

return [
    'site_title' => 'Survey CXM',

    'NPS' => [
        '0' => '0-6',
        '1' => '7-8',
        '2' => '9-10',
    ],
    'CES' => [
        'Yes' => 'Yes',
        'No' => 'No'
    ],
    'CSAT' => [
        'Yes' => 'Yes',
        'No' => 'No',
        'Maybe' => 'Maybe'
    ],
    '5_Star' => [
        '1' => '1',
        '2' => '2',
        '3' => '3',
        '4' => '4',
        '5' => '5'
    ],
    'languages' => [
        'en' => 'English',
        'hi' => 'हिंदी',
        'ml' => 'മലയാളം',
        'mr' => 'मराठी',
        'gu' => 'ગુજરાતી',
        'te' => 'తెలుగు',
        'ta' => 'தமிழ்',
        'as' => 'অসমীয়া',
        'or' => 'ଓଡ଼ିଆ',
        'kn' => 'ಕನ್ನಡ',
        'pa' => 'ਪੰਜਾਬੀ',
        'bn' => 'বাংলা'
    ],

    'languages_default' => [
        'en' => 'English',
        'hi' => 'हिंदी',
    ],

    'status' => ['pending' => '0', 'active' => '1', 'inactive' => '2'],

    'SMS_TEMPLATES' => [
        "sample" => 'Hi, Please spare a minute to share your valuable feedback of using our branch services . Click {$link} to share - L&T Financial Service',
        "OTP" => '{$otp} is the One Time Password (OTP) to 2FA Login of your SurveyCXM account. - QDegrees',
    ],

    'Survey_ids' => [
        "tp3" => 18,
        "tp6" => 19,
        "tp7" => 20,
        "tp8" => 21,
        "tp9" => 22,
        "tp10" => 23
    ],
    'Survey_type' => [
        18 => "tp3",
        19 => "tp6",
        20 => "tp7",
        21 => "tp8",
        22 => "tp9",
        23 => "tp10"
    ],

    'second_calling_status' => [
        0 => "Open",
        1 => "Assigned",
        2 => "WIP",
        3 => "Resolved",
        4 => "Auto Close",
        5 => "System Close",
        6 => "Not Contactable"
    ],


    'second_calling_attempt' => [
        0 => "Pending",
        1 => "Assigned",
        2 => "WIP",
        3 => "Resolved",
        4 => "Auto Close",
        5 => "System Close"
    ],

    'second_calling_response' => [
        0 => "Pending",
        1 => "Assigned",
        2 => "WIP",
        3 => "Resolved",
        4 => "Auto Close",
        5 => "System Close"
    ],

    'second_calling_response_root_cause' => [
        1 => "People",
        2 => "Product",
        3 => "Process",
        4 => "Technology - App/Website Related"
    ],

    'CODE' => [
        "TW" => 1,
        "PL" => 8,
        "HL" => 4,
        "FL" => 5,
        "SL" => 6,
        "SME" => 6,
        "ML" => 7,
        "CC" => 10,
        "FC" => 11,
        "T1" => 12,
        "T2" => 13,
        "T3" => 14,
        "T4" => 15,
        "T5" => 16,
        "T6" => 17,
        "T7" => 18,
        "SW" => 20,
        "SR" => 21,
        "SQ" => 22,
    ],

    // data: {
    //     labels: ["CJB","STR","SJE","ADR","CTY","NBM","BUP","JNR","LCK","EGM","COK","CCU","BDQ","GND","CHB"],
    //     // labels: {{ json_encode($top_branch_graph) }},
    //     datasets: [{
    //         label: 'Promoters',
    //         backgroundColor: "#09933B",
    //         data: {{ json_encode($promoter_graph) }},
    //     }, {
    //         label: 'Detractors',
    //         backgroundColor: "#F70808",
    //         data: {{ json_encode($detractor_graph) }},
    //     },{
    //         label: 'Passive',
    //         backgroundColor: "#F7EC08",
    //         data: {{ json_encode($passive_graph) }},
    //     }],
    // },

    'ratings' => [
        'en' => [
            '1' => 'Very Dissatisfied',
            '2' => 'Dissatisfied',
            '3' => 'Neutral',
            '4' => 'Satisfied',
            '5' => 'Very Satisfied',
        ],
        'hi' => [
            '1' => 'अत्यधिक असंतुष्ट',
            '2' => 'असंतुष्ट',
            '3' => 'निष्पक्ष',
            '4' => 'संतुष्ट',
            '5' => 'अत्यधिक संतुष्ट',
        ],
        'ta' => [
            '1' => 'மிக்கமனம்குறைதல்',
            '2' => 'திருப்தியற்ற',
            '3' => 'நடுநிலை',
            '4' => 'திருப்தி',
            '5' => 'மிக திருப்தி',
        ],
        'bn' => [
            '1' => 'অত্যন্ত অসন্তুষ্ট',
            '2' => 'অসন্তুষ্ট',
            '3' => 'নিরপেক্ষ',
            '4' => 'সন্তুষ্ট',
            '5' => 'খুব সন্তুষ্ট',
        ],
        'te' => [
            '1' => 'చాలా అసంతృప్తి',
            '2' => 'అసంతృప్తి',
            '3' => 'తటస్థ',
            '4' => 'సంతృప్తి చెందారు',
            '5' => 'చాలా సంతృప్తిగా ఉంది',
        ],
        'gu' => [
            '1' => 'ખૂબ જ અસંતુષ્ટ',
            '2' => 'અસંતુષ્ટ',
            '3' => 'તટસ્થ',
            '4' => 'સંતુષ્ટ',
            '5' => 'ખૂબ જ સંતોષ',
        ],
        'kn' => [
            '1' => 'ತುಂಬಾ ಅತೃಪ್ತಿ',
            '2' => 'ಅತೃಪ್ತರು',
            '3' => 'ತಟಸ್ಥ',
            '4' => 'ತೃಪ್ತಿ',
            '5' => 'ತುಂಬಾ ತೃಪ್ತಿ',
        ],
        'pa' => [
            '1' => 'ਬਹੁਤ ਅਸੰਤੁਸ਼ਟ',
            '2' => 'ਅਸੰਤੁਸ਼ਟ',
            '3' => 'ਨਿਰਪੱਖ',
            '4' => 'ਸੰਤੁਸ਼ਟ',
            '5' => 'ਬਹੁਤ ਸੰਤੁਸ਼ਟ',
        ],
        'as' => [
            '1' => 'অতি অসন্তুষ্ট',
            '2' => 'অসন্তুষ্ট',
            '3' => 'নিৰপেক্ষ',
            '4' => 'সন্তুষ্ট',
            '5' => 'অতি সন্তুষ্ট',
        ],
        'or' => [
            '1' => 'ବହୁତ ଅସନ୍ତୁଷ୍ଟ',
            '2' => 'ଅସନ୍ତୁଷ୍ଟ',
            '3' => 'ନିରପେକ୍ଷ',
            '4' => 'ସନ୍ତୁଷ୍ଟ',
            '5' => 'ବହୁତ ସନ୍ତୁଷ୍ଟ',
        ],
        'ml' => [
            '1' => 'തീരെ തൃപ്തികരമല്ല',
            '2' => 'തൃപ്തികരമല്ല',
            '3' => 'ഓക്കെ',
            '4' => 'സംതൃപ്തനാണ് ',
            '5' => 'വളരെ സംതൃപ്തനാണ്',
        ],
        'mr' => [
            '1' => 'अत्यंत असमाधानी',
            '2' => 'असमाधानी',
            '3' => 'तटस्थ',
            '4' => 'समाधानी',
            '5' => 'अतिशय समाधानी',
        ],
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

];
