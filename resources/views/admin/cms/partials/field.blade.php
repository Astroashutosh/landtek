<label>{{ ucfirst($name) }}</label>

@if($field['type']=='text')
<input class="form-control mb-2" name="{{ $name }}" value="{{ $value }}">

@if($field['type']=='textarea')
<textarea class="form-control mb-2" name="{{ $name }}">{{ $value }}</textarea>

@if($field['type']=='editor')
<textarea class="form-control ckeditor" name="{{ $name }}">{!! $value !!}</textarea>

@if($field['type']=='image')
<input type="file" class="image-upload" data-target="{{ $name }}">
<input type="hidden" name="{{ $name }}" value="{{ $value }}">
<img src="{{ asset($value) }}" style="max-width:100px">
@endif
