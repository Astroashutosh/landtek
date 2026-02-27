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

<h3 class="mb-3">CMS Builder – {{ strtoupper($page) }}</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- SECTION SELECT --}}
<div class="d-flex gap-2 mb-3">
    <select id="sectionSelector" class="form-select w-auto">
        <option value="">Select Section</option>
        @foreach($schemas as $key=>$schema)
            <option value="{{ $key }}">
                {{ $schema['label'] }} ({{ $key }})
            </option>
        @endforeach
    </select>

    <button type="button" class="btn btn-success" id="addSectionBtn">
        + Add Section
    </button>

<a href="{{ route('cms.builder.list', $page) }}"
     class="btn btn-primary">
 ⬅️  Back
  </a>

</div>

<form method="POST" action="{{ route('cms.builder.save') }}">
@csrf
<input type="hidden" name="page" value="{{ $page }}">

<div id="sectionsWrapper"></div>

<button class="btn btn-warning btn-lg mt-3">SAVE PAGE</button>
</form>

</div>
@endsection


@section('scripts')
<script>
const schemas = @json($schemas);
let sectionIndex = 0;

/* ================= FIELD RENDER ================= */
function renderField(def, name, label){

    if(def.type === 'text'){
        return `<label>${label}</label>
        <input class="form-control mb-2" name="${name}">`;
    }

    if(def.type === 'textarea'){
        return `<label>${label}</label>
        <textarea class="form-control mb-2" name="${name}"></textarea>`;
    }

    if(def.type === 'editor'){
        return `<label>${label}</label>
        <textarea class="form-control mb-2 cms-editor"
          name="${name}" rows="6"></textarea>`;
    }

    if(def.type === 'list'){
        return `<label>${label} (one per line)</label>
        <textarea class="form-control mb-2"
          name="${name}"
          placeholder="Line 1&#10;Line 2"></textarea>`;
    }

    if(def.type === 'image'){
        let id = name.replace(/[\[\]]/g,'_');
        return `<label>${label}</label>
        <input type="hidden" name="${name}" id="${id}">
        <input type="file"
          class="form-control mb-2 image-upload"
          data-target="${id}">
        <img class="img-preview mb-2"
          style="max-width:200px;display:none;">`;
    }

    if(def.type === 'repeater'){
        return `<div class="repeater-box border p-2 mb-3">
          <h5>${label}</h5>

          <div class="repeater-items"
            data-name="${name}"
            data-fields='${JSON.stringify(def.fields)}'></div>

          <button type="button"
            class="btn btn-sm btn-info add-repeater">
            + Add Item
          </button>
        </div>`;
    }

    return '';
}

/* ================= ADD SECTION ================= */
document.getElementById('addSectionBtn').onclick = function(){

    let key = document.getElementById('sectionSelector').value;
    if(!key || !schemas[key]){
        alert('Select a section');
        return;
    }

    let schema = schemas[key];
    let fieldsHtml = '';

    for(const f in schema.fields){
        fieldsHtml += renderField(
            schema.fields[f],
            `sections[${sectionIndex}][content][${f}]`,
            f
        );
    }

    let html = `
    <div class="card mb-3 section-box">
      <div class="card-header d-flex justify-content-between">
        <strong>${schema.label}</strong>
        <button type="button"
          class="btn btn-danger btn-sm remove-section">X</button>
      </div>
      <div class="card-body">
        <input type="hidden"
          name="sections[${sectionIndex}][key]"
          value="${key}">
        ${fieldsHtml}
      </div>
    </div>`;

    document.getElementById('sectionsWrapper')
      .insertAdjacentHTML('beforeend', html);

    sectionIndex++;
    setTimeout(initEditors,200);
};

/* ================= ADD REPEATER ITEM ================= */
document.addEventListener('click', function(e){

    if(!e.target.classList.contains('add-repeater')) return;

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
      class="btn btn-sm btn-danger remove-item mt-2">
      Remove</button></div>`;

    box.insertAdjacentHTML('beforeend', html);
    setTimeout(initEditors,200);
});

/* ================= REMOVE ================= */
document.addEventListener('click', function(e){
    if(e.target.classList.contains('remove-section')){
        e.target.closest('.section-box').remove();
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
    fd.append('_token', '{{ csrf_token() }}');

    fetch('{{ route("cms.builder.upload") }}',{
        method:'POST',
        body:fd
    })
    .then(res=>res.json())
    .then(res=>{
        target.value = res.url;
        preview.src = res.url;
        preview.style.display = 'block';
    });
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
        }).catch(e=>console.error(e));
    });
}
</script>
@endsection
