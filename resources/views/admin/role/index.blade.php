@extends('layouts.app')

@section('title')
    Roles
@endsection
@section('indicator')
    Admin
@endsection
@section('navigation')
    Roles
@endsection

@section('content')

<div id="app">
            <div>
                <a style="color:white" class="btn btn-primary mb-2" href="{{ asset('roles/create') }}"><i style="font-size:20px" class="fas fa-plus-circle"></i> Add Role</a>
            </div>
            <div class="page-heading" style="overflow-x:auto;">
                    <div class="card table-responsive">
                        <div class="card-body">
                            <div style="display: none">{{ $i = 1 }}</div>
                                	<table id="datatable-buttons" class="table table-flush table-striped table-bordered dt-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th>S/N</th>
                                        <th>Role Name</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                        @foreach ($roles as $role)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td style="font-size: 15px;">{{ $role->role_name }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                            </table>
                        </div>
                    </div>
            </div>
        </div>
</div>
<br />

  @if (session('success'))
        <script>
        swal("Well Done!", "{{ session('success') }}", "success");
    </script>
   @endif

@endsection
