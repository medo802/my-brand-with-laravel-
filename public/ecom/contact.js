$("._form").submit(function(e){
    e.preventDefault();

    var name = $('._name').val();
    var email = $('._email').val();
    var subject = $('._subject').val();
    var message = $('._message').val();

    if(!name){ $('._name').attr('placeholder', 'Enter your name '); }
    if(!email){ $('._email').attr('placeholder', 'Enter your email '); }
    if(!subject){ $('._subject').attr('placeholder', 'Enter your subject '); }
    if(!message){ $('._message').attr('placeholder', 'Enter your message '); }

    if(name && email && subject && message){
        $.ajax({
            url: '/save_ms',
            method: "POST",
            data: {
                name: name,
                email: email,
                subject: subject,
                message: message,
                _token: _token
            },
            success: function(data){
                $('.call').html(data) ;


                setTimeout(()=>{
                   $('._name').val('') ;
                   $('._email').val('') ;
                   $('._subject').val('') ;
                   $('._message').val('') ;
                   $('.call').css("display" , "none") ;

                } , 2000)

            },
            error: function(error){
                console.log("Error:", error);
            }
        });
    }
});

