<?php

return [

    /*
    | Which engine compares your CV with job descriptions.
    |
    | 'demo' - free keyword matcher, no API key needed (the default)
    |
    | A Claude (AI) engine can be added later; it will be switched on here.
    */
    'matcher' => env('CV_MATCHER', 'demo'),

];
