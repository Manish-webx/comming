        <!-- jQuery  -->
        <script src="{{ URL::asset('assets/js/jquery.min.js')}}"></script>
        <script src="{{ URL::asset('assets/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{ URL::asset('assets/js/metisMenu.min.js')}}"></script>
        <script src="{{ URL::asset('assets/js/jquery.slimscroll.js')}}"></script>
        <script src="{{ URL::asset('assets/js/waves.min.js')}}"></script>

        <script src="{{ URL::asset('assets/plugins/jquery-sparkline/jquery.sparkline.min.js')}}"></script>

        @yield('script')

        <!-- App js -->
        <script src="{{ URL::asset('assets/js/app.js')}}"></script>
        <!-- Required datatable js -->
        <script src="{{ URL::asset('assets/plugins/datatables/jquery.dataTables.min.js')}}"></script>
        <script src="{{ URL::asset('assets/plugins/datatables/dataTables.bootstrap4.min.js')}}"></script>
        <!-- Buttons examples -->
        <script src="{{ URL::asset('assets/plugins/datatables/dataTables.buttons.min.js')}}"></script>
        <script src="{{ URL::asset('assets/plugins/datatables/buttons.bootstrap4.min.js')}}"></script>
        <script src="{{ URL::asset('assets/plugins/datatables/jszip.min.js')}}"></script>
        <script src="{{ URL::asset('assets/plugins/datatables/pdfmake.min.js')}}"></script>
        <script src="{{ URL::asset('assets/plugins/datatables/vfs_fonts.js')}}"></script>
        <script src="{{ URL::asset('assets/plugins/datatables/buttons.html5.min.js')}}"></script>
        <script src="{{ URL::asset('assets/plugins/datatables/buttons.print.min.js')}}"></script>
        <script src="{{ URL::asset('assets/plugins/datatables/buttons.colVis.min.js')}}"></script>
        <!-- Responsive examples -->
        <script src="{{ URL::asset('assets/plugins/datatables/dataTables.responsive.min.js')}}"></script>
        <script src="{{ URL::asset('assets/plugins/datatables/responsive.bootstrap4.min.js')}}"></script>
        <!-- Datatable init js -->
        <script src="{{ URL::asset('assets/pages/datatables.init.js')}}"></script>
        <!-- sweet alert -->
        <script src="{{ URL::asset('assets/plugins/sweet-alert2/sweetalert2.min.js')}}"></script>
        <script src="{{ URL::asset('assets/pages/sweet-alert.init.js')}}"></script>
        <script src="{{ URL::asset('parsley/parsley.js')}}"></script>
        @yield('script-bottom')

        <script>
        $(document).ready(function(){
            $('form').parsley();
            $(".addGalleryImage").on('click',function(){
                var inputFile = `<div style="margin:10px 0px 10px 0px;" class="imgRow"><div style="width:100%;">
                <button type="button" class="btn btn-outline-danger waves-effect waves-light removeGalleryImageRow">X</button></div></div>`;
                
                var inputFile = `<tr>
                                    <td><input type="file" name="gallery[]" class="form-control" autocomplete="off" required></td>
                                    <td><input type="text" name="img_alt[]" class="form-control" autocomplete="off" required placeholder="Enter image alt"></td>
                                    <td><button type="button" class="btn btn-outline-danger waves-effect waves-light removePriceRow">X</button></td>
                                </tr>`;
                $(".inputBox").append(inputFile);
            });

            $(".addPriceTable").on('click',function(){
                var inputFile = `<tr>
                                    <td><input type="text" name="unit_type[]" class="form-control" autocomplete="off" placeholder="Unit Type" required></td>
                                    <td><input type="text" name="unit_area[]" class="form-control" autocomplete="off" placeholder="Area" required></td>
                                    <td><input type="text" name="unit_price[]" class="form-control" autocomplete="off" placeholder="Price*" required></td>
                                    <td><button type="button" class="btn btn-outline-danger waves-effect waves-light removePriceRow">X</button></td>
                                </tr>`;
                $(".inputPriceBox").append(inputFile);
            });
            $(".addQueAnsTable").on('click',function(){
                var inputFile = `<tr>
                                    <td><input type="text" name="question[]" class="form-control" autocomplete="off" placeholder="Question" required></td>
                                    <td><textarea class="form-control" name="answer[]" placeholder="answer"></textarea></td>
                                    <td><button type="button" class="btn btn-outline-danger waves-effect waves-light removePriceRow">X</button></td>
                                </tr>`;
                $(".inputQueAnsBox").append(inputFile);
            });
            $(".addLocationAdvantage").on('click',function(){
                var inputFile = `<tr>
                                    <td><input type="text" name="location_advantage[]" class="form-control" autocomplete="off" placeholder="Location Advantage" required></td>
                                    <td><button type="button" class="btn btn-outline-danger waves-effect waves-light removePriceRow">X</button></td>
                                </tr>`;
                $(".inputLocationAdvantageBox").append(inputFile);
            });
            $(".addKeyHighlights").on('click',function(){
                var inputFile = `<tr>
                                    <td><input type="text" name="key_highlights[]" class="form-control" autocomplete="off" placeholder="Key Highlights" required></td>
                                    <td><button type="button" class="btn btn-outline-danger waves-effect waves-light removePriceRow">X</button></td>
                                </tr>`;
                $(".inputKeyHighlightsBox").append(inputFile);
            });
            $(document).on('click',".removePriceRow", function () {
                $(this).closest('tr').remove();
            });
            
            $(".addTags").on('click',function(){
                var inputFile = `<tr>
                                    <td><input type="text" name="tags[]" class="form-control" autocomplete="off" placeholder="Enter Tag" required></td>
                                    <td><button type="button" class="btn btn-outline-danger waves-effect waves-light removePriceRow">X</button></td>
                                </tr>`;
                $(".inputLocationAdvantageBox").append(inputFile);
            });
            
            $(".addSitePlan").on('click',function(){
                var inputFile = `<tr>
                                    <td><input type="file" name="site_plan_image[]" class="form-control" autocomplete="off" required></td>
                                    <td><input type="text" name="site_plan[]" class="form-control" autocomplete="off" placeholder="Enter title" required></td>
                                    <td><input type="text" name="site_plan_image_alt[]" class="form-control" autocomplete="off"  placeholder="Enter image alt" required></td>
                                    <td><button type="button" class="btn btn-outline-danger waves-effect waves-light removePriceRow">X</button></td>
                                </tr>`;
                $(".SitePlanBox").append(inputFile);
            });
            
        });
        $(document).on('change',"input[type='file']", function () {
                if(this.files[0].size > 50000000) {
                alert("Please upload file less than 50MB. Thanks!!");
                $(this).val('');
                }
            });
            $(document).on('click',".removeGalleryImageRow", function () {
                $(this).closest('.imgRow').remove();
            });

        function show_price_tab(current_tab){
            $(".mytablink").removeClass("active");
            $("#"+current_tab).addClass("active");
            $(".custom_tab").hide();
            $(".custom_tab").removeClass('active').removeClass('show');
            $("."+current_tab).show();
        }

