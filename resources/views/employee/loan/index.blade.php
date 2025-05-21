@extends('layouts.employee.app')

@section('title')
    Customers
@endsection
@section('indicator')
    Employee
@endsection
@section('navigation')
    Customers
@endsection

@section('content')

<div id="app" style="width:98%">
            <div>
                <a style="color:white" class="btn btn-primary mb-2" href="{{ asset('customers/create') }}"><i style="font-size:20px" class="fas fa-plus-circle"></i> Add Customer</a>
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
                                        <th>Middle Name</th>
                                        <th>Last Name</th>
                                        <th>Phone Number</th>
                                        {{-- <th>Remain Laon Balance</th> --}}
                                        <th class="text-center">Actions</th>
                                    </tr> 
                                </thead>
                                  <tbody>
                                        @foreach ($customers as $customer)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $customer->firstname }}</td>
                                                <td>{{ $customer->middelname }}</td>
                                                <td>{{ $customer->lastname }}</td>
                                                <td>{{ $customer->phone_number }}</td>
                                                {{-- <td>Remain Balance</td> --}}
                                                <td><span class="d-flex justify-content-center"><a style="font-size: 10px;" class="btn btn-primary"
                                                    href="/customers/{{ $customer->id }}"><i style="font-size: 15px;"
                                                        class="fas fa-pencil-alt d-flex justify-content-center"> <span class="ml-1">Loan Details</span></i></a>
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

