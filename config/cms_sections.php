<?php

// return [

//     /*
//     |--------------------------------------------------------------------------
//     | HERO SECTION
//     |--------------------------------------------------------------------------
//     */
//     'hero' => [
//         'label' => 'Hero Section',
//         'fields' => [
//             'title' => [
//                 'type' => 'text',
//                 'label' => 'Main Title'
//             ],
//             'subtitle' => [
//                 'type' => 'textarea',
//                 'label' => 'Sub Title'
//             ],
//             'bg_image' => [
//                 'type' => 'image',
//                 'label' => 'Background Image'
//             ],
//             'button_text' => [
//                 'type' => 'text',
//                 'label' => 'Button Text'
//             ],
//             'button_link' => [
//                 'type' => 'text',
//                 'label' => 'Button Link'
//             ],
//         ]
//     ],

//     /*
//     |--------------------------------------------------------------------------
//     | SERVICES / CARDS SECTION
//     |--------------------------------------------------------------------------
//     */
//     'services' => [
//         'label' => 'Services / Cards',
//         'repeatable' => true,
//         'fields' => [
//             'title' => [
//                 'type' => 'text',
//                 'label' => 'Title'
//             ],
//             'desc' => [
//                 'type' => 'textarea',
//                 'label' => 'Description'
//             ],
//             'icon' => [
//                 'type' => 'text',
//                 'label' => 'Icon Class'
//             ],
//             'image' => [
//                 'type' => 'image',
//                 'label' => 'Image'
//             ],
//         ]
//     ],

//     /*
//     |--------------------------------------------------------------------------
//     | SLIDER SECTION
//     |--------------------------------------------------------------------------
//     */
//     'slider' => [
//         'label' => 'Slider',
//         'repeatable' => true,
//         'fields' => [
//             'tag' => [
//                 'type' => 'text',
//                 'label' => 'Tag (Premium / Advance)'
//             ],
//             'title' => [
//                 'type' => 'text',
//                 'label' => 'Title'
//             ],
//             'features' => [
//                 'type' => 'list',
//                 'label' => 'Features (One per line)'
//             ],
//             'image' => [
//                 'type' => 'image',
//                 'label' => 'Slide Image'
//             ],
//         ]
//     ],

//     /*
//     |--------------------------------------------------------------------------
//     | TEXT / EDITOR SECTION
//     |--------------------------------------------------------------------------
//     */
//     'text' => [
//         'label' => 'Text / Editor',
//         'fields' => [
//             'content' => [
//                 'type' => 'editor',
//                 'label' => 'Content'
//             ]
//         ]
//     ],

//     /*
//     |--------------------------------------------------------------------------
//     | IMAGE GALLERY
//     |--------------------------------------------------------------------------
//     */
//     'gallery' => [
//         'label' => 'Image Gallery',
//         'repeatable' => true,
//         'fields' => [
//             'image' => [
//                 'type' => 'image',
//                 'label' => 'Gallery Image'
//             ]
//         ]
//     ],

//     /*
//     |--------------------------------------------------------------------------
//     | CUSTOM SECTION (FLEXIBLE)
//     |--------------------------------------------------------------------------
//     */
//     'custom' => [
//         'label' => 'Custom Section',
//         'fields' => [
//             'heading' => [
//                 'type' => 'text',
//                 'label' => 'Heading'
//             ],
//             'description' => [
//                 'type' => 'textarea',
//                 'label' => 'Description'
//             ]
//         ]
//     ],

// ];



