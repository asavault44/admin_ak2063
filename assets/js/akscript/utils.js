function submitForm(form){
	console.log(form);
	//var form = $(this);
    //e.preventDefault();
    var formData = new FormData(form);
    /*console.log(formData);
    console.log(form.action);
    console.log(window.location.origin);
    console.log(window.location.host);
    console.log(form.getAttribute("data-redirect"));*/
    const redirect = form.getAttribute("data-redirect")
    //return;
    $.ajax({
        type: "post",
        url: form.action,
        data: formData,
        contentType: false,
        processData: false,
        success: function (data) {
            // $('.modal').modal('toggle');
            toastr.options = {
                "closeButton": false,
                "debug": false,
                "newestOnTop": false,
                "progressBar": false,
                "positionClass": "toast-bottom-right",
                "preventDuplicates": true,
                "onclick": null,
                "showDuration": "100",
                "hideDuration": "2000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };
            toastr.success('Record added successfully');
            setTimeout(function () {
                window.location.href = redirect;
            }, 1000);
        },
        error: function (error) {
            alert("Error adding data");
            console.log(error);
        }
    });
    //console.log("rat")
}