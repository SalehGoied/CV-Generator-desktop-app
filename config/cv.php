<?php

return [

    /*
    |--------------------------------------------------------------------------
    | CV templates (keys stored on the CV model)
    |--------------------------------------------------------------------------
    |
    | Each key maps to a Blade view name: classic | modern
    | (resources/views/cv/templates/{view}.blade.php, cv/pdf/{view}.blade.php)
    |
    */
    'templates' => [
        'classic_pro' => ['label' => 'Classic Pro', 'view' => 'classic'],
        'modern_clean' => ['label' => 'Modern Clean', 'view' => 'modern'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Legacy / removed template keys → current key (for existing rows & imports)
    |--------------------------------------------------------------------------
    */
    'legacy_template_map' => [
        'classic' => 'classic_pro',
        'modern' => 'modern_clean',
        'sidebar' => 'classic_pro',
        'minimal' => 'classic_pro',
        'sidebar_ats' => 'classic_pro',
        'minimal_white' => 'classic_pro',
        'simple_ats' => 'classic_pro',
        'executive' => 'classic_pro',
        'corporate_pro' => 'classic_pro',
        'clean_lines' => 'classic_pro',
        'standard_cv' => 'classic_pro',
        'modern_edge' => 'modern_clean',
        'dev_portfolio' => 'modern_clean',
        'tech_stack' => 'modern_clean',
        'neo_cv' => 'modern_clean',
        'horizon' => 'modern_clean',
        'gradient_pro' => 'modern_clean',
        'smart_resume' => 'modern_clean',
        'digital_pro' => 'modern_clean',
    ],

];
