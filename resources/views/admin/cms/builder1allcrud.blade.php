@extends('layout.admin.app')

@section('content')
<div class="container-fluid">

<h3 class="mb-3">CMS Builder – {{ strtoupper($page) }}</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- ===== SECTION SELECTOR ===== --}}
<div class="d-flex align-items-center gap-2 mb-3">

    <select id="sectionSelector" class="form-select w-auto">
        <option value="">Select Section</option>
        @foreach($schemas as $key => $schema)
            <option value="{{ $key }}">
                {{ $schema['label'] }} ({{ $key }})
            </option>
        @endforeach
    </select>

    <button class="btn btn-success" id="addSectionBtn">
        + Add Section
    </button>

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

/* ================= ADD SECTION ================= */
document.getElementById('addSectionBtn').onclick = function () {

    let selector   = document.getElementById('sectionSelector');
    let sectionKey = selector.value;

    if(!sectionKey || !schemas[sectionKey]){
        alert('Please select a section');
        return;
    }

    let schema = schemas[sectionKey];
    let fieldsHtml = '';

    for (const field in schema.fields) {
        fieldsHtml += renderField(
            schema.fields[field],
            `sections[${sectionIndex}][content][${field}]`,
            field
        );
    }

    let html = `
    <div class="card mb-3 section-box">
      <div class="card-header d-flex justify-content-between">
        <strong>${schema.label}</strong>
        <button type="button" class="btn btn-danger btn-sm remove-section">X</button>
      </div>
      <div class="card-body">
        <input type="hidden"
         name="sections[${sectionIndex}][key]"
         value="${sectionKey}">
        ${fieldsHtml}
      </div>
    </div>`;

    document.getElementById('sectionsWrapper')
      .insertAdjacentHTML('beforeend', html);

    sectionIndex++;
    selector.value = '';
};

/* ================= FIELD RENDERER ================= */
function renderField(def, name, label){

    if(def.type === 'text'){
        return `
        <label>${label}</label>
        <input class="form-control mb-2" name="${name}">`;
    }

    if(def.type === 'textarea'){
        return `
        <label>${label}</label>
        <textarea class="form-control mb-2" name="${name}"></textarea>`;
    }

    if(def.type === 'image'){
        let id = name.replace(/[\[\]]/g,'_');
        return `
        <label>${label}</label>
        <input type="hidden" name="${name}" id="${id}">
        <input type="file"
         class="form-control mb-2 image-upload"
         data-target="${id}">
        <img class="img-preview mb-2"
         style="max-width:200px;display:none;">`;
    }

    if(def.type === 'editor'){
        return `
        <label>${label}</label>
        <textarea class="form-control mb-2 editor" name="${name}"></textarea>`;
    }

    if(def.type === 'list'){
        return `
        <label>${label} (comma separated)</label>
        <input class="form-control mb-2" name="${name}">`;
    }

    /* ===== REPEATER ===== */
    if(def.type === 'repeater'){
        return `
        <div class="repeater-box border p-2 mb-3">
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

/* ================= ADD REPEATER ITEM ================= */
document.addEventListener('click', function(e){

    if(!e.target.classList.contains('add-repeater')) return;

    let wrapper = e.target.previousElementSibling;
    let base    = wrapper.dataset.name;
    let fields  = JSON.parse(wrapper.dataset.fields);
    let index   = wrapper.children.length;

    let html = `<div class="card p-3 mb-2 border repeater-item">`;

    for(const f in fields){
        html += renderField(
            fields[f],
            `${base}[${index}][${f}]`,
            f
        );
    }

    html += `
      <button type="button"
       class="btn btn-sm btn-danger remove-item mt-2">Remove</button>
    </div>`;

    wrapper.insertAdjacentHTML('beforeend', html);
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

    let fileInput = e.target;
    let target    = document.getElementById(fileInput.dataset.target);
    let preview   = fileInput.nextElementSibling;

    let formData = new FormData();
    formData.append('file', fileInput.files[0]);
    formData.append('_token', '{{ csrf_token() }}');

    fetch('{{ route("cms.builder.upload") }}', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        target.value = res.url;
        preview.src = res.url;
        preview.style.display = 'block';
    })
    .catch(() => alert('Image upload failed'));
});
</script>
@endsection







{{-- 
@section('scripts')
<script>
const schemas = @json($schemas);
let sectionIndex = 0;

// Add section button
document.getElementById('addSectionBtn').onclick = function () {

    let sectionKey = prompt(
        "Enter section key\nExample: hero, about, services"
    );

    if(!sectionKey || !schemas[sectionKey]){
        alert('Invalid section key');
        return;
    }

    let schema = schemas[sectionKey];
    let fieldsHtml = '';

    for (const field in schema.fields) {

        let type = schema.fields[field].type;

        if(type === 'textarea'){
            fieldsHtml += `
            <label>${field}</label>
            <textarea class="form-control mb-2"
             name="sections[${sectionIndex}][content][${field}]"></textarea>`;
        }
        else{
            fieldsHtml += `
            <label>${field}</label>
            <input class="form-control mb-2"
             name="sections[${sectionIndex}][content][${field}]">`;
        }
    }

    let template = document.getElementById('sectionTemplate').innerHTML
        .replace('{label}', schema.label)
        .replace('{key}', sectionKey)
        .replace('{index}', sectionIndex)
        .replace('{fields}', fieldsHtml);

    document.getElementById('sectionsWrapper')
        .insertAdjacentHTML('beforeend', template);

    sectionIndex++;
};

// Remove section
document.addEventListener('click', function(e){
    if(e.target.classList.contains('remove-section')){
        e.target.closest('.section-box').remove();
    }
});
</script>
@endsection --}}