<!-- footer content -->
<footer>
    <div class="pull-right" style="font-size: 13px;">
        © <a href="https://akademiya2063.org" target="_blank">AKADEMIYA2063</a>&nbsp;<?php echo date("Y"); ?>
    </div>
</footer>
<!-- /footer content -->
</div>
</div>

<!-- jQuery -->
<script src="<?php echo base_url(); ?>assets/vendors/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="<?php echo base_url(); ?>assets/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- NProgress -->
<script src="<?php echo base_url(); ?>assets/vendors/nprogress/nprogress.js"></script>
<!-- Datatables -->
<script src="<?php echo base_url(); ?>assets/vendors/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<!-- Custom Theme Scripts -->
<script src="<?php echo base_url(); ?>assets/build/js/custom.js"></script>
<!-- Sweetalert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.js"></script>
<!-- TinyMCE -->
<script src="<?php echo base_url(); ?>assets/vendors/tinymce/tinymce.min.js"></script>
<!-- Toastr -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script>
    jQuery(document).ready(function () {
        /* Initialization */
        tinymce.init({
            selector: '#content_en,#content_fr',
            branding: false,
            plugins: 'print preview paste importcss searchreplace autolink directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount textpattern noneditable charmap emoticons filemanager responsivefilemanager',
            imagetools_cors_hosts: ['picsum.photos'],
            menubar: 'file edit view insert format tools table',
            toolbar1: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview print | insertfile image media template link anchor codesample | ltr rtl',
            toolbar2: "| responsivefilemanager | link unlink anchor | image media | forecolor backcolor  | print preview code ",
            toolbar_sticky: true,
            image_advtab: true,
            height: 400,
            height: 600,
            image_caption: true,
            quickbars_selection_toolbar: 'bold italic | quicklink h2 h3 blockquote quickimage quicktable',
            noneditable_noneditable_class: "mceNonEditable",
            toolbar_mode: 'sliding',
            contextmenu: "link image imagetools table",
            external_filemanager_path: "<?php echo base_url(); ?>assets/vendors/tinymce/plugins/filemanager/",
            filemanager_title: "AKADEMIYA2063",
            external_plugins: {
                "responsivefilemanager": "../tinymce/plugins/responsivefilemanager/plugin.min.js"
            },
        });

        /* Add COVID resource */
        $('.btn_add_resource').on('click', function (e) {
            var category = $(e.currentTarget).attr("category");
            var type = $(e.currentTarget).attr("type2");
            $(location).attr('href', '<?php echo site_url('COVID_19_Research_Analysis/add/') ?>' + category + '/' + type);

        });

        /* Save COVID resource */
        $('form#form_save_covid_resources').submit(function (e) {

            var form = $(this);
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "<?php echo site_url('COVID_19_Research_Analysis/save/')?>",
                data: formData,
                contentType: false,
                processData: false,
                success: function (data) {
                    $('.modal').modal('toggle');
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
                        window.location.href = '<?php echo site_url("COVID_19_Research_Analysis/") ?>' + data.replace(/['"]+/g, '');
                    }, 1000);

                },
                error: function () {
                    alert("Error adding data");
                }
            });

        });

        /* Edit COVID resource */
        $('.btn_edit_resource').on('click', function (e) {
            var id = $(e.currentTarget).attr("id");
            $(location).attr('href', '<?php echo site_url('COVID_19_Research_Analysis/edit/') ?>' + id);

        });

        /* Update COVID resource */
        $('form#form_edit_covid_resources').submit(function (e) {

            var form = $(this);
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "<?php echo site_url('COVID_19_Research_Analysis/update/')?>",
                data: formData,
                contentType: false,
                processData: false,
                success: function (data) {
                    $('.modal').modal('toggle');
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
                    toastr.success('Record updated successfully');
                    setTimeout(function () {
                        window.location.href = '<?php echo site_url("COVID_19_Research_Analysis/") ?>' + data.replace(/['"]+/g, '');
                    }, 1000);

                },
                error: function () {
                    alert("Error updating data");
                }
            });

        });

        /* View COVID resource */
        $(document).delegate('.btn_view_resource', 'click', function (e) {
            var id = $(e.currentTarget).attr("id");
            $(location).attr('href', '<?php echo site_url('COVID_19_Research_Analysis/view/') ?>' + id);
        });


        /* Delete COVID resource */
        $(document).delegate('.btn_delete_resource', 'click', function (e) {
            var id = $(e.currentTarget).attr("id");
            var illustration_filename = $(e.currentTarget).attr("illustration_filename");
            var illustration_filename_fr = $(e.currentTarget).attr("illustration_filename_fr");
            if ($(e.currentTarget).attr("mytype")) {
                var third_arg = $(e.currentTarget).attr("illustration_filename_thumb");
                var fourth_arg = $(e.currentTarget).attr("illustration_filename_thumb_fr");
            } else {
                var third_arg = $(e.currentTarget).attr("pdf_file_en");
                var fourth_arg = $(e.currentTarget).attr("pdf_file_fr");
            }


            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.value) {
                    $.ajax(
                        {
                            url: '<?php echo site_url('COVID_19_Research_Analysis/delete/') ?>' + id + '/' + illustration_filename + '/' + illustration_filename_fr + '/' + third_arg + '/' + fourth_arg,
                            type: "POST",
                            dataType: "HTML",
                            success: function (data) {
                                Swal.fire(
                                    'Deleted!',
                                    'This record has been successfully deleted',
                                    'success'
                                ).then((result) => {
                                    window.location.reload();
                                })
                            },
                            error: function (jqXHR, textStatus, errorThrown) {
                                alert('Error deleting data');
                            }
                        });

                }
            })
        });


        // Edit Webinar. Populate the modal
        $('#edit_webinar').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            $("#form_edit_webinar #id").val(button.data('id'));
            $("#form_edit_webinar #date_webinar").val(button.data('date_webinar'));
            $("#form_edit_webinar #title_en").val(button.data('title_en'));
            $("#form_edit_webinar #title_fr").val(button.data('title_fr'));
            $("#form_edit_webinar #id_category").val(button.data('id_category'));
            $("#form_edit_webinar #description_en").val(button.data('description_en'));
            $("#form_edit_webinar #description_fr").val(button.data('description_fr'));
            $("#form_edit_webinar #creation_date").val(button.data('creation_date'));
            $("#form_edit_webinar #url_embed").val(button.data('url_embed'));
            $("#form_edit_webinar #url_embed_fr").val(button.data('url_embed_fr'));
        });

        /* Update Webinar */
        $('form#form_edit_webinar').submit(function (e) {

            var form = $(this);
            e.preventDefault();

            $.ajax({
                type: "POST",
                url: "<?php echo site_url('Webinars/update/')?>",
                data: form.serialize(),
                dataType: "html",
                success: function (data) {
                    $('#edit_webinar.modal').modal('toggle');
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
                    toastr.success('Record updated successfully');
                    setTimeout(function () {
                        window.location.href = '<?php echo site_url("Webinars/") ?>';
                    }, 1000);

                },
                error: function () {
                    alert("Error updating data");
                }
            });

        });


        /* View Webinar */
        $(document).delegate('.btn_view_webinar', 'click', function (e) {
            var id = $(e.currentTarget).attr("id");
            $(location).attr('href', '<?php echo site_url('Webinars/view/') ?>' + id);
        });


        /* Save Webinar */
        $('form#form_save_webinar').submit(function (e) {

            var form = $(this);
            e.preventDefault();

            $.ajax({
                type: "POST",
                url: "<?php echo site_url('Webinars/save/')?>",
                data: form.serialize(),
                dataType: "html",
                success: function (data) {
                    $('#add_webinar.modal').modal('toggle');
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
                        window.location.href = '<?php echo site_url("Webinars/") ?>';
                    }, 1000);

                },
                error: function () {
                    alert("Error adding data");
                }
            });

        });


        /* Delete Webinar */
        $(document).delegate('.btn_delete_webinar', 'click', function (e) {
            var id = $(e.currentTarget).attr("id");

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.value) {
                    $.ajax(
                        {
                            url: '<?php echo site_url('Webinars/delete/') ?>' + id,
                            type: "POST",
                            dataType: "HTML",
                            success: function (data) {
                                Swal.fire(
                                    'Deleted!',
                                    'This record has been successfully deleted',
                                    'success'
                                ).then((result) => {
                                    window.location.reload();
                                })
                            },
                            error: function (jqXHR, textStatus, errorThrown) {
                                alert('Error deleting data');
                            }
                        });

                }
            })
        });


        /* Add Featured content */
        $('.btn_add_featured_content').on('click', function (e) {
            var category = $(e.currentTarget).attr("category");
            $(location).attr('href', '<?php echo site_url('Featured_Content/add/') ?>');

        });

        /* Save Featured content */
        $('form#form_save_featured_content').submit(function (e) {

            var form = $(this);
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "<?php echo site_url('Featured_Content/save/')?>",
                data: formData,
                contentType: false,
                processData: false,
                success: function (data) {
                    $('.modal').modal('toggle');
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
                        window.location.href = '<?php echo site_url("Featured_Content/") ?>';
                    }, 1000);

                },
                error: function () {
                    alert("Error adding data");
                }
            });

        });

        /* View Featured content */
        $(document).delegate('.btn_view_featured_content', 'click', function (e) {
            var id = $(e.currentTarget).attr("id");
            $(location).attr('href', '<?php echo site_url('Featured_Content/view/') ?>' + id);
        });

        /* Delete Featured content */
        $(document).delegate('.btn_delete_featured_content', 'click', function (e) {
            var id = $(e.currentTarget).attr("id");
            var illustration_filename = $(e.currentTarget).attr("illustration_filename");


            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.value) {
                    $.ajax(
                        {
                            url: '<?php echo site_url('Featured_Content/delete/') ?>' + id + '/' + illustration_filename,
                            type: "POST",
                            dataType: "HTML",
                            success: function (data) {
                                Swal.fire(
                                    'Deleted!',
                                    'This record has been successfully deleted',
                                    'success'
                                ).then((result) => {
                                    window.location.reload();
                                })
                            },
                            error: function (jqXHR, textStatus, errorThrown) {
                                alert('Error deleting data');
                            }
                        });

                }
            })
        });

        /* Edit Featured content */
        $('.btn_edit_featured_content').on('click', function (e) {
            var id = $(e.currentTarget).attr("id");
            $(location).attr('href', '<?php echo site_url('Featured_Content/edit/') ?>' + id);

        });

        /* Update Featured content */
        $('form#form_edit_featured_content').submit(function (e) {

            var form = $(this);
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "<?php echo site_url('Featured_Content/update/')?>",
                data: formData,
                contentType: false,
                processData: false,
                success: function (data) {
                    $('.modal').modal('toggle');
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
                    toastr.success('Record updated successfully');
                    setTimeout(function () {
                        window.location.href = '<?php echo site_url("Featured_Content/") ?>';
                    }, 1000);

                },
                error: function () {
                    alert("Error updating data");
                }
            });

        });


        /* View Media List */
        $(document).delegate('.btn_view_media_list', 'click', function (e) {
            var id = $(e.currentTarget).attr("id");
            $(location).attr('href', '<?php echo site_url('Media_List/view/') ?>' + id);
        });

        /* Save Press release */
        $('form#form_save_press_release').submit(function (e) {

            var form = $(this);
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "<?php echo site_url('Press_Releases/save/')?>",
                data: formData,
                contentType: false,
                processData: false,
                success: function (data) {
                    $('.modal').modal('toggle');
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
                        window.location.href = '<?php echo site_url("Press_Releases/") ?>';
                    }, 1000);

                },
                error: function () {
                    alert("Error adding data");
                }
            });

        });

        /* View Press release */
        $(document).delegate('.btn_view_press_release', 'click', function (e) {
            var id = $(e.currentTarget).attr("id");
            $(location).attr('href', '<?php echo site_url('Press_Releases/view/') ?>' + id);
        });


        /* Delete Press release */
        $(document).delegate('.btn_delete_press_release', 'click', function (e) {
            var id = $(e.currentTarget).attr("id");
            var pdf_press_rel_en = $(e.currentTarget).attr("pdf_press_rel_en");
            var pdf_press_rel_fr = $(e.currentTarget).attr("pdf_press_rel_fr");

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.value) {
                    $.ajax(
                        {
                            url: '<?php echo site_url('Press_Releases/delete/') ?>' + id + '/' + pdf_press_rel_en + '/' + pdf_press_rel_fr,
                            type: "POST",
                            dataType: "HTML",
                            success: function (data) {
                                Swal.fire(
                                    'Deleted!',
                                    'This record has been successfully deleted',
                                    'success'
                                ).then((result) => {
                                    window.location.reload();
                                })
                            },
                            error: function (jqXHR, textStatus, errorThrown) {
                                alert('Error deleting data');
                            }
                        });

                }
            })
        });

        /* Edit Press release */
        $('.btn_edit_press_release').on('click', function (e) {
            var id = $(e.currentTarget).attr("id");
            $(location).attr('href', '<?php echo site_url('Press_Releases/edit/') ?>' + id);

        });

        /* Update Press release */
        $('form#form_edit_press_release').submit(function (e) {

            var form = $(this);
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "<?php echo site_url('Press_Releases/update/')?>",
                data: formData,
                contentType: false,
                processData: false,
                success: function (data) {
                    $('.modal').modal('toggle');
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
                    toastr.success('Record updated successfully');
                    setTimeout(function () {
                        window.location.href = '<?php echo site_url("Press_Releases/") ?>';
                    }, 1000);

                },
                error: function () {
                    alert("Error updating data");
                }
            });

        });

