@extends('layouts.employee.app')

@section('title')
    Product Removal
@endsection
@section('indicator')
    Employee
@endsection
@section('navigation')
     Product Removal
@endsection

@section('content')



<style>
    input{
        text-align: center; 
    }
    ::webkit-input-placeholder{
        text-align: center; 
    }
    ::-moz-placeholder{
        text-align: center;
    }
</style>


  <div class="container-fluid col-lg-10">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">
                    @foreach ($sales as $sale)
                        Please Comfirm the removal of <strong class="text-danger text-uppercase">{{ $sale->drug_name }}</strong> on customer Order
                    @endforeach
                </h3>
              </div>
              <div class="card-body">
            @foreach ($sales as $sale)
			    <form action="{{ route('clean') }}" method="POST">
				    @csrf
                    <input type="hidden" name="id" value="{{ $sale->id }}">
                    <input type="hidden" name="drug" value="{{ $sale->drug_name }}">
                    <input type="hidden" name="user" value="{{ $sale->user_id }}">
                    <input type="hidden" name="hospital" value="{{ $sale->hospital_id }}">
                    <input type="hidden" name="box" value="{{ $sale->package_quantity }}">
                    <input type="hidden" name="pack" value="{{ $sale->package_container }}">
                    <input type="hidden" name="pills" value="{{ $sale->package_items }}">
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('package_quantity') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-cubes"></i></span>
                          </div>
                          <input class="form-control text-dark" value="{{ $sale->package_quantity }}" disabled>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('package_container') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-cube"></i></span>
                          </div>
                          <input class="form-control text-dark" value="{{ $sale->package_container }}" disabled>
                        </div>
                        @error('package_container')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <div class="input-group input-group-merge" style="@error('pack_container') border:1px solid red; @enderror">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-cube"></i></span>
                          </div>
                          <input class="form-control text-dark" value="{{ $sale->package_items }}" disabled>
                        </div>
                        @error('pack_container')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                      </div>
                    </div>
                  </div>
                  <div class="container d-flex justify-content-end">
                  <div class="row">
                    <button id="delete-button" type="submit" class="btn btn-warning"><i class="fas fa-trash"></i> Remove</button>
                  </div>
                </div>
            @endforeach
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    @if (session('error'))
        <script>
            swal("Wrong Action!", "{{ session('error') }}", "warning");
        </script>
     @endif

    @if (session('success') != "")
        <script>
            swal("Well Done!", "{{ session('success') }}", "success");
        </script>
   @endif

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
