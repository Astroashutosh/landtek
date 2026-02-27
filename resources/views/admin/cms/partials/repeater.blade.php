<div class="repeater">

@foreach($items as $k=>$item)
<div class="card mb-2 p-2">
@foreach($schema['fields'] as $f=>$def)
@include('manage.admin.cms.partials.field',[
  'name'=>"sections[$i][content][items][$k][$f]",
  'field'=>$def,
  'value'=>$item[$f] ?? ''
])
@endforeach
<button type="button" class="btn btn-danger remove" style="width: 100px;">Remove</button>
</div>
@endforeach

<button type="button" class="btn btn-secondary addItem">+ Add Item</button>
</div>
