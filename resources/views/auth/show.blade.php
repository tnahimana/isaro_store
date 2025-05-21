@extends('layouts.app')

@section('title')
    Admin
@endsection
@section('indicator')
    Admin
@endsection
@section('navigation')
    {{ $admin->firstname }} {{ $admin->lastname }}
@endsection

@section('content')

        <div class="container-fluid col-lg-8">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Admin Information</h3>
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
                                    <span>{{ $admin->firstname }}</span> 
                                </div> 
                            </p>
                        </div>
                        @if ($admin->middlename != "")
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Middle  Name: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $admin->middlename }}</span> 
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
                                    <span>{{ $admin->lastname }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Email: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $admin->email }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Document Type: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $admin->document_type }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Document Number: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $admin->document_number }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Date of Birth: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $admin->DOB }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Username: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $admin->username }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Role: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span> Admin</span> 
                                </div> 
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row mb-4 d-flex justify-content-end">
                  <div class="col-12">
                <div class="container">
                    <form action="/admins/{{ $admin->id }}" method="POST">
                        @csrf
                        @method('delete')
                        <div class="row col-12 d-flex justify-content-end">
                            <div class="mb-4 mr-3 d-flex justify-content-end">
                                <button id="delete-button" type="submit"
                                    class="btn btn-danger" style="background-color:red; font-weight:bold;" >
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                            <div class="mb-4 d-flex justify-content-end">
                                <a href="/admins/{{ $admin->id }}/edit" class="btn btn-success" style="background-color:green;
                                    font-weight:bold;
                                    color:white; text-decoration:none" >
                                    <i class="fas fa-edit"></i> Update
                                </a>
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

@endsection
