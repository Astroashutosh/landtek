<?php

namespace App\Http\Controllers;

// use App\Http\Controllers\Controller;
use App\Models\cms;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsBuilderController extends Controller
{
//     public function index($page)
// {
//     $schemas = config('cms_sections');

//     $sections = \App\Models\cms::where('page', $page)
//         ->orderBy('sort_order')
//         ->get()
//         ->map(function ($row) {
//             return [
//                 'id' => $row->id,
//                 'section' => $row->section,
//                 'identifier' => $row->identifier,
//                 'content' => json_decode($row->content, true),
//             ];
//         });

//     return view(
//         'admin.cms.builder',
//         compact('page','schemas','sections')
//     );
// }

    /* ================= ADD PAGE ================= */
    public function index($page)
    {
        $schemas = config('cms_sections');
        return view('admin.cms.builder', compact('page','schemas'));
    }
public function save(Request $r)
{
    foreach ($r->sections as $order => $sec) {

        // 🔥 AUTO IDENTIFIER (NO INPUT REQUIRED)
        $identifier = Str::slug(
            $r->page.'-'.$sec['key'].'-'.$order.Str::random(2),
            '_'
        );
// dd($identifier);
        // optional role
        $role = $sec['content']['role'] ?? null;
        unset($sec['content']['role']);

        cms::create([
            'page'       => $r->page,
            'section'    => $sec['key'],
            'identifier' => $identifier,
            'role'       => $role,
            'block'      => 'data',
            'type'       => 'json',
            'content'    => json_encode($sec['content']),
            'sort_order' => $order,
            'is_active'  => 1
        ]);
    }

    return back()->with('success','Section Added');
}


    /* ================= LIST ================= */
    public function list($page)
    {
        $rows = cms::where('page',$page)
            ->orderBy('sort_order')
            ->get();

        return view('admin.cms.list', compact('rows','page'));
    }

    /* ================= EDIT ================= */
public function edit($id)
{
    $row = cms::findOrFail($id);

    $schemas = config('cms_sections');
    $schema  = $schemas[$row->section] ?? null;

    if(!$schema){
        abort(404,'Schema not found');
    }

    $content = json_decode($row->content,true);
// dd($row->role);
    // ✅ IMPORTANT
    $content['role'] = $row->role;


    return view(
        'admin.cms.edit',
        compact('row','schema','content')
    );
}

// public function update(Request $r, $id)
// {
//     cms::findOrFail($id)->update([
//         'content' => json_encode($r->content)
//     ]);

//     return redirect()
//         ->route('cms.builder.list',$r->page)
//         ->with('success','Section Updated Successfully');
// }

public function update(Request $r, $id)
{
    $row = cms::findOrFail($id);

    $content = $r->content;

    // 🔑 Update identifier / role if present
    if(isset($content['identifier'])){
        $row->identifier = $content['identifier'];
        unset($content['identifier']);
    }

    if(isset($content['role'])){
        $row->role = $content['role'];
        unset($content['role']);
    }

    $row->content = json_encode($content);
    $row->save();

    return redirect()
        ->route('cms.builder.list',$r->page)
        ->with('success','Section Updated Successfully');
}




public function upload(Request $r)
{
    if (!$r->hasFile('file')) {
        return response()->json(['error' => 'No file'], 422);
    }

    $file = $r->file('file');
    $name = time() . '_' . $file->getClientOriginalName();

    // ✅ Correct folder
   $file->move(public_path('front_asset/images'), $name);

return response()->json([
    'url' => asset('front_asset/images/' . $name)
]);

}

    /* ================= DELETE ================= */
    public function delete($id)
    {
        cms::findOrFail($id)->delete();
        return back()->with('success','Section Deleted');
    }
}
