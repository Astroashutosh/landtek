<?php

use App\Models\cms;

// if(!function_exists('cms_section')){
//     function cms_section($page, $section){
//         $row = cms::where([
//             'page'    => $page,
//             'section' => $section,
//             'block'   => 'data',
//             'is_active' => 1
//         ])->first();

//         return $row ? json_decode($row->content, true) : [];
//     }
// }

if (!function_exists('cms_section')) {

    function cms_section($page, $section, $role = null)
    {
        $query = Cms::where([
            'page'      => $page,
            'section'   => $section,
            'block'     => 'data',
            'is_active' => 1
        ]);

        // Role filter (optional)
        if ($role) {
            $query->where('role', $role);
        }

        $row = $query->first();

        if (!$row) {
            return [];
        }

        $data = json_decode($row->content, true);

        return is_array($data) ? $data : [];
    }
}