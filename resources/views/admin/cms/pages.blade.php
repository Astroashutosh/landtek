@extends('layout.admin.app')

@section('content')
<h3>CMS Pages</h3>

<div class="row">

<div class="col-md-3">
<a href="{{ route('cms.builder','home') }}"
 class="btn btn-primary w-100 mb-3">Home Page</a>
</div>

<div class="col-md-3">
<a href="{{ route('cms.builder','about') }}"
 class="btn btn-info w-100 mb-3">About Page</a>
</div>

<div class="col-md-3">
<a href="{{ route('cms.builder','contact') }}"
 class="btn btn-warning w-100 mb-3">Contact Page</a>
</div>

</div>
@endsection
