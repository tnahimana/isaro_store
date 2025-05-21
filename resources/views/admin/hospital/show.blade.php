@extends('layouts.app')

@section('title')
    Store
@endsection
@section('indicator')
    Admin
@endsection
@section('navigation')
    {{ $hospital->name }}
@endsection

@section('content')


    <div class="container-fluid col-lg-8">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Store Information</h3>
              </div>
              <div class="card-body">
                <div class="row">
                    <div class="col-md-10">
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Store  Name: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $hospital->name }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Province: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $hospital->province }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">District: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $hospital->district }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Sector: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $hospital->sector }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Cell: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $hospital->cell }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Village: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $hospital->village }}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Address: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $hospital->address }}</span> 
                                </div> 
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row mb-4 d-flex justify-content-end">
                  <div class="col-12">
                <div class="container">
                    <form action="/hospitals/{{ $hospital->id }}" method="POST">
                        @csrf
                        @method('delete')
                        <div class="row col-12 d-flex justify-content-end">
                            <div class="mb-4 mr-3 d-flex justify-content-end">
                            <button id="delete-button" type="submit"
                                class="btn btn-danger" style="background-color:red; font-weight:bold; border:1px solid white;">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                            </div>
                            <div class="mb-4 d-flex justify-content-end">
                            <a href="/hospitals/{{ $hospital->id }}/edit" class="btn btn-success" style="background-color:green;
                                font-weight:bold; border:1px solid white;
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
