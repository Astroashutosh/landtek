{{-- @extends('layout.admin.app')
@section('title') | {{ $page_title }} @endsection
@section('content')

<div class="content-header">
  <h4 class="page-title">{{ $page_title }}</h4>
</div>

<section class="content">
<div class="box">
<div class="box-header">
  <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#cmsModal">
    + Add CMS
  </button>
</div>

<div class="box-body">
<table class="table table-bordered">
<thead>
<tr>
  <th>Page</th>
  <th>Section</th>
  <th>Block</th>
  <th>Type</th>
  <th>Status</th>
  <th>Action</th>
</tr>
</thead>
<tbody>
@foreach($rows as $r)
<tr>
<td>{{ $r->page }}</td>
<td>{{ $r->section }}</td>
<td>{{ $r->block }}</td>
<td>{{ $r->type }}</td>
<td>{!! $r->is_active ? '✅' : '❌' !!}</td>
<td>
  <a href="{{ route('admin.cms.edit',$r->id) }}" class="btn btn-info btn-sm">Edit</a>
</td>
</tr>
@endforeach
</tbody>
</table>
</div>
</div>
</section>


@include('manage.admin.general.cms.modal')
@endsection


@section('scripts')
<script>
$("#cmsForm").submit(function(e){
e.preventDefault();
var fd = new FormData(this);

$.ajax({
  url:"{{ route('cms.store') }}",
  type:"POST",
  data:fd,
  contentType:false,
  processData:false,
  success:function(resp){
    resp = JSON.parse(resp);
    if(resp.valid==1){
      redirect_notify(resp.msg,"",resp.url,"success");
    }
  }
});
});
</script>
@endsection --}}

@extends('layout.admin.app')

@section('content')

<form method="post" action="{{ route('cms.home.save') }}">
@csrf

{{-- ================= HERO ================= --}}
@php
$hero = json_decode($cms['hero'] ?? '{}', true);
@endphp

<div class="box">
  <div class="box-header"><h4>Hero Section</h4></div>
  <div class="box-body">

    <input class="form-control mb-2"
      name="sections[hero][title]"
      placeholder="Hero Title"
      value="{{ $hero['title'] ?? '' }}">

    <input class="form-control mb-2"
      name="sections[hero][subtitle]"
      placeholder="Hero Subtitle"
      value="{{ $hero['subtitle'] ?? '' }}">

    <input class="form-control mb-2"
      name="sections[hero][button_text]"
      placeholder="Button Text"
      value="{{ $hero['button_text'] ?? '' }}">

    <input class="form-control mb-2"
      name="sections[hero][button_link]"
      placeholder="Button Link"
      value="{{ $hero['button_link'] ?? '' }}">

  </div>
</div>

{{-- ================= SERVICES ================= --}}
@php
$services = json_decode($cms['services'] ?? '{"items":[]}', true);
@endphp

<div class="box">
  <div class="box-header"><h4>Services</h4></div>
  <div class="box-body" id="servicesRepeater">

@foreach($services['items'] as $i=>$s)
<div class="row mb-2 service-item">
  <div class="col-md-3">
    <input class="form-control"
     name="sections[services][items][{{$i}}][title]"
     placeholder="Title"
     value="{{ $s['title'] }}">
  </div>
  <div class="col-md-4">
    <input class="form-control"
     name="sections[services][items][{{$i}}][desc]"
     placeholder="Description"
     value="{{ $s['desc'] }}">
  </div>
  <div class="col-md-3">
    <input class="form-control"
     name="sections[services][items][{{$i}}][icon]"
     placeholder="Icon class"
     value="{{ $s['icon'] }}">
  </div>
  <div class="col-md-2">
    <button type="button" class="btn btn-danger remove">X</button>
  </div>
</div>
@endforeach

<button type="button" class="btn btn-success" id="addService">+ Add Service</button>

  </div>
</div>

{{-- ================= ABOUT ================= --}}
@php
$about = json_decode($cms['about'] ?? '{}', true);
@endphp

<div class="box">
  <div class="box-header"><h4>About Section</h4></div>
  <div class="box-body">

<textarea name="sections[about][content]" class="form-control ckeditor" rows="6">
{!! $about['content'] ?? '' !!}
</textarea>

  </div>
</div>

<div class="text-center">
  <button class="btn btn-primary btn-lg">SAVE ALL</button>
</div>

</form>
@endsection


@section('scripts')
<script>
let index = {{ count($services['items']) }};

document.getElementById('addService').onclick = function(){
    let html = `
<div class="row mb-2 service-item">
 <div class="col-md-3">
   <input class="form-control"
    name="sections[services][items][${index}][title]"
    placeholder="Title">
 </div>
 <div class="col-md-4">
   <input class="form-control"
    name="sections[services][items][${index}][desc]"
    placeholder="Description">
 </div>
 <div class="col-md-3">
   <input class="form-control"
    name="sections[services][items][${index}][icon]"
    placeholder="Icon class">
 </div>
 <div class="col-md-2">
   <button type="button" class="btn btn-danger remove">X</button>
 </div>
</div>`;
 document.getElementById('servicesRepeater')
   .insertAdjacentHTML('beforeend',html);
 index++;
};

document.addEventListener('click',function(e){
 if(e.target.classList.contains('remove')){
   e.target.closest('.service-item').remove();
 }
});
</script>
@endsection
