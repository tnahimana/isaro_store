@extends('layouts.app')

@section('title')
    Managers
@endsection
@section('indicator')
    Admin
@endsection
@section('navigation')
    Managers
@endsection

@section('content')

<div id="app" style="width: 95%">
            <div>
                <a style="color:white" class="btn btn-primary mb-2" href="{{ asset('managers/create') }}"><i style="font-size:20px" class="fas fa-plus-circle"></i> Add Manager</a>
            </div>
            <div class="page-heading" style="overflow-x:auto;">
                    <div class="card table-responsive">
                        <div class="card-body">
                            <div style="display: none">{{ $i = 1 }}</div>
                                	<table id="datatable-buttons" class="table table-flush table-striped table-bordered dt-responsive nowrap">
                                <thead class="thead-light">
                                    <tr>
                                        <th>S/N</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Phone Number</th>
                                        <th>Store Name</th>
                                        <th class="text-center">Actions</th>
                                    </tr> 
                                </thead>
                                  <tbody>
                                        @foreach ($managers as $manager)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $manager->firstname }}</td>
                                                <td>{{ $manager->lastname }}</td>
                                                <td>{{ $manager->phone_number }}</td>
                                                <td>{{ $manager->hospital->name }}</td>
                                                <td class="d-flex justify-content-center"><a style="font-size: 10px; width:20%;" class="btn btn-primary d-flex justify-content-center"
                                                    href="/managers/{{ $manager->id }}"><i style="font-size: 15px"
                                                        class="fas fa-pencil-alt"></i></a>
                                                        <a style="font-size: 10px; background-color:green; width:20%;" class="btn btn-success d-flex justify-content-center"
                                                    href="/managers/{{ $manager->id }}/edit"><i style="font-size: 15px"
                                                        class="fas fa-edit"></i></a>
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
