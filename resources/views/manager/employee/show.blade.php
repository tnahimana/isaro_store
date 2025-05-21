@extends('layouts.manager.app')

@section('title')
    Employee
@endsection
@section('indicator')
    Manager
@endsection
@section('navigation')
    {{ $employee->firstname }} {{ $employee->lastname }}
@endsection

@section('content')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <div class="container-fluid col-lg-8">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Employee Information</h3>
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
                                    <span>{{ $employee->firstname }}</span> 
                                </div> 
                            </p>
                        </div>
                        @if ($employee->middlename != "")
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Middle  Name: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $employee->middlename }}</span> 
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
                                    <span>{{ $employee->lastname }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Email: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $employee->email }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Document Type: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $employee->document_type }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Document Number: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $employee->document_number }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Date of Birth: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $employee->DOB }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Username: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $employee->username }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Role: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span> Employee</span> 
                                </div> 
                            </p>
                        </div>
                        @if ($employee->hospital->assignment == 'Assigned')
                            <div class="row mb-4">
                                <p class="text-dark">
                                    <div class="col-5">
                                        <strong style="font-weight: bold;">Store Name: &nbsp;</strong>
                                    </div>
                                    <div class="col-7">
                                        <span>{{ $employee->hospital->name }}</span> 
                                    </div> 
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="row mb-2 mt-4 d-flex justify-content-end">
                  <div class="col-12">
                <div class="container">
                    <form action="/employees/{{ $employee->id }}" method="POST">
                        @csrf
                        @method('delete')
                        <div class="row d-flex justify-content-end">
                            <div class="mb-4 col-sm-3">
                                <a href="/employees/{{ $employee->id }}/edit" class="btn btn-success" style="background-color:green;
                                color:white; text-decoration:none; border:1px solid white;">
                                <i class="fas fa-edit"></i> Update
                                </a>
                            </div>
                        <div class="mb-4 col-sm-4">
                                @if ($status->status == 'Active')
                                    <a style="background-color:skyblue; 
                                    font-weight:bold; color:white; text-decoration:none;  border:1px solid white;" class="btn btn-danger"
                                        href="{{ route('unasign', $employee->id) }}"><i style="font-size: 15px"
                                        class="fas fa-window-close"></i> Unassign
                                    </a>
                                    @else
                                    <a style="background-color:skyblue;
                                    font-weight:bold; color:white; text-decoration:none;  border:1px solid white;" class="btn btn-danger"
                                        href="{{ route('assign', $employee->id) }}"><i style="font-size: 15px"
                                        class="fas fa-user-plus"></i> Assign
                                    </a>
                                @endif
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
