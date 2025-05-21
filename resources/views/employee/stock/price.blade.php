@extends('layouts.employee.app')

@section('title')
    Product Price
@endsection
@section('indicator')
    Pharmacist
@endsection
@section('navigation')
    Product Price
@endsection

@section('content')

    <div class="container-fluid col-lg-8">
      <div class="row">
        <div class="col-lg-12">
          <div class="card-wrapper">
            <div class="card">
              <div class="card-header">
                <h3 class="mb-0">Product Price Information</h3>
              </div>
              <div class="card-body">
                <div class="row">
                    <div class="col-md-10">
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Product  Name: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $drug}}</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Box Price: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $price->box_price }} Rwf</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Pack Price: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $price->pack_price }} Rwf</span> 
                                </div> 
                            </p>
                        </div>
                        <div class="row mb-4">
                            <p class="text-dark">
                                <div class="col-5">
                                    <strong style="font-weight: bold;">Item Price: &nbsp;</strong>
                                </div>
                                <div class="col-7">
                                    <span>{{ $price->item_price }} Rwf</span> 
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

@endsection
