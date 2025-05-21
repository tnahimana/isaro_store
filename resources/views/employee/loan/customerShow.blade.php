@extends('layouts.employee.app')

@section('title')
    Customer
@endsection
@section('indicator')
    Employee
@endsection
@section('navigation')
    {{ $customer->firstname }} {{ $customer->lastname }}
@endsection

@section('content')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <div class="container-fluid col-lg-8 mt-4">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Customer Information</h3>
              </div>
              <div class="card-body">
                <div class="row">
                    <div class="col-md-10">
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">First  Name: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $customer->firstname }}</span> 
                                </div> 
                            </p>
                        </div>
                        @if ($customer->middlename != "")
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Middle  Name: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $customer->middlename }}</span> 
                                </div> 
                            </p>
                        </div>
                        @endif
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Last  Name: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $customer->lastname }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Phone  Number: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $customer->phone_number }}</span> 
                                </div> 
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row mb-2 mt-4 d-flex justify-content-end">
                  <div class="col-12">
                <div class="container">
                    <div class="row d-flex justify-content-end">
                        <div class="mb-4 col-sm-3">
                            <a href="/cashin" class="btn btn-success" style="background-color:green;
                            color:white; text-decoration:none; border:1px solid white;">
                            <i class="fas fa-chevron-left"></i> Back
                            </a>
                    </div>
                </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
	<script>
        $("#delete-button").click(function(){
            if(confirm("Are you sure you want to delete this?")){
                $("#delete-button").attr("href", "query.php?ACTION=delete&ID='1'");
            }
            else{
                return false;
            }
        });
    </script>

  @if (session('warning'))
        <script>
        swal("Error!", "{{ session('warning') }}", "warning");
    </script>
   @endif

@endsection
