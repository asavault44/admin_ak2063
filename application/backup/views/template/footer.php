<!-- footer content -->
<footer>
  <div class="pull-right" style="font-size: 13px;">
    © <a href="https://akademiya2063.org">AKADEMIYA2063</a>&nbsp;2020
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
jQuery(document).ready(function ()
{
  /* Initialization */
  tinymce.init({
    selector: '#content_en,#content_fr',
    branding: false,
    plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
    imagetools_cors_hosts: ['picsum.photos'],
    menubar: 'file edit view insert format tools table help',
    toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
    toolbar_sticky: true,
    image_advtab: true,
    height: 400,
    height: 600,
    image_caption: true,
    quickbars_selection_toolbar: 'bold italic | quicklink h2 h3 blockquote quickimage quicktable',
    noneditable_noneditable_class: "mceNonEditable",
    toolbar_mode: 'sliding',
    contextmenu: "link image imagetools table",
   });



   /* Save COVID resource */
   $('form#form_save_covid_resources').submit(function(e) {

     var form = $(this);
     e.preventDefault();

    $.ajax({
        type: "POST",
        url: "<?php echo site_url('COVID_19_Research_Analysis/save/')?>",
        data: form.serialize(),
        dataType: "html",
        success: function(data){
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

          setTimeout(function() {
          window.location.reload();
        }, 2000);

        },
        error: function() { alert("Error adding data"); }
   });

});

  /* View COVID resource */
  $(document).delegate('.btn_view_resource','click', function(e) {
    var id = $(e.currentTarget).attr("id");
    $(location).attr('href', '<?php echo site_url('COVID_19_Research_Analysis/view/') ?>' +  id );
  });


  /* Delete COVID resource */
  $(document).delegate('.btn_delete_resource','click', function (e) {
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
  				url: '<?php echo site_url('COVID_19_Research_Analysis/delete/') ?>'  +  id ,
  				type: "POST",
  				dataType: "HTML",
  				success: function (data) {
            Swal.fire(
              'Deleted!',
              'This record has been successfully deleted',
              'success'
            ).then((result) => {
            window.location.reload();})
  				},
  				error: function (jqXHR, textStatus, errorThrown) {
  					alert('Error deleting data');
  				}
  			});

    }
  })
  });



  });
</script>
</body>
</html>
