@extends('layouts.employee.app')

@section('title')
    Loans
@endsection
@section('indicator')
    Employee
@endsection
@section('navigation')
    Loans
@endsection

@section('content')

<div id="app" style="width:98%">
            <div class="container">
			<h2 class="text-center">
                    <strong>{{ $customers->firstname ." ". $customers->middlename . " ". $customers->lastname }}'s Loan Details</strong> 
            </h2>
			<hr class="mt-3 mb-1" style="background-color: red; border:2px solid red;"/>
		</div>
        <div class="card mt-2" style="padding: 10px">
            <div class="col-md-12">
                <div class="row">
                    <div style="display: none">
                        {{ $total_amount = 0 }}
                        {{ $paid_amount = 0 }}
                        @foreach($loans as $loan)
                        {{ $total_amount += $loan->loan_amount }}
                        @endforeach
                        @foreach($funds as $fund)
                        {{ $paid_amount += $fund->funds }}
                        @endforeach
                    </div>
                    <div class="col-md-4" style="font-weight: bold">Loan Total Amount: {{ $total_amount }} Frw</div>
                    <div class="col-md-4" style="font-weight: bold">Paid Loan Amount: <u><span style="color:green">{{ $paid_amount }}</span></u> Frw</div>
                    <div class="col-md-4" style="font-weight: bold">Remain Loan Amount: <u><span style="color:red">{{ $total_amount - $paid_amount }}</span></u> Frw</div>
                </div>
            </div>
        </div>
        <div class="col-md-12 mt--3 mb-1">
        <div class="row">
            <a href="/payloan/{{ $customers->id }}" class="btn btn-success">Add Funds</a>
        </div>
        </div>
        <div class="page-heading" style="overflow-x:auto;">
                    <div class="card table-responsive" >
                        <div class="card-body">
                            <div style="display: none">{{ $i = 1 }}</div>
                                	<table id="datatable-buttons" class="table table-flush table-striped table-bordered dt-responsive nowrap condensed">
                                <thead class="thead-light">
                                    <tr>
                                        <th>S/N</th>
                                        <th>Product Name</th>
                                        <th>Loaned Boxes</th>
                                        <th>Loaned Packs</th>
                                        <th>Loaned Items</th>
                                        <th>Laon Amount</th>
                                        <th class="text-center">Loan Status</th>
                                        <th>Added On</th>
                                    </tr> 
                                </thead>
                                  <tbody>
                                        @foreach ($loans as $loan)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $loan->product_name}}</td>
                                                <td>{{ $loan->box }}</td>
                                                <td>{{ $loan->pack }}</td>
                                                <td>{{ $loan->items }}</td>
                                                <td style="font-weight:bold">{{ $loan->loan_amount }} Frw</td>
                                                <td>
                                                    @if($loan->status == 'Not Paid')
                                                    <button class="btn btn-danger rounded-lg" style="font-size:10px; background-color:red;
                                                    padding:5px; border:2px solid white">{{ $loan->status }}</button>
                                                    @else
                                                    <button class="btn btn-danger rounded-lg" style="font-size:10px; background-color:green;
                                                    padding:5px; border:2px solid white">{{ $loan->status }}</button>
                                                    @endif
                                                    @if($loan->status == 'Not Paid')
                                                <a style="font-size: 10px; padding:5px; border:2px solid white" class="btn btn-primary rounded-lg"
                                                    href="/paymentconfirm/{{ $loan->id }}">Confirm Payment</a>
                                                    @endif
                                                </td>
                                                <td>{{ $loan->created_at->format('d-M-Y') }}</td>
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

