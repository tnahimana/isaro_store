@extends('layouts.employee.app')


@section('title')
    Patient
@endsection
@section('indicator')
         Manager
@endsection
@section('navigation')
    {{ $patient->patient->firstname }} {{ $patient->patient->lastname }}
@endsection

@section('content')

    <div class="container-fluid col-lg-8">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Patient Information</h3>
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
                                    <span>{{ $patient->patient->firstname }}</span> 
                                </div> 
                            </p>
                        </div>
                      </div>
                      <div class="col-md-10">
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Middle  Name: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $patient->patient->middlename }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Last  Name: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $patient->patient->lastname }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Parent Name: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $patient->patient->family->firstname }} {{ $patient->patient->family->lastname }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Phone Number: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $patient->patient->phone_number }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Document Type: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $patient->patient->document_type }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Document Number: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $patient->patient->document_number }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Age: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $age = \Carbon\Carbon::parse($patient->patient->DOB)->age}} years old</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Date of Birth: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $patient->patient->DOB }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Insurance Type: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $patient->patient->family->insurance }}</span> 
                                </div> 
                            </p>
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
