window.loginSubmit = function(){
    $.ajax({
        url:`${home}/admin/post-login`,
        type:"POST",
        data:{email:$("#email").val(), password:$("#password").val(), 'remember': $('#remember').is(':checked'), _token:$('meta[name="csrf-token"]').attr('content')},
        success:function(response){
            if(response.status == "success"){
                window.location.href = `${home}`+'/admin/dashboard';
            }else{
                $("#loginModal").modal("show");
            }
        }
     })
    

}