@extends('layouts.employee.app')

@section('title')
    Daily Single Product Sales Report
@endsection
@section('indicator')
    Employee
@endsection
@section('navigation')
    Daily Single Product Sales Report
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
                <h3 class="mb-0">Generate Report<strong></h3>
              </div>
              <div class="card-body">
			<form action="{{ route('dailysinglereport') }}" method="POST">
				@csrf
                  <div class="row">
                    <div class="col-md-4">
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
                    <div class="col-md-2">
                      <div class="form-group">
                        <div class="input-group input-group-merge">
                            <div style="display: none">{{ $days = 31 }}</div>
                          <div class="input-group-append" style="width: 100%; color:lightgray;">
                          <select style="color:lightgray;" name="day" 
                          @error('drug_name') @enderror value="{{ old('day') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                            <option style="color:lightgray;" value="{{ old('day') }}" disabled selected>Day</option>
                                @for($day = 1; $day <= $days; $day++)
                                    @if($day < 10)
                                      <option value="{{ $day }}">0{{ $day }}</option> 
                                    @else
                                      <option value="{{ $day }}">{{ $day }}</option> 
                                    @endif
                                @endfor
                          </select>
                          </div>
                        @error('day')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
						</div>
                      </div>
                    </div>
                    <div class="col-md-2">
                      <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-append" style="width: 100%; color:lightgray;">
                          <select style="color:lightgray;" name="month" 
                          @error('drug_name') @enderror value="{{ old('month') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                            <option style="color:lightgray;" value="{{ old('month') }}" disabled selected>Month</option>
                            <option value="01">January</option> 
                            <option value="02">February</option> 
                            <option value="03">March</option> 
                            <option value="04">April</option> 
                            <option value="05">May</option> 
                            <option value="06">June</option> 
                            <option value="07">July</option> 
                            <option value="08">Augnust</option> 
                            <option value="09">September</option> 
                            <option value="10">October</option> 
                            <option value="11">November</option> 
                            <option value="12">December</option> 
                          </select>
                          </div>
                        @error('month')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
						</div>
                      </div>
                    </div>
                    <div class="col-md-2">
                      <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-append" style="width: 100%; color:lightgray;">
                          <select style="color:lightgray;" name="year" 
                          @error('drug_name') @enderror value="{{ old('year') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                            <option style="color:lightgray;" value="{{ old('year') }}" disabled selected>Year</option>
                                @foreach($years as $year)
                                    <option value="{{ $year }}">{{ $year }}</option> 
                                @endforeach
                          </select>
                          </div>
                        @error('year')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
						</div>
                      </div>
                    </div>
					<div class="row container d-flex justify-content-end">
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
    </div>

    @if(count($sales) != 0)
    <div id="app" style="width: 98%">
            <div class="page-heading" style="overflow-x:auto;">
                        <div class="card table-responsive">
                            <div class="card-body">
                                <div style="display: none">{{ $i = 1 }}</div>
                                <div class="row d-flex justify-content-center">Daily Report Sales of <strong class="mr-1 ml-1" style="color: blue"> {{ $drug }} </strong> made on {{ $date }}</div>
                                <hr class="btn-success" style="height:1px;">
                                <div class="row d-flex justify-content-end mr-2 mb-4 mt-2">Total Sales: <span><b class="ml-1" style="color: green">{{ $total }}</b> Rwf</span></div>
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
                                            <th>Solded on</th>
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
                                                    <td>
                                                      {{ $sale->created_at }}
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
    @endif

</div>
     @if (session('success') != "")
        <script>
        swal("Well Done!", "{{ session('success') }}", "success");
    </script>
   @endif
    @if (session('error') != "")
        <script>
        swal("Wrong Acttion!", "{{ session('error') }}", "error");
    </script>
   @endif

@endsection
