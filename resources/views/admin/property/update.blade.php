@extends('layouts.master')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <h4 class="page-title">Property</h4>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Property</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                    <div class="state-information d-none d-sm-block">
                        <div class="text-center">
                            <a class="btn btn-primary " href="{{ url('property/listing') }}">Back</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- end row -->

        <div class="row">
            <div class="col-12">
                <div class="card m-b-20">
                    <div class="card-body">
                        @include('sweetalert::alert')
                        <form name="permissions" action={{ url('property/update/'.$result->id) }} method="post" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label">Type</label>
                            <div class="col-sm-10">
                                <select  class="form-control" name="type">
                                    @foreach ($type as $key)
                                    <option value="{{$key->title}}" {{ $result->type==$key->title ? 'selected' : '' }}>{{$key->title}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Title (H1)</label>
                            <div class="col-sm-10">
                                <input type="text" name="title" class="form-control" value="{{ $result->title }}" autocomplete="off">
                                @error('title')
                                <span class="help-block">{{$errors->first('title')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Url Slug</label>
                            <div class="col-sm-10">
                                <input type="text" name="slug" class="form-control" value="{{ $result->slug }}" placeholder="Enter slug" autocomplete="off" required>
                                @error('slug')
                                <span class="help-block">{{$errors->first('slug')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Price</label>
                            <div class="col-sm-10">
                                <input type="text" name="price" class="form-control" value="{{$result->price}}" placeholder="Enter price" autocomplete="off" required>
                                @error('price')
                                <span class="help-block">{{$errors->first('price')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Filter Price</label>
                            <div class="col-sm-10">
                                <input type="number" data-parsley-type="digits"  name="filter_price" class="form-control" value="{{$result->filter_price}}" placeholder="Enter Filter price" autocomplete="off" required>
                                @error('filter_price')
                                <span class="help-block">{{$errors->first('filter_price')}}</span>
                                @enderror
                            </div>
                        </div>
                        
                        
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Price Per Sq.ft.</label>
                            <div class="col-sm-10">
                                <input type="text" name="price_sqft" class="form-control" value="{{$result->price_sqft}}" placeholder="Enter price per sq.ft." autocomplete="off" required>
                                @error('price_sqft')
                                <span class="help-block">{{$errors->first('price_sqft')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Area ( Size)</label>
                            <div class="col-sm-10">
                                <input type="text" name="area" class="form-control" value="{{$result->area}}" autocomplete="off" placeholder="Enter area ( size )" required>
                                @error('area')
                                <span class="help-block">{{$errors->first('area')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Project RERA Reg</label>
                            <div class="col-sm-10">
                                <input type="text" name="rera_reg" class="form-control" value="{{$result->rera_reg}}" placeholder="Enter project rera reg" autocomplete="off" required>
                                @error('rera_reg')
                                <span class="help-block">{{$errors->first('rera_reg')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Short Overview</label>
                            <div class="col-sm-10">
                                <input type="text" name="short_overview" class="form-control" value="{{$result->short_overview}}" placeholder="Enter short overview" autocomplete="off" required>
                                @error('short_overview')
                                <span class="help-block">{{$errors->first('short_overview')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Overview</label>
                            <div class="col-sm-10">
                                <textarea name="overview" class="form-control" placeholder="Enter overview">{{$result->overview}}</textarea>
                                @error('overview')
                                <span class="help-block">{{$errors->first('overview')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Video Url</label>
                            <div class="col-sm-10">
                                <input type="text" name="video_url" class="form-control" value="{{$result->video_url}}" placeholder="Enter video url" autocomplete="off" required>
                                @error('video_url')
                                <span class="help-block">{{$errors->first('video_url')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Location Map Url</label>
                            <div class="col-sm-10">
                                <input type="text" name="map_url" class="form-control" value="{{$result->map_url}}" placeholder="Enter map url" autocomplete="off" required>
                                @error('map_url')
                                <span class="help-block">{{$errors->first('map_url')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label">City</label>
                            <div class="col-sm-10">
                                <select  class="form-control" name="city" required onchange="return get_location_data(this.value);">
                                    <option value="">select</option>
                                    @foreach ($city as $key)
                                    <option value="{{$key->id}}" {{ $result->city==$key->id ? 'selected' : '' }}>{{$key->title}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label">Location</label>
                            <div class="col-sm-10">
                                <select  class="form-control" name="location" required id="locationSelect">
                                    <option value="">select</option>
                                    @foreach ($locationData as $key)
                                    <option value="{{$key->id}}" {{ $result->location==$key->id ? 'selected' : '' }}>{{$key->title}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @php
                            $location_advantage = (!empty($result->location_advantage))?explode(',', $result->location_advantage):array();
                        @endphp
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Location Advantage</label>
                            <div class="col-sm-10">
                                <div class="row" style="width: 100%;"></div>
                                <button type="button" class="btn btn-outline-primary waves-effect waves-light addLocationAdvantage" style="margin-bottom: 5px;"><i class="mdi mdi-plus"></i> Add</button>
                                <table class="table table-bordered inputLocationAdvantageBox">
                                    @foreach ($location_advantage as $key)
                                    <tr>
                                        <td><input type="text" name="location_advantage[]" class="form-control" autocomplete="off" placeholder="Location Advantage" value="{{$key}}" required></td>
                                        <td><button type="button" class="btn btn-outline-danger waves-effect waves-light removePriceRow">X</button></td>
                                    </tr> 
                                    @endforeach  
                                </table>
                            </div>
                            @error('location_advantage')
                            <span class="help-block">{{$errors->first('location_advantage')}}</span>
                             @enderror
                        </div>
                        @php
                            $key_highlights = (!empty($result->key_highlights))?explode(',', $result->key_highlights):array();
                        @endphp
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Key Highlights</label>
                            <div class="col-sm-10">
                                <div class="row" style="width: 100%;"></div>
                                <button type="button" class="btn btn-outline-primary waves-effect waves-light addKeyHighlights" style="margin-bottom: 5px;"><i class="mdi mdi-plus"></i> Add</button>
                                <table class="table table-bordered inputKeyHighlightsBox">  
                                    @foreach ($key_highlights as $key)
                                    <tr>
                                        <td><input type="text" name="key_highlights[]" class="form-control" autocomplete="off" placeholder="Key Highlights" value="{{$key}}" required></td>
                                        <td><button type="button" class="btn btn-outline-danger waves-effect waves-light removePriceRow">X</button></td>
                                    </tr> 
                                    @endforeach  
                                </table>
                            </div>
                            @error('key_highlights')
                            <span class="help-block">{{$errors->first('key_highlights')}}</span>
                             @enderror
                        </div>
                        @php
                            $amenities_array = (!empty($result->amenities))?explode(',', $result->amenities):array();
                        @endphp
                        <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label">Amenities</label>
                            <div class="col-sm-10">
                                <?php /*<select  class="form-control" name="amenities[]" multiple required>
                                    @foreach ($amenities as $key)
                                    <option value="{{$key->id}}" {{ in_array($key->id,$amenities_array) ? 'selected' : '' }}>{{$key->title}}</option>
                                    @endforeach
                                </select> */ ?>
                                <div style="border:1px solid #ddd; padding:5px;">
                                @foreach ($amenities as $key)
                                    <div style="display: inline-block; padding: 5px 10px; width:24%;">
                                        <input type="checkbox" required id="amenities{{$key->id}}" name="amenities[]" value="{{$key->id}}" {{ in_array($key->id,$amenities_array) ? 'checked' : '' }}>
                                        <lebel for="amenities{{$key->id}}"> {{$key->title}}</lebel>
                                    </div>
                                @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label">Property Status</label>
                            <div class="col-sm-10">
                                <select  class="form-control" name="property_status" required>
                                    <option value="">select</option>
                                    @foreach ($property_status as $key)
                                    <option value="{{$key->id}}" {{ $result->property_status==$key->id ? 'selected' : '' }} >{{$key->title}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label">Builder</label>
                            <div class="col-sm-10">
                                <select  class="form-control" name="builder" required>
                                    <option value="">select</option>
                                    @foreach ($builder as $key)
                                    <option value="{{$key->id}}" {{ $result->builder==$key->id ? 'selected' : '' }}>{{$key->title}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Image</label>
                            <div class="col-sm-10">
                                <input type="file" name="image" class="form-control" autocomplete="off">
                                <input type="hidden" name="old_img"  value="{{ $result->image }}">
                                @if(!empty($result->image))
                                <div class="galleryImg" id="main_img">
                                    <img src="{{ url('uploads/property/'.$result->image) }}" width="100" class="rounded avatar-lg">
                                </div>
                                @endif
                                @error('image')
                                <span class="help-block">{{$errors->first('image')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Image Alt</label>
                            <div class="col-sm-10">
                                <input type="text" name="main_img_alt" class="form-control" value="{{ $result->img_alt }}" placeholder="Enter image alt" autocomplete="off" required>
                                @error('main_img_alt')
                                <span class="help-block">{{$errors->first('main_img_alt')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Brochure ( upload PDF file only)</label>
                            <div class="col-sm-10">
                                <input type="file" name="brochure" class="form-control" autocomplete="off" accept=".pdf">
                                <input type="hidden" name="old_brochure"  value="{{ $result->brochure }}">
                                @if(!empty($result->brochure))
                                <a href="{{ url('uploads/property/'.$result->brochure) }}" target="_blank">View Brochure</a>
                                @endif
                                @error('coin_image')
                                <span class="help-block">{{$errors->first('brochure')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label">Image Gallery</label>
                            <div class="col-sm-10">
                            <div class="row" style="width: 100%;"></div>
                                <button type="button" class="btn btn-outline-primary waves-effect waves-light addGalleryImage" style="margin-bottom: 5px;"><i class="mdi mdi-plus"></i> Add</button>
                                <div class=""></div>
                                <table class="table table-bordered inputBox">
                                    <tr>
                                        <th>Image  (850 * 570)</th>
                                        <th>Image Alt</th>
                                        <th></th>
                                    </tr>
                            @foreach ($gallery as $key)
                                    <tr>
                                        <td width="20%">
                                            <img src="{{ url('uploads/property/'.$key->image) }}" class="rounded avatar-lg" width="100" height="70">
                                        </td>
                                        <th>
                                            <div class="input-group">
                                            <input type="text" class="form-control alt_input_{{$key->id}}" value="{{$key->img_alt}}" placeholder="Enter Image Alt">
                                         <a class="btn btn-outline-primary waves-effect waves-light" title="Update Image Alt" onclick="updateGalleryAlt({{$key->id}})">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                </div>
                                        </th>
                                        <th width="5%">
                                            <a href="{{ url('property/destroy_gallery/'.$key->id.'/'.$result->id) }}" class="btn btn-outline-danger waves-effect waves-light" onclick="return confirm('Are You Sure Want to Delete This')">X</a>
                                        </th>
                                    </tr>
                                     @endforeach
                                </table>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label">Price Table</label>
                            <div class="col-sm-10">
                            <div class="row" style="width: 100%;"></div>
                                <button type="button" class="btn btn-outline-primary waves-effect waves-light addPriceTable" style="margin-bottom: 5px;"><i class="mdi mdi-plus"></i> Add</button>
                                <table class="table table-bordered inputPriceBox">
                                    <tr>
                                        <th>Unit Type</th>
                                        <th>Area</th>
                                        <th>Price*</th>
                                        <th></th>
                                    </tr>
                                    @foreach ($unitPrice as $key)
                                    <tr>
                                        <td><input type="text" value="{{$key->unit_type}}" class="form-control" disabled></td>
                                        <td><input type="text" value="{{$key->unit_area}}" class="form-control" disabled></td>
                                        <td><input type="text" value="{{$key->unit_price}}" class="form-control" disabled></td>
                                        <td><a href="{{ url('property/destroy_unit_data/'.$key->id.'/'.$result->id) }}" class="btn btn-outline-danger waves-effect waves-light" onclick="return confirm('Are You Sure Want to Delete This')">X</a></td>
                                    </tr>
                                    @endforeach
                                </table>
                                
                            </div>
                        </div>
                         <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Payment Plan</label>
                            <div class="col-sm-10">
                                <textarea name="payment_plan" class="form-control" placeholder="Enter payment plan">{{$result->payment_plan}}</textarea>
                                @error('payment_plan')
                                <span class="help-block">{{$errors->first('payment_plan')}}</span>
                                @enderror
                            </div>
                        </div>
                         <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label">Site Plan / Floor Plan</label>
                            <div class="col-sm-10">
                            <div class="row" style="width: 100%;"></div>
                                <button type="button" class="btn btn-outline-primary waves-effect waves-light addSitePlan" style="margin-bottom: 5px;"><i class="mdi mdi-plus"></i> Add</button>
                                <table class="table table-bordered SitePlanBox">
                                    <tr>
                                        <th width="10%">Image</th>
                                        <th>Title</th>
                                        <th>Image Alt</th>
                                        <th width="5%"></th>
                                    </tr>
                                    @foreach ($sitePlan as $key)
                                    <tr>
                                        <td><img src="{{ url('uploads/site_plan/'.$key->image) }}" class="rounded avatar-lg" width="70" height="70"></td>
                                        <td><input type="text" value="{{$key->title}}" class="form-control FloorTitleInput_{{$key->id}}" placeholter="Enter Title"></td>
                                        <td><input type="text" value="{{$key->img_alt}}" class="form-control FloorAltInput_{{$key->id}}" placeholder="Enter Image Alt"></td>
                                        <td>
                                            <a class="btn btn-outline-primary waves-effect waves-light" title="Update Floor Plan Data" onclick="updateFloorPlanData({{$key->id}})"> 
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="{{ url('property/destroy_site_plan_data/'.$key->id.'/'.$result->id) }}" class="btn btn-outline-danger waves-effect waves-light" onclick="return confirm('Are You Sure Want to Delete This')">X</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </table>
                                
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label">Questions and Answers</label>
                            <div class="col-sm-10">
                            <div class="row" style="width: 100%;"></div>
                                <button type="button" class="btn btn-outline-primary waves-effect waves-light addQueAnsTable" style="margin-bottom: 5px;"><i class="mdi mdi-plus"></i> Add</button>
                                <table class="table table-bordered inputQueAnsBox">
                                    <tr>
                                        <th>Questions</th>
                                        <th>Answers</th>
                                        <th></th>
                                    </tr>
                                    @foreach ($QueAnsData as $key)
                                    <tr>
                                        <td>{{$key->question}}</td>
                                        <td>{{$key->answer}}</td>
                                        <td><a href="{{ url('property/destroy_que_ans_data/'.$key->id.'/'.$result->id) }}" class="btn btn-outline-danger waves-effect waves-light" onclick="return confirm('Are You Sure Want to Delete This')">X</a></td>
                                    </tr>
                                    @endforeach
                                </table>
                                
                            </div>
                        </div>
                        <div style="display:none;">
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Meta Title</label>
                            <div class="col-sm-10">
                                <input type="text" name="meta_title" class="form-control" value="{{$result->meta_title}}" autocomplete="off" >
                                @error('meta_title')
                                <span class="help-block">{{$errors->first('meta_title')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Meta Keywords</label>
                            <div class="col-sm-10">
                                <input type="text" name="meta_keywords" class="form-control" value="{{$result->meta_keywords}}" autocomplete="off" >
                                @error('meta_keywords')
                                <span class="help-block">{{$errors->first('meta_keywords')}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-sm-2 col-form-label">Meta Description</label>
                            <div class="col-sm-10">
                                <input type="text" name="meta_description" class="form-control" value="{{$result->meta_description}}" autocomplete="off" >
                                @error('meta_description')
                                <span class="help-block">{{$errors->first('meta_description')}}</span>
                                @enderror
                            </div>
                        </div>
                        </div>
                        <div class="form-group row">
                            <label for="example-url-input" class="col-sm-2 col-form-label">Status</label>
                            <div class="col-sm-10">
                                <select  class="form-control" name="status">
                                    <option value="1" {{ $result->status=='1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $result->status=='0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-outline-success btn-lg">Submit</button>
                        </div>
                    </form>

                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->




    </div> <!-- container-fluid -->
@endsection
