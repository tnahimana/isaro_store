@extends('layouts.manager.app')

@section('title')
    Customer Order
@endsection
@section('indicator')
    Manager
@endsection
@section('navigation')
    Customer Order
@endsection

@section('content')
<div class="container">
    <div class="col-md-12">

    <div class="container-fluid col-lg-12">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Fill Customer Order<strong></h3>
              </div>
              <div class="card-body">
			<form action="{{ route('drug') }}" method="POST">
				@csrf
                  <div class="row">
                    <div class="col-md-8">
                      <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-prescription-bottle"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 80%; color:lightgray;">
                          <select style="color:lightgray;" name="drug_name" 
                          @error('drug_name') @enderror value="{{ old('drug_name') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                            <option style="color:lightgray;" value="{{ old('drug_name') }}" disabled selected>Choose product</option>
                                @foreach ($instocks as $stock)
                                    <option value="{{ $stock->package_name }}">{{ $stock->package_name }}</option> 
                                @endforeach
                          </select>
                          </div>
                        @error('drug_name')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
						</div>
                      </div>
                    </div>
					<div class="col-md-4 container d-flex justify-content-end">
					<div class="form-group">
						<button type="submit" class="btn btn-success">save</button>
					</div>
                  </div>
                </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

	<div class="container-fluid mt-1 ml--4">
		<div class="container">
            @if (count($drugs) != 0)
                @method('delete')
                <div id="app" style="width: 105%" class="table-responsive">
                    <div class="page-heading" style="overflow-x:auto;">
                        <div class="card table-responsive">
                            <div class="card-body">
                                <div style="display: none">{{ $i = 1 }}</div>
                                <table id="#datatable-buttons" class="table table-flush table-striped table-borderless dt-responsive nowrap">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>S/N</th>
                                            <th>Product Name</th>
                                            <th>Box</th>
                                            <th>Packages</th>
                                            <th>Items</th>
                                            <th>Price (Rwf)</th>
                                            <th style="display: none">Total</th>
                                            <th class="ml--1">
                                                <form action="/drugs" method="POST">
                                                    @csrf
                                                    <center>
                                                        <button style="font-size: 15px; height: 35px; padding:5px; background-color:green;" 
                                                                class="btn btn-danger rounded-lg" type="submit">
                                                        <i class="fas fa-vote-yea"></i> Approve All</button>
                                                    </center>
                                                </form>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <div style="display:none;">{{ $total = 0 }} {{ $i = 1 }}</div>    
                                        @foreach ($drugs as $drug)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $drug->drug_name }}</td>
                                                <td>{{ $drug->package_quantity }}</td>
                                                <td>{{ $drug->package_container }}</td>
                                                <td>{{ $drug->package_items }}</td>
                                                <td>
                                                    {{ ($drug->price->box_price * (int)$drug->package_quantity) - ($drug->discount_box * (int)$drug->package_quantity) + ($drug->increase_box * (int)$drug->package_quantity)
                                                        +
                                                        ($drug->price->pack_price * (int)$drug->package_container) - ($drug->discount_pack * (int)$drug->package_container) + ($drug->increase_pack * (int)$drug->package_container)
                                                        +
                                                        ($drug->price->item_price * (int)$drug->package_items) - ($drug->discount_items * (int)$drug->package_items) + ($drug->increase_items * (int)$drug->package_items)
                                                    }}
                                                </td>
                                                <td style="display: none">
                                                    {{ $total +=  ($drug->price->box_price * (int)$drug->package_quantity) - ($drug->discount_box * (int)$drug->package_quantity) + ($drug->increase_box * (int)$drug->package_quantity)
                                                        +
                                                        ($drug->price->pack_price * (int)$drug->package_container) - ($drug->discount_pack * (int)$drug->package_container) + ($drug->increase_pack * (int)$drug->package_container)
                                                        +
                                                        ($drug->price->item_price * (int)$drug->package_items) - ($drug->discount_items * (int)$drug->package_items) + ($drug->increase_items * (int)$drug->package_items)
                                                    }}
                                                </td>
                                                <td class="ml--2">
                                                    <center>
                                                        <a style="font-size: 10px; height: 27px; border:2px; solid white; padding:5px; 
                                                            background-color:blue; color:white; margin-left:-5px;" 
                                                        class="btn-danger rounded-lg"
                                                        href="{{ route('discount', $drug->id) }}"><i class="fas fa-percentage"></i> Discount</a>

                                                        <a style="font-size: 10px; height: 27px; border:2px; solid white; padding:5px; 
                                                            background-color:green; color:white; margin-left:2px; margin-right:2px" 
                                                        class="btn-info rounded-lg"
                                                        href="{{ route('increase', $drug->id) }}"><i class="fas fa-chart-line"></i> Increase</a>

                                                        <a style="font-size: 10px; height: 27px; border:2px; solid white; padding:5px; 
                                                            background-color:red; color:white;" 
                                                        class="btn-danger rounded-lg delete-confirm"
                                                        href="{{ route('clear', $drug->id) }}"><i class="fas fa-trash"></i> Remove</a>
                                                    </center>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td><strong style="font-size: 20px; color:black;">Total </strong></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td><b class="text-center" style="font-size: 20px; color:black;">{{ $total }}</b></td>
                                            <td>
                                                <center>
                                                    <a href="/customerloan" style="font-size: 15px; height: 35px; padding:5px; background-color:red;" 
                                                        class="btn btn-danger rounded-lg">
                                                    <i class="fas fa-vote-yea"></i> Loan</a>
                                                    <a href="/solded" style="font-size: 15px; height: 35px; padding:5px; padding-left:10px; padding-right:10px; background-color:blue;" 
                                                        class="btn btn-primary rounded-lg">
                                                    <i class="fas fa-money-check-alt"></i> Sold</a>
                                                </center>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
		</div>
	</div>

    </div>
</div>
     @if (session('success') != "")
        <script>
        swal("Well Done!", "{{ session('success') }}", "success");
    </script>
   @endif
    <script>
        $('.delete-confirm').on('click', function (event) {
            event.preventDefault();
            const url = $(this).attr('href');
            swal({
                title: 'Are you sure?',
                text: 'This record and it\'s details will be permanantly deleted!',
                icon: 'warning',
                buttons: ["Cancel", "Yes!"],
            }).then(function(value) {
                if (value) {
                    window.location.href = url;
                }
            });
        });
    </script>

@endsection
