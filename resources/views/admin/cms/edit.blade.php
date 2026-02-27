@extends('layout.admin.app')

@section('content')
<style>
/* ===== CKEditor Content Area Fix ===== */
.ck-editor__editable {
    background: #ffffff !important;
    color: #000000 !important;
}

/* 🔥 FIX HEADING COLORS INSIDE EDITOR */
.ck-editor__editable h1,
.ck-editor__editable h2,
.ck-editor__editable h3,
.ck-editor__editable h4,
.ck-editor__editable h5,
.ck-editor__editable h6 {
    color: #000000 !important;
}

/* Paragraph */
.ck-editor__editable p {
    color: #000000 !important;
}

/* List items */
.ck-editor__editable li {
    color: #000000 !important;
}
</style>
<div class="container-fluid">

<div class="d-flex justify-content-between">
<h3 class="mb-3">
  Edit CMS Section – {{ strtoupper($row->section) }}
</h3>
<a href="{{ route('cms.builder.list', $row->page) }}"
     class="btn btn-primary">
  ⬅️ Back
  </a>

</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST"
 action="{{ route('cms.builder.update',$row->id) }}">
@csrf

<input type="hidden" name="page" value="{{ $row->page }}">
<input type="hidden" name="section" value="{{ $row->section }}">

<div id="sectionsWrapper"></div>

<button class="btn btn-success mt-3">UPDATE</button>
</form>

</div>
@endsection



@section('scripts')

@php
  $contentData = $content ?? [];
@endphp

<script>
const schema = @json($schema);
const existingContent = @json($contentData);
let sectionIndex = 0;

/* ================= FIELD RENDER ================= */
function renderField(def, name, label, value=''){

    if(def.type === 'text'){
        return `<label>${label}</label>
        <input class="form-control mb-2"
         name="${name}" value="${value ?? ''}">`;
    }

    if(def.type === 'textarea'){
        return `<label>${label}</label>
        <textarea class="form-control mb-2"
         name="${name}">${value ?? ''}</textarea>`;
    }

    if(def.type === 'editor'){
        return `<label>${label}</label>
        <textarea class="form-control mb-2 cms-editor"
         name="${name}">${value ?? ''}</textarea>`;
    }

    if(def.type === 'list'){
        return `<label>${label}</label>
        <textarea class="form-control mb-2"
         name="${name}">${value ?? ''}</textarea>`;
    }

    if(def.type === 'image'){
        let id = name.replace(/[\[\]]/g,'_');
        let img = value
          ? `<img src="${value}" class="img-preview mb-2" style="max-width:200px;">`
          : `<img class="img-preview mb-2" style="display:none;max-width:200px;">`;

        return `<label>${label}</label>
        <input type="hidden" name="${name}" id="${id}" value="${value ?? ''}">
        <input type="file"
         class="form-control mb-2 image-upload"
         data-target="${id}">
        ${img}`;
    }

    if(def.type === 'repeater'){
        return `<div class="repeater-box border p-2 mb-3">
          <h5>${label}</h5>

          <div class="repeater-items"
           data-name="${name}"
           data-fields='${JSON.stringify(def.fields)}'
           data-values='${JSON.stringify(value ?? [])}'></div>

          <button type="button"
           class="btn btn-sm btn-info add-repeater">
            + Add Item
          </button>
        </div>`;
    }

    return '';
}

/* ================= BUILD FORM ================= */
function buildForm(){
    let html = '';

    for(const key in schema.fields){
        html += renderField(
            schema.fields[key],
            `content[${key}]`,
            key,
            existingContent[key] ?? ''
        );
    }

    document.getElementById('sectionsWrapper').innerHTML = html;
}

/* ================= LOAD REPEATERS ================= */
function loadRepeaters(){
    document.querySelectorAll('.repeater-items').forEach(box => {

        let values = JSON.parse(box.dataset.values || '[]');
        let base   = box.dataset.name;
        let fields = JSON.parse(box.dataset.fields);

        values.forEach((row,i)=>{
            let html = `<div class="card p-3 mb-2 repeater-item">`;
            for(const f in fields){
                html += renderField(
                    fields[f],
                    `${base}[${i}][${f}]`,
                    f,
                    row[f] ?? ''
                );
            }
            html += `<button type="button"
             class="btn btn-sm btn-danger remove-item mt-2">Remove</button></div>`;
            box.insertAdjacentHTML('beforeend', html);
        });
    });
}

/* ================= EVENTS ================= */
document.addEventListener('click', function(e){

    if(e.target.classList.contains('add-repeater')){
        let box = e.target.previousElementSibling;
        let base = box.dataset.name;
        let fields = JSON.parse(box.dataset.fields);
        let index = box.children.length;

        let html = `<div class="card p-3 mb-2 repeater-item">`;
        for(const f in fields){
            html += renderField(
                fields[f],
                `${base}[${index}][${f}]`,
                f
            );
        }
        html += `<button type="button"
         class="btn btn-sm btn-danger remove-item mt-2">Remove</button></div>`;

        box.insertAdjacentHTML('beforeend', html);
        setTimeout(initEditors,200);
    }

    if(e.target.classList.contains('remove-item')){
        e.target.closest('.repeater-item').remove();
    }
});

/* ================= IMAGE UPLOAD ================= */
document.addEventListener('change', function(e){
    if(!e.target.classList.contains('image-upload')) return;

    let input = e.target;
    let target = document.getElementById(input.dataset.target);
    let preview = input.nextElementSibling;

    let fd = new FormData();
    fd.append('file', input.files[0]);
    fd.append('_token','{{ csrf_token() }}');

    fetch('{{ route("cms.builder.upload") }}',{
        method:'POST',
        body:fd
    })
    .then(r=>r.json())
    .then(r=>{
        target.value = r.url;
        preview.src = r.url;
        preview.style.display = 'block';
    });
});

/* ================= INIT ================= */
document.addEventListener('DOMContentLoaded', function(){
    buildForm();
    loadRepeaters();
    setTimeout(initEditors,200);
});
</script>

{{-- CKEDITOR --}}
<script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
<script>
function initEditors(){
    document.querySelectorAll('.cms-editor').forEach(el=>{
        if(el.classList.contains('ck-loaded')) return;
        ClassicEditor.create(el).then(()=>{
            el.classList.add('ck-loaded');
        });
    });
}
</script>
@endsection
