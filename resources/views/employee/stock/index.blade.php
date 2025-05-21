@extends('layouts.employee.app')

@section('title')
    Instock
@endsection
@section('indicator')
    Employee
@endsection
@section('navigation')
    Instock
@endsection

@section('content')

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<div class="container-fluid mt-1">
		<div class="container">
			<h2 class="text-center">
                    <strong>{{ $name }} Stock</strong>
            </h2>
			<hr class="mt-3 mb-1" style="background-color: red; border:2px solid red;"/>
		</div>
	</div>
<div id="app" style="width: 98%">
        <div class="page-heading" style="overflow-x:auto;">
                    <div class="card table-responsive">
                        <div class="card-body">
                            <div style="display: none">{{ $i = 1 }}</div>
                                	<table id="datatable-buttons" class="table table-flush table-striped table-bordered dt-responsive nowrap">
                                <thead class="thead-light">
                                    <tr>
                                        <th>S/N</th>
                                        <th>Product Name</th>
                                        <th>Package Quantity</th>
                                        <th>Package Container</th>
                                        <th>Items per Pack</th>
                                        <th>Package Items</th>
                                        <th>Stock Status</th>
                                    </tr>
                                </thead>
                                  <tbody>
                                        @foreach ($instocks as $instock)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $instock->package_name }}</td>
                                                <td>{{ round($instock->Remain_package_quantity ,2)}}</td>
                                                <td>{{ round($instock->Remain_package_container,2) }}</td>
                                                <td>{{ round($instock->package_items / $instock->package_container,2) }}</td>
                                                <td>{{ round($instock->Remain_package_items) }}</td>
                                                @if($instock->Remain_package_quantity >= $instock->package_quantity * 0.10)
                                                    <td class="text-center">
                                                        <span class="btn-success p-1 rounded-lg">Instock</span>
                                                    </td>
                                                @elseif(($instock->Remain_package_quantity < ($instock->package_quantity * 0.10)) && $instock->Remain_package_quantity != 0)
                                                    <td class="text-center">
                                                        <span style="background-color:orange;" class="btn-danger p-1 rounded-lg">low Stock</span>
                                                    </td>
                                                @else
                                                     <td class="text-center">
                                                        <span class="btn-danger p-1 rounded-lg">outstock</span>
                                                    </td>
                                                @endif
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
