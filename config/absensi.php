<?php

return [

    'hari_kerja' => array_values(array_filter(array_map(
        'intval',
        explode(',', (string) env('ABSENSI_HARI_KERJA', '1,2,3,4,5'))
    ))),

    'jam_masuk' => env('ABSENSI_JAM_MASUK', '08:00'),

];