function toggleCategory(ELEMENT)
{
    $(".custom_panel").hide("slow");
    $("#"+ELEMENT).slideToggle( "slow" );
}

function get_location_data(CITY_VAL)
{
            var token =  '<?php echo csrf_token(); ?>';
            $.ajax({
                type : 'GET',
                url : "<?php echo url('property_get_location_data'); ?>",
                data : {'_token' : token,'city_id':CITY_VAL},
                beforeSend:function(){
                    //swal({text:"Please wait ...",showConfirmButton: false});
                },
                success : function(responseData){
                    if(responseData!="")
                    {
                        $("#locationSelect").html(responseData);
                        //swal.close(); 
                    }
                }
            });
}

$(document).ready(function(){
    $(".event_type").on("change",function(){
        var ev = $(this).val();
        if(ev=='video')
        {
            $(".image_row").hide();
            $(".video_row").show();
        }else{
            $(".video_row").hide();
            $(".image_row").show();
        }
    });
    
    $(".testType").on("change",function(){
        var ev = $(this).val();
        if(ev=='Video')
        {
            $(".imageBlock").hide();
            $(".description").html('Video URL');
        }else{
            $(".imageBlock").show();
            $(".description").html('Description');
        }
    });
    
});

function updateGalleryAlt(INPUTID)
{
    if(INPUTID)
    {
        var token =  '<?php echo csrf_token(); ?>';
        var IMG_ALT = $(`.alt_input_${INPUTID}`).val();
        $.ajax({
                type : 'POST',
                url : "<?php echo url('property/updateGalleryAlt'); ?>",
                data : {'_token' : token,'img_alt':IMG_ALT,'ID':INPUTID},
                beforeSend:function(){
                    //swal({text:"Please wait ...",showConfirmButton: false});
                },
                success: function(responseData){
                    if(responseData.success){
                        alert("Record updated successfully!");
                    } else {
                        alert("Update failed!");
                    }
                }

            });
    }
    
}
function updateFloorPlanData(INPUTID)
{
    if(INPUTID)
    {
        var token =  '<?php echo csrf_token(); ?>';
        var IMG_ALT = $(`.FloorAltInput_${INPUTID}`).val();
        var TITLE = $(`.FloorTitleInput_${INPUTID}`).val();
        $.ajax({
                type : 'POST',
                url : "<?php echo url('property/updateFloorPlanData'); ?>",
                data : {'_token' : token,'title':TITLE,'img_alt':IMG_ALT,'ID':INPUTID},
                beforeSend:function(){
                    //swal({text:"Please wait ...",showConfirmButton: false});
                },
                success: function(responseData){
                    if(responseData.success){
                        alert("Record updated successfully!");
                    } else {
                        alert("Update failed!");
                    }
                }
            });
    }
    
}
</script>