//Press releases dataTables
        $('#datatable-responsive2').DataTable({
            "order": [[1, 'desc']]
        });

// Save event
        $('form#form_save_event').submit(function (e) {


            var form = $(this);
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: "post",
                url: "<?php echo base_url('events/save/');?>",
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
                        window.location.href = '<?php echo site_url("events/"); ?>';
                    }, 1000);
                },
                error: function (error) {
                    alert("Error adding data");
                    console.log(error);
                }
            });

        });

        /* View Event */
        $(document).delegate('.btn_view_event', 'click', function (e) {
            var id = $(e.currentTarget).attr("id");
            $(location).attr('href', '<?php echo site_url('events/view/') ?>' + id);
        });

        /* Delete Event */
        $(document).delegate('.btn_delete_event', 'click', function (e) {
            var id = $(e.currentTarget).attr("id");
            var image_banner = $(e.currentTarget).attr("image_banner");

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.value) {
                    $.ajax(
                        {
                            url: '<?php echo site_url('events/delete/') ?>' + id + '/' + image_banner,
                            type: "POST",
                            dataType: "HTML",
                            success: function (data) {
                                Swal.fire(
                                    'Deleted!',
                                    'This record has been successfully deleted',
                                    'success'
                                ).then((result) => {
                                    window.location.reload();
                                })
                            },
                            error: function (jqXHR, textStatus, errorThrown) {
                                alert('Error deleting data');
                            }
                        });

                }
            })
        });

        /* Edit event */
        $(document).delegate('.btn_edit_event', 'click', function (e) {
            const id = $(e.currentTarget).attr("id");
            $(location).attr('href', '<?php echo site_url('events/edit/') ?>' + id);
        });

        /* Update event */
        $('form#form_edit_event').submit(function (e) {

            var form = $(this);
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "<?php echo site_url('events/update/')?>",
                data: formData,
                contentType: false,
                processData: false,
                success: function (data) {
                    $('.modal').modal('toggle');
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
                    toastr.success('Record updated successfully');
                    setTimeout(function () {
                        window.location.href = '<?php echo site_url("events/") ?>';
                    }, 1000);

                },
                error: function () {
                    alert("Error updating data");
                }
            });

        });

        // Save highlight
        $('form#form_save_highlight').submit(function (e) {


            var form = $(this);
            e.preventDefault();
            var formData = new FormData(this);
            
            $.ajax({
                type: "post",
                url: "<?php echo base_url('highlights/save/');?>",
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
                        window.location.href = '<?php echo site_url("highlights/"); ?>';
                    }, 1000);
                },
                error: function (error) {
                    alert("Error adding data");
                    console.log(error);
                }
            });

        });

        /* View Highlight */
        $(document).delegate('.btn_view_highlight', 'click', function (e) {
            var id = $(e.currentTarget).attr("id");
            $(location).attr('href', '<?php echo site_url('highlights/view/') ?>' + id);
        });

        /* Delete Highlight */
        $(document).delegate('.btn_delete_highlight', 'click', function (e) {
            var id = $(e.currentTarget).attr("id");
            var image_banner = $(e.currentTarget).attr("image_banner");

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.value) {
                    $.ajax(
                        {
                            url: '<?php echo site_url('highlights/delete/') ?>' + id + '/' + image_banner,
                            type: "POST",
                            dataType: "HTML",
                            success: function (data) {
                                Swal.fire(
                                    'Deleted!',
                                    'This record has been successfully deleted',
                                    'success'
                                ).then((result) => {
                                    window.location.reload();
                                })
                            },
                            error: function (jqXHR, textStatus, errorThrown) {
                                alert('Error deleting data');
                            }
                        });

                }
            })
        });

        /* Edit highlight */
        $(document).delegate('.btn_edit_highlight', 'click', function (e) {
            const id = $(e.currentTarget).attr("id");
            $(location).attr('href', '<?php echo site_url('highlights/edit/') ?>' + id);
        });

        /* Update highlight */
        $('form#form_edit_highlight').submit(function (e) {

            var form = $(this);
            
            e.preventDefault();
            var formData = new FormData(this);
            

            $.ajax({
                type: "POST",
                url: "<?php echo site_url('highlights/update/')?>",
                data: formData,
                contentType: false,
                processData: false,
                success: function (data) {
                    $('.modal').modal('toggle');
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
                    toastr.success('Record updated successfully');
                    setTimeout(function () {
                        window.location.href = '<?php echo site_url("highlights/") ?>';
                    }, 1000);

                },
                error: function () {
                    alert("Error updating data");
                }
            });

        });

    });
</script>
<!--tiny MCE-->
<script src="https://cdn.tiny.cloud/1/xii4dqrb1yw5wyhe440owueq1f9zat17qycgr9m2mxz69am3/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
<script>
    tinymce.init({
        selector: 'textarea#tinyeditor',
        plugins: 'autosave save preview importcss searchreplace autolink directionality code visualblocks visualchars fullscreen image link media template codesample table charmap pagebreak nonbreaking anchor insertdatetime advlist lists wordcount help charmap quickbars emoticons',
        menubar: 'file edit view insert format tools table help',
        toolbar: 'undo redo | bold italic underline strikethrough fullscreen| fontfamily fontsize blocks | insertfile image media link | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | preview print | template anchor codesample | ltr rtl',
        autosave_ask_before_unload: true,
        autosave_interval: "1s",
        setup: function (editor) {
            editor.on('change', function () {
                tinymce.triggerSave();
            });
        }
    });
</script>
</body>
</html>
