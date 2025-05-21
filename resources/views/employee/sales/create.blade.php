@extends('layouts.employee.app')

@section('title')
    Fill order
@endsection
@section('indicator')
    Employee
@endsection
@section('navigation')
    Fill order
@endsection

@section('content')

<div class="container-fluid col-lg-10">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">
                    @foreach ($drugs as $drug)
                        Fill order for <strong class="h3 text-success text-uppercase">{{ $drug->drug_name }}</strong> product
                    @endforeach
                </h3>
              </div>
              <div class="card-body">
  			<form action="/sales" method="POST">
	    			@csrf
                @if($rule == 'rule_of_three')
                  <div class="row">
                      <div style="display: none;">
                        @foreach ($drugs as $drug)
                        <input type="text" name="drug" value="{{ $drug->drug_name }}">
                        @endforeach
                      </div>
                    <div class="col-md-4">
                        <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-cubes"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 80%; color:lightgray;">
                          <select style="color:lightgray;" name="box" 
                             @error('box') @enderror value="{{ old('box') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                              <option style="color:lightgray;" value="Box Quantity" disabled selected>Box Quantity</option>
                                <div style="display:none">
                                    {{ $all = $boxes }}
                                </div>
                                @if($all >= 1000)
                                <div style="display:none">
                                    {{ $boxes = 1000 }}
                                </div> 
                                @for ($box = 0; $box <= $boxes ; $box++)
                                    <option value="{{ $box }}">{{ $box }}</option> 
                                @endfor
                                @elseif ($all < 1000)
                                @for ($box = 0; $box <= $boxes ; $box++)
                                    <option value="{{ $box }}">{{ $box }}</option> 
                                @endfor
                                @endif
                          </select>
                          </div>
                        @error('box')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                        </div>
                      </div>
                    </div>                    
                    <div class="col-md-4">
                        <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-cube"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 80%; color:lightgray;">
                          <select style="color:lightgray;" name="pack" 
                             @error('pack') @enderror value="{{ old('pack') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                              <option style="color:lightgray;" value="Pack Quantity" disabled selected>Pack Quantity</option>
                                <div style="display:none">
                                    {{ $all = $packs }}
                                </div>
                                @if($all >= 1000)
                                <div style="display:none">
                                    {{ $packes = 1000 }}
                                </div> 
                                @for ($pack = 0; $pack <= $packs ; $pack++)
                                    <option value="{{ $pack }}">{{ $pack }}</option> 
                                @endfor
                                @elseif ($all < 1000)
                                @for ($pack = 0; $pack <= $packs ; $pack++)
                                    <option value="{{ $pack }}">{{ $pack }}</option> 
                                @endfor
                                @endif
                          </select>
                          </div>
                        @error('pack')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                        </div>
                      </div>
                    </div>                    
                    <div class="col-md-4">
                        <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-cube"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 80%; color:lightgray;">
                          <select style="color:lightgray;" name="pills" 
                             @error('pills') @enderror value="{{ old('pills') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                              <option style="color:lightgray;" value="Pills Quantity" disabled selected>Single Item Quantity</option>
                                <div style="display:none">
                                    {{ $all = $pills }}
                                </div>
                                @if($all >= 1000)
                                <div style="display:none">
                                    {{ $pills = 1000 }}
                                </div> 
                                @for ($pill = 0; $pill <= $pills ; $pill++)
                                    <option value="{{ $pill }}">{{ $pill }}</option> 
                                @endfor
                                @elseif ($all < 1000)
                                @for ($pill = 0; $pill <= $pills ; $pill++)
                                    <option value="{{ $pill }}">{{ $pill }}</option> 
                                @endfor
                                @endif
                          </select>
                          </div>
                        @error('pills')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                        </div>
                      </div>
                    </div>
                  </div>
                <div class="container d-flex justify-content-end">
                  <div class="row">
                    <button type="submit" class="btn btn-success">Save</button>
                  </div>
                </div>
                @elseif($rule == 'rule_of_two')
                <div class="row col-md-12">
                    <div style="display: none;">
                        @foreach ($drugs as $drug)
                        <input type="text" name="drug" value="{{ $drug->drug_name }}">
                        @endforeach
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-cubes"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 80%; color:lightgray;">
                          <select style="color:lightgray;" name="box" 
                             @error('box') @enderror value="{{ old('box') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                              <option style="color:lightgray;" value="Box Quantity" disabled selected>Box Quantity</option>
                                <div style="display:none">
                                    {{ $all = $boxes }}
                                </div>
                                @if($all >= 1000)
                                <div style="display:none">
                                    {{ $boxes = 1000 }}
                                </div> 
                                @for ($box = 0; $box <= $boxes ; $box++)
                                    <option value="{{ $box }}">{{ $box }}</option> 
                                @endfor
                                @elseif ($all < 1000)
                                @for ($box = 0; $box <= $boxes ; $box++)
                                    <option value="{{ $box }}">{{ $box }}</option> 
                                @endfor
                                @endif
                          </select>
                          </div>
                        @error('box')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                        </div>
                      </div>
                    </div>                    
                    <div class="col-md-6">
                        <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-cube"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 80%; color:lightgray;">
                          <select style="color:lightgray;" name="pack" 
                             @error('pack') @enderror value="{{ old('pack') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                              <option style="color:lightgray;" value="Pack Quantity" disabled selected>Pack Quantity</option>
                                <div style="display:none">
                                    {{ $all = $packs }}
                                </div>
                                @if($all >= 1000)
                                <div style="display:none">
                                    {{ $packes = 1000 }}
                                </div> 
                                @for ($pack = 0; $pack <= $packs ; $pack++)
                                    <option value="{{ $pack }}">{{ $pack }}</option> 
                                @endfor
                                @elseif ($all < 1000)
                                @for ($pack = 0; $pack <= $packs ; $pack++)
                                    <option value="{{ $pack }}">{{ $pack }}</option> 
                                @endfor
                                @endif
                          </select>
                          </div>
                        @error('pack')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                        </div>
                      </div>
                    </div>                    
                  </div>                  
                  <div class="container d-flex justify-content-end">
                     <div class="row">
                        <button type="submit" class="btn btn-success">Save</button>
                     </div>
                  </div>
                  @elseif($rule == 'rule_of_one')
                   <div class="row">
                      <div style="display: none;">
                        @foreach ($drugs as $drug)
                        <input type="text" name="drug" value="{{ $drug->drug_name }}">
                        @endforeach
                      </div>
                    <div class="col-md-12">
                        <div class="form-group">
                        <div class="input-group input-group-merge">
                          <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-cubes"></i></span>
                          </div>
                          <div class="input-group-append" style="width: 80%; color:lightgray;">
                          <select style="color:lightgray;" name="box" 
                             @error('box') @enderror value="{{ old('box') }}" data-toggle="select" class="form-control text-dark" data-live-search="true" searchable="Search here..">
                              <option style="color:lightgray;" value="Box Quantity" disabled selected>Box Quantity</option>
                                <div style="display:none">
                                    {{ $all = $boxes }}
                                </div>
                                @if($all >= 1000)
                                <div style="display:none">
                                    {{ $boxes = 1000 }}
                                </div> 
                                @for ($box = 0; $box <= $boxes ; $box++)
                                    <option value="{{ $box }}">{{ $box }}</option> 
                                @endfor
                                @elseif ($all < 1000)
                                @for ($box = 0; $box <= $boxes ; $box++)
                                    <option value="{{ $box }}">{{ $box }}</option> 
                                @endfor
                                @endif
                          </select>
                          </div>
                        @error('box')
                        <div class="text-xs mt-1 text-danger">
                          {{ $message }}
                        </div>
                    	@enderror
                        </div>
                      </div>
                    </div>
                  </div>
                <div class="container d-flex justify-content-end">
                  <div class="row">
                    <button type="submit" class="btn btn-success">Save</button>
                  </div>
                </div>
                @endif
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


@endsection
