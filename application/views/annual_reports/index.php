<div class="row" style="margin: 75px 0px 25px 0px;">
    <div class="col-md-9 col-sm-12">
        <h3 class="title_content">Annual Reports</h3>
    </div>
    <div class="col-md-3 col-sm-12">
        <a href="<?php echo base_url('annual_reports/add/'); ?>" class="btn btn-info btn-md">Add a Reports
            <span lass="m-l-5"><i class="fa fa-plus-square"></i></span>
        </a>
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
                                        <!--<th style="width:20%;">Author(s)</th>-->
                                        <th style="width:15%;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($elements as $value) {

                                        ?>
                                        <tr>
                                            <!--<td><a href="<?php echo base_url('annual_reports/view/' . $value->id); ?>"
                                                   target="_blank"><?= $value->title_en; ?></a></td>-->
                                            <td><a href="<?php echo $value->link ?>"
                                                   target="_blank" rel="noopener noreferrer"><?= $value->title_en; ?></a></td>
                                            <td><?= $value->publication_date; ?></td>
                                            <!--<td><?= $value->author; ?></td>-->
                                            <td style="text-align:center;">
                                                <div class="btn-group" role="group" aria-label="group-453">
                                                    <a title="View" href="<?php echo $value->link ?>" target="_blank" rel="noopener noreferrer" class="btn btn-view"
                                                       id='<?php echo $value->id; ?>'><i class="fa fa-eye"></i></a>

                                                    <a title="Edit" class="btn btn-edit btn_edit_item" data-id='<?php echo $value->id; ?>' data-next-page='<?php echo site_url('annual_reports/edit/')?>' >
                                                        <i data-id='<?php echo $value->id; ?>' data-next-page='<?php echo site_url('annual_reports/edit/')?>' class="fa fa-pencil"></i>
                                                    </a>
                                                    <a title="Delete" class="btn btn-delete btn_delete_item" data-url ='<?php echo site_url('annual_reports/delete/') ?>' data-id='<?php echo $value->id; ?>' data-image_banner="<?php echo $value->image_banner; ?>">
                                                        <i class="fa fa-trash-o" data-url='<?php echo site_url('annual_reports/delete/') ?>' data-id='<?php echo $value->id; ?>' data-image_banner="<?php echo $value->image_banner; ?>"></i>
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


    </div>
</div>
