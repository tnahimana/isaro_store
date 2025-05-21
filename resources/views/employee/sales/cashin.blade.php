@extends('layouts.employee.app')

@section('title')
    Sales
@endsection
@section('indicator')
    Employee
@endsection
@section('navigation')
    Sold Goods
@endsection

@section('content')

<div class="container-fluid mt-4">
		<div class="container">
			<h2 class="text-center">
                    <strong>{{ $manager->hospital->name }} Sales</strong> 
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
                                        <th>Package(Box)</th>
                                        <th>Container(Pack)</th>
                                        <th>Container Items</th>
                                        <th>Price (Rwf)</th>
                                        <th>Solded To</th>
                                        <th>Sold on</th>
                                    </tr> 
                                </thead>
                                  <tbody>
                                      <div style="display: none;">{{ $i = 1 }}</div>
                                      <div style="display: none;">{{ $total = 0 }}</div>
                                        @foreach ($sales as $sales)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $sales->drug_name }}</td>
                                                <td>{{ $sales->package_quantity}}</td>
                                                <td>{{ $sales->package_container }}</td>
                                                <td>{{ $sales->package_items }}</td>
                                                <td>
                                                    {{ ($sales->price->box_price * $sales->package_quantity) - ($sales->package_quantity * $sales->discount_box)
                                                        +
                                                        ($sales->price->pack_price * $sales->package_container) - ($sales->package_container * $sales->discount_pack)
                                                        +
                                                        ($sales->price->item_price * $sales->package_items) - ($sales->package_items * $sales->discount_items)
                                                    }}
                                                </td>
                                                <td>{{ $sales->customer->firstname }}</td>
                                                <td>{{ $sales->updated_at->diffForHumans() }}</td>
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



