@extends('layouts.manager.app')

@section('title')
    Employee
@endsection
@section('indicator')
    Manager
@endsection
@section('navigation')
    Employees
@endsection

@section('content')

<div id="app" style="width:98%">
            <div>
                <a style="color:white" class="btn btn-primary mb-2" href="{{ asset('employees/create') }}"><i style="font-size:20px" class="fas fa-plus-circle"></i> Add Employee</a>
            </div>
        <div class="page-heading" style="overflow-x:auto;">
                    <div class="card table-responsive" >
                        <div class="card-body">
                            <div style="display: none">{{ $i = 1 }}</div>
                                	<table id="datatable-buttons" class="table table-flush table-striped table-bordered dt-responsive nowrap">
                                <thead class="thead-light">
                                    <tr>
                                        <th>S/N</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Email</th>
                                        <th>Phone Number</th>
                                        <th class="text-center">Actions</th>
                                    </tr> 
                                </thead>
                                  <tbody>
                                        @foreach ($employees as $employee)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $employee->firstname }}</td>
                                                <td>{{ $employee->lastname }}</td>
                                                <td>{{ $employee->email }}</td>
                                                <td>{{ $employee->phone_number }}</td>
                                                <td><span class="d-flex justify-content-center"><a style="font-size: 10px; width:15%" class="btn btn-primary"
                                                    href="/employees/{{ $employee->id }}"><i style="font-size: 15px;"
                                                        class="fas fa-pencil-alt d-flex justify-content-center"></i></a>
                                                        <a style="font-size: 10px; background-color:green; width:15%" class="btn btn-success"
                                                    href="/employees/{{ $employee->id }}/edit"><i style="font-size: 15px"
                                                        class="fas fa-edit d-flex justify-content-center"></i></a></span>
                                                </td>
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

