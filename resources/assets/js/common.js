window.submitAjax = async (url,data,method='post') =>{
    let  res =  await $.ajax({
        url:url,
        data:data,
        method:method,
        processData:false,
        contentType:false   
    })
    return res;
}