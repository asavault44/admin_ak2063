<div class="row" style="margin: 75px 0px 25px 0px;">
    <div class="col-md-9 col-sm-12">
        <h3 class="title_content">Highlights</h3>
    </div>
    <div class="col-md-3 col-sm-12">
        <button type="button" data-toggle="modal" data-target="#add_highlight" class="btn btn-info btn-md">Add a
            highlight
            <span lass="m-l-5"><i class="fa fa-plus-square"></i></span>
        </button>
    </div>
</div>

<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12 ">
        <?php if (!empty($elements)) {
            ?>
            <div class="x_panel">
                <div class="x_content">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card-box table-responsive">
                                <table id="datatable-responsive2"
                                       class="table table-striped table-bordered dt-responsive" cellspacing="0"
                                       width="100%">
                                    <thead>
                                    <tr>
                                        <th style="width:45%;">Title</th>
                                        <th style="width:20%;">Publication date</th>
                                        <th style="width:15%;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($elements as $value) { ?>

                                        <tr>
                                            <td><?= $value->title_en; ?></td>
                                            <td><?= $value->publication_date; ?></td>
                                            <td style="text-align:center;">
                                                <div class="btn-group" role="group" aria-label="group-453">
                                                    <a title="View" class="btn btn-view btn_view_highlight"
                                                       id='<?php echo $value->id; ?>'><i class="fa fa-eye"></i></a>
                                                    <a title="Edit" class="btn btn-edit btn_edit_highlight"
                                                       id='<?php echo $value->id; ?>'><i class="fa fa-pencil"></i></a>
                                                    <a title="Delete" class="btn btn-delete btn_delete_highlight"
                                                       id='<?php echo $value->id; ?>'
                                                       image_banner_en="<?php echo $value->image_banner_en; ?>"
                                                       image_banner_fr="<?php echo $value->image_banner_fr; ?>"><i
                                                                class="fa fa-trash-o"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        } else {
            echo '<div class="alert alert-info" role="alert">No data found</div>';
        }
        ?>


        <!-- Modal: Add Event -->
        <div id="add_highlight" class="modal fade" role="dialog" aria-labelledby="modal_formLabel" aria-hidden="true">
            <form id="form_save_highlight" method="POST" class="form-horizontal" enctype="multipart/form-data"
                  accept-charset="utf-8">
                <div class="modal-dialog modal-lg">
                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                            <h4 class="modal-title title_content_modal">Add a highlight</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-body">

                                <div class="form-group">
                                    <label class="control-label col-md-3">Title (en)<span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                        <input name="title_en" class="form-control" type="text" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Title (fr)<span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                        <input name="title_fr" class="form-control" type="text" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Description (en)<span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                        <textarea name="description_en" class="form-control" required
                                                  maxlength="700"></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Description (fr)<span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                        <textarea name="description_fr" class="form-control" required
                                                  maxlength="700"></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Learn more link (en)</label>
                                    <div class="col-md-9">
                                        <input name="learn_more_link" class="form-control" type="text">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Learn more link (fr)</label>
                                    <div class="col-md-9">
                                        <input name="learn_more_link_fr" class="form-control" type="text">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Registration link (en)</label>
                                    <div class="col-md-9">
                                        <input name="registration_link" class="form-control" type="text">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Registration link (fr)</label>
                                    <div class="col-md-9">
                                        <input name="registration_link_fr" class="form-control" type="text">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Download link (en)</label>
                                    <div class="col-md-9">
                                        <input name="download_link" class="form-control" type="text">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Download link (fr)</label>
                                    <div class="col-md-9">
                                        <input name="download_link_fr" class="form-control" type="text">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Image banner (en)<span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                        <input name="image_banner_en" class="form-control" type="file" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Image banner (fr)</label>
                                    <div class="col-md-9">
                                        <input name="image_banner_fr" class="form-control" type="file">
                                    </div>
                                </div>


                            </div>
                            <div class="modal-footer">
                                <input type="submit" class="btn btn-primary" value="Save"/>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>


    </div>
</div>
