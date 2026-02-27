@php
$data = json_decode($section->content,true) ?? [];
$type = $data['_type'] ?? 'hero';
$schema = $schemas[$type];
@endphp

<div class="box section mb-3">
<input type="hidden" name="sections[{{$i}}][key]" value="{{ $section->section }}">
<input type="hidden" name="sections[{{$i}}][content][_type]" value="{{ $type }}">

<h4>{{ $schema['label'] }}</h4>

@if(isset($schema['repeatable']))
  @include('manage.admin.general.cms.partials.repeater',[
    'i'=>$i,
    'schema'=>$schema,
    'items'=>$data['items'] ?? []
  ])
@else
  @foreach($schema['fields'] as $name=>$field)
    @include('manage.admin.general.cms.partials.field',[
      'name'=>"sections[$i][content][$name]",
      'field'=>$field,
      'value'=>$data[$name] ?? ''
    ])
  @endforeach
@endif

</div>
