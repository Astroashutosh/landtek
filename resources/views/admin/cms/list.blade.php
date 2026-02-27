@extends('layout.admin.app')

@section('content')

<link rel="stylesheet"
 href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">


<div class="container-fluid">

{{-- HEADER + ADD BUTTON --}}
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>CMS Sections – {{ strtoupper($page) }}</h3>

  <a href="{{ route('cms.builder.index', $page) }}"
     class="btn btn-success">
     + Add Section
  </a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
  <div class="card-body">
    <table id="cmsTable" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th width="80">ID</th>
          <th>Section Key</th>
          <th>Role</th>
          <th width="160">Action</th>
        </tr>
      </thead>

      <tbody>
        @php
      $i=1;
      @endphp
      @foreach($rows as $row)
    
        <tr>
          <td>{{ $i++}}</td>
          {{-- <td>
            <span class="badge bg-secondary">
              {{ $row->section }}
            </span>
          </td> --}}
          <td>
  <strong>{{ $row->section }}</strong><br>

  <small class="text-muted">
    ID: {{ $row->identifier }}
  </small><br>

</td>
<td><strong>{{ $row->role ?? '—' }}</strong></td>
          <td>
            <a href="{{ route('cms.builder.edit',$row->id) }}"
               class="btn btn-sm btn-info">
               Edit
            </a>

            <form action="{{ route('cms.builder.delete',$row->id) }}"
                  method="POST" class="d-inline">
              @csrf
              @method('DELETE')
              <button class="btn btn-sm btn-danger"
                onclick="return confirm('Delete this section?')">
                Delete
              </button>
            </form>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
</div>

</div>
@endsection


@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#cmsTable').DataTable({
        pageLength: 10,
        lengthChange: false,
        ordering: true,
        searching: true,
        responsive: true,
        columnDefs: [
            { orderable: false, targets: 2 } // Action column
        ]
    });
});
</script>
@endsection
