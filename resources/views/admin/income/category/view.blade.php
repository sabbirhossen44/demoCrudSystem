@extends('layouts.admin')
@section('content')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-3">
                              <div class="card-header">
                                <div class="row">
                                    <div class="col-md-8 card_title_part">
                                        <i class="fab fa-gg-circle"></i>View Income Category Information
                                    </div>  
                                    <div class="col-md-4 card_button_part">
                                        <a href="{{url('dashboard/income/category')}}" class="btn btn-sm btn-dark"><i class="fas fa-th"></i>All Income Category Information</a>
                                    </div>  
                                </div>
                              </div>
                              <div class="card-body">
                                 <div class="row">
                      <div class="col-md-2"></div>
                      <div class="col-md-8">
                        @if(Session::has('success'))
                          <div class="alert alert-success alert_success" role="alert">
                             <strong>Success!</strong> {{Session::get('success')}}
                          </div>
                        @endif
                        @if(Session::has('error'))
                          <div class="alert alert-danger alert_error" role="alert">
                             <strong>Opps!</strong> {{Session::get('error')}}
                          </div>
                        @endif
                      </div>
                      <div class="col-md-2"></div>
                    </div>
                                <div class="row">
                                    <div class="col-md-2"></div>
                                    <div class="col-md-8">
                                        <table class="table table-bordered table-striped table-hover custom_view_table">
                                          <tr>
                                            <td>Income Category Name</td>  
                                            <td>:</td>  
                                            <td>{{$data->in_cate_name}}</td>  
                                          </tr>
                                          <tr>
                                            <td>Remarks</td>  
                                            <td>:</td>  
                                            <td>{{$data->in_cate_remarks}}</td>  
                                          </tr>
                                          <tr>
                                            <td>Creator</td>  
                                            <td>:</td>  
                                            <td>
                                              <!-- ekhane name ta asche user table theke.creatorInfo holo function jeta ami model e use korci. -->
                                            {{$data->creatorInfo->name}}</td>  
                                          </tr>
                                          <tr>
                                            <td>Created Time</td>  
                                            <td>:</td>  
                                            <td>{{$data->created_at->format('d-M-Y || h:i:s A')}}
                                              <br>
                                              <!-- koto time aghe create korechi ota dekhabe mane '1min ago/16s ago' erokom likha show korbe -->
                                            <small class="text-muted">({{$data->created_at->diffForHumans()}})</small>
                                            </td>  
                                          </tr>
                                          <tr>
                                            <td>Editor</td>  
                                            <td>:</td>  
                                            <td>
                                              <!-- ekhane name ta asche user table theke.creatorInfo holo function jeta ami model e use korci. -->
                                            {{$data->editorInfo ? $data->editorInfo->name :'Unknown'}}</td>  
                                          </tr>
                                          <tr>
                                            <td>Edited Time</td>  
                                            <td>:</td>  
                                            

                                            <td>
                                              @if($data->updated_at)
                                                 {{$data->updated_at->format('d-M-Y || h:i:s A')}}
                                              <br>
                                              <!-- koto time aghe create korechi ota dekhabe mane '1min ago/16s ago' erokom likha show korbe -->
                                            <small class="text-muted">({{$data->updated_at->diffForHumans()}})</small>
                                            </td>
                                            @else
                                              Not yet updated
                                            @endif  
                                          </tr>
                                        
                                        </table>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div>
                              </div>
                              <div class="card-footer">
                                <div class="btn-group" role="group" aria-label="Button group">
                                  <button type="button" class="btn btn-sm btn-dark">Print</button>
                                  <button type="button" class="btn btn-sm btn-secondary">PDF</button>
                                  <button type="button" class="btn btn-sm btn-dark">Excel</button>
                                </div>
                              </div>  
                            </div>
                        </div>
                    </div>
@endsection