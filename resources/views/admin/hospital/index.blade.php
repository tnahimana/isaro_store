@extends('layouts.app')

@section('title')
    Stores
@endsection
@section('indicator')
    Admin
@endsection
@section('navigation')
    Stores
@endsection

@section('content')

<div id="app" style="width: 100%">
            <div>
                <a style="color:white" class="btn btn-primary mb-2" href="{{ asset('stores/create') }}"><i style="font-size:20px" class="fas fa-plus-circle"></i> Add Store</a>
            </div>
            <div class="page-heading" style="overflow-x:auto;">
                    <div class="card table-responsive">
                        <div class="card-body">
                            <div style="display: none">{{ $i = 1 }}</div>
                                	<table id="datatable-buttons" class="table table-flush table-striped table-bordered dt-responsive nowrap">
                                <thead>
                                    <tr class="thead-light">
                                        <th>S/N</th>
                                        <th>Store Name</th>
                                        <th>Province</th>
                                        <th>District</th>
                                        <th>Sector</th>
                                        <th>Village</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                      @foreach ($hospitals as $hospital)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $hospital->name }}</td>
                                            <td>{{ $hospital->province }}</td>
                                            <td>{{ $hospital->district }}</td>
                                            <td>{{ $hospital->sector }}</td>
                                            <td>{{ $hospital->village }}</td>
                                            <td class="d-flex justify-content-center"><a style="font-size: 10px; width:20%;" class="btn btn-primary d-flex justify-content-center"
                                                href="/stores/{{ $hospital->id }}"><i style="font-size: 15px"
                                                    class="fas fa-pencil-alt"></i></a>
                                                    <a style="font-size: 10px; width:20%; background-color:green" class="btn btn-success d-flex justify-content-center"
                                                href="/stores/{{ $hospital->id }}/edit"><i style="font-size: 15px;"
                                                    class="fas fa-edit"></i></a></td>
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
