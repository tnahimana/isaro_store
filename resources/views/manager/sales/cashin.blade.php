@extends('layouts.manager.app')

@section('title')
    Sales
@endsection
@section('indicator')
    Manager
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
                                        @foreach ($sales as $sale)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $sale->drug_name }}</td>
                                                <td>{{ $sale->package_quantity}}</td>
                                                <td>{{ $sale->package_container }}</td>
                                                <td>{{ $sale->package_items }}</td>
                                                <td>
                                                    {{ ($sale->price->box_price * $sale->package_quantity) - ($sale->package_quantity * $sale->discount_box)
                                                        +
                                                        ($sale->price->pack_price * $sale->package_container) - ($sale->package_container * $sale->discount_pack)
                                                        +
                                                        ($sale->price->item_price * $sale->package_items) - ($sale->package_items * $sale->discount_items)
                                                    }}
                                                </td>
                                                <td style="text-transform: capitalize">
                                                    <a href="/customer/{{ $sale->customer_id }}">{{ $sale->customer->firstname . " " . $sale->customer->middlename . " " . $sale->customer->lastname}}</a>
                                                </td>
                                                <td>{{ $sale->updated_at->diffForHumans() }}</td>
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



