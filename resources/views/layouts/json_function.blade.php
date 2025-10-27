<script>
    $(document).ready(function() {
        $('select[name="country_id"]').on('change', function() {
            var country_id = $(this).val();
            if (country_id) {
                $.ajax({
                    url: "{{ URL::to('get_governoratees') }}/" + country_id,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $('select[name="governorate_ides"]').empty();
                        $('select[name="city_id"]').empty();
                        $('select[name="area_id"]').empty();
                        $('select[name="area_id"]').append('<option value="" selected disabled>{{ trans('patient_trans.select_option') }}</option>');
                        $('select[name="city_id"]').append('<option value="" selected disabled>{{ trans('patient_trans.select_option') }}</option>');
                        $('select[name="governorate_ides"]').append('<option value="" selected disabled>{{ trans('patient_trans.select_option') }}</option>');
                        $.each(data, function(key, value) {
                            $('select[name="governorate_ides"]').append('<option value="' +
                            key + '">' + value + '</option>');
                        });
                    },
                });

            } else {
                console.log('AJAX load did not work');
            }
        });

    });
    function get_city(governorate_ides)
     {
           var governorate_ides =governorate_ides;
            if (governorate_ides) {
                              $.ajax({
                                    url: "{{ URL::to('get_city') }}/" + governorate_ides,
                                    type: "GET",
                                    dataType: "json",
                                    success: function(data) {
                                        $('select[name="city_id"]').empty();
                                        $('select[name="area_id"]').empty();
                                        $('select[name="area_id"]').append('<option value="" selected disabled>{{ trans('patient_trans.select_option') }}</option>');
                                        $('select[name="city_id"]').append('<option value="" selected disabled>{{ trans('patient_trans.select_option') }}</option>');
                                        $.each(data, function(key, value) {
                                            $('select[name="city_id"]').append('<option value="' + key + '">' + value + '</option>');
                                        });
                                    },
                                });

                            } else {
                                console.log('AJAX load did not work');
                            }
        }
     function get_area(city_id) 
                    {
                        var city_id =city_id;
                        if (city_id) 
                             {
                            $.ajax
                            ({
                                url: "{{ URL::to('get_area') }}/" + city_id,
                                type: "GET",
                                dataType: "json",
                                success: function(data) 
                                {
                                     $('select[name="area_id"]').empty();
                                     $('select[name="area_id"]').append('<option value="" selected disabled>{{ trans('patient_trans.select_option') }}</option>');
                                    $.each(data, function(key, value)
                                    {
                                        $('select[name="area_id"]').append('<option value="' +
                                        key + '">' + value + '</option>');
                                    });
                                 },
                            });

                              } 
                              else 
                              {
                                 console.log('AJAX load did not work');
                              }
                    }

</script>