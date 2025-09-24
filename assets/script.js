(function($){
    $(document).on('submit', '#cis-form', function(e){
    e.preventDefault();
    let form = $(this);
    let data = {
    action: 'cis_submit',
    nonce: cis_ajax.nonce,
    cis_input: form.find('input[name="cis_input"]').val()
    };
    $.post(cis_ajax.ajax_url, data, function(response){
    if(response.success){
    $('#cis-response').html('<p style="color:green">'+response.data.message+'</p>');
    form[0].reset();
    } else {
    $('#cis-response').html('<p style="color:red">'+response.data.message+'</p>');
    }
    });
    });
})(jQuery);