return [

 'hero' => [
   'label' => 'Hero Section',
   'fields' => [
    'role' => ['type'=>'text'], 
     'title' => ['type'=>'text'],
     'subtitle' => ['type'=>'textarea'],
     'description' => ['type'=>'editor'],

     'bg_image' => ['type'=>'image'],
 
   ]
 ],

//  'cards' => [
//    'label' => 'Cards / Services',
//    'repeatable' => true,
//    'fields' => [
//     'role' => ['type'=>'text'], 
//      'title' => ['type'=>'text'],
//      'desc' => ['type'=>'textarea'],
//      'icon' => ['type'=>'text'],
//      'image' => ['type'=>'image'],
//    ]
//  ],

 'cards' => [
    'label' => 'Multiple Cards',
    'fields' => [
      'role' => ['type'=>'text'], 
        'items' => [
            'type' => 'repeater',
            'fields' => [
                'title' => ['type'=>'text'],
                'description' => ['type'=>'textarea'],
                'icon' => ['type'=>'text'],
                'bg_class' => ['type'=>'image'],
                'link' => ['type'=>'text'],
            ]
        ]
    ]
],

'loan_tabs' => [
    'label' => 'Loans Tabs Section',
    'fields' => [
        'role' => ['type' => 'text'],

        'tabs' => [
            'type' => 'repeater',
            'fields' => [
                'tab_title' => ['type' => 'text'],
                'image' => ['type' => 'image'],
                'heading' => ['type' => 'text'],
                'description' => ['type' => 'editor'],
                'button_text' => ['type' => 'text'],
                'button_link' => ['type' => 'text'],
            ]
        ]
    ]
],

'loan_process' => [
    'label' => 'Loan Process Section',
    'fields' => [

        'heading' => ['type'=>'text'],

        'slides' => [
            'type' => 'repeater',
            'fields' => [
                'image' => ['type'=>'image']
            ]
        ],

        'features' => [
            'type' => 'repeater',
            'fields' => [
                'title' => ['type'=>'text'],
                'description' => ['type'=>'textarea']
            ]
        ],

        'button_text' => ['type'=>'text'],
        'button_link' => ['type'=>'text'],
    ]
],
'bank_smart' => [
    'label' => 'Bank Smarter Section',
    'fields' => [
        'heading' => ['type'=>'text'],
        'description' => ['type'=>'editor'],

        'images' => [
            'type' => 'repeater',
            'fields' => [
                'image' => ['type'=>'image']
            ]
        ],
    ]
],
'exterior_ladder' => [
  'label' => 'Exterior Protection (Comparison Slider)',
  'fields' => [
    'role' => ['type'=>'text'], 
    'heading' => ['type'=>'text'],
    'subheading' => ['type'=>'text'],

    'slides' => [
      'type'=>'repeater',
      'fields'=>[
        // LEFT
        'left_tag' => ['type'=>'text'],
        'left_title' => ['type'=>'text'],
        'left_features' => ['type'=>'list'],
        'left_warranty' => ['type'=>'text'],
        'left_coverage' => ['type'=>'text'],
        'left_packs' => ['type'=>'list'],
        'left_image' => ['type'=>'image'],

        // RIGHT
        'right_tag' => ['type'=>'text'],
        'right_title' => ['type'=>'text'],
        'right_features' => ['type'=>'list'],
        'right_warranty' => ['type'=>'text'],
        'right_coverage' => ['type'=>'text'],
        'right_packs' => ['type'=>'list'],
        'right_image' => ['type'=>'image'],
      ]
    ]
  ]
],



'luxury_slider' => [
    'label' => 'Luxury Product Slider',
    'fields' => [
'role' => ['type'=>'text'], 
        // ✅ ADD THESE
        // 'heading' => ['type' => 'text'],
        // 'subheading' => ['type' => 'textarea'],

        'slides' => [
            'type' => 'repeater',
            'fields' => [
                'tag' => ['type' => 'text'],
                'title' => ['type' => 'text'],
                'description' => ['type' => 'textarea'],
                'features' => ['type' => 'list'],
                'coverage' => ['type' => 'text'],
                'pack_size' => ['type' => 'text'],
                'image' => ['type' => 'image'],
            ]
        ]
    ]
],


 'gallery' => [
   'label' => 'Gallery',
  //  'repeatable' => true,
   'fields' => [
    'role' => ['type'=>'text'], 
      'Images' => [
            'type' => 'repeater',
            'fields' => [
               
                'image' => ['type' => 'image'],
            ]
        ]
   ]
 ],

 'text' => [
   'label' => 'Text / Editor',
   'fields' => [
    'role' => ['type'=>'text'], 
     'content' => ['type'=>'editor']
   ]
 ]

];
