<div class="row" style="margin: 75px 0px 25px 0px;">
    <div class="col-md-9 col-sm-12">
        <h3 class="title_content">Events</h3>
    </div>
    <div class="col-md-3 col-sm-12">
        <a href="<?php echo base_url('events/add/'); ?>" class="btn btn-info btn-md">Add an event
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
                                        <th style="width:20%;">Event end date</th>
                                        <th style="width:20%;">Event Type</th>
                                        <th style="width:15%;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($elements as $value) {

                                        switch ($value->category) {
                                            case 'seminar':
                                                $category = 'Seminar';
                                                break;

                                            case 'webinar':
                                                $category = 'Webinar';
                                                break;

                                            case 'forum':
                                                $category = 'Forum';
                                                break;

                                            case 'challenge':
                                                $category = 'Challenge';
                                                break;
                                            case 'conference':
                                                $category = 'Conference';
                                                break;

                                        }
                                        if (empty($value->description)) {
                                            $link_media = $value->link_media_en;;

                                        } else {
                                            $link_media = "../../event.php?id=" . $value->id;
                                        }
                                        ?>
                                        <tr>
                                            <td><a href="<?= $link_media; ?>"
                                                   target="_blank"><?= $value->title_en; ?></a></td>
                                            <td><?= $value->event_end_date; ?></td>
                                            <td><?= $category; ?></td>
                                            <td style="text-align:center;">
                                                <div class="btn-group" role="group" aria-label="group-453">
                                                    <a title="View" class="btn btn-view btn_view_event"
                                                       id='<?php echo $value->id; ?>'><i class="fa fa-eye"></i></a>
                                                    <a title="Edit" class="btn btn-edit btn_edit_event"
                                                       id='<?php echo $value->id; ?>'><i class="fa fa-pencil"></i></a>
                                                    <a title="Delete" class="btn btn-delete btn_delete_event"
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
        }
        ?>


    </div>
</div>
