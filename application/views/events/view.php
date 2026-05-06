<div class="row" style="float: right;margin: 15px 10px 14px 0px;">
    <button type="button" onclick="window.history.back();" class="btn btn-success btn-xs" style="font-size:16px;">
        <span lass="m-l-5"><i class="fa fa-arrow-left"></i></span> Back
    </button>
</div>

<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12 ">

        <?php
        if (!empty($elements)) {
            switch ($elements->category) {
                case 'seminar';
                    $category = 'Seminar';
                    break;

                case 'webinar';
                    $category = 'Webinar';
                    break;

                case 'forum';
                    $category = 'Forum';
                    break;

                case 'challenge';
                    $category = 'Challenge';
                    break;
                case 'conference';
                    $category = 'Conference';
                    break;

            }
            switch ($elements->status) {
                case '1';
                    $status = 'Published';
                    break;

                case '0';
                    $status = 'Unpublished';
                    break;

            }

            ?>
            <div class="x_panel">
                <div class="x_content">
                    <div class="tab-content">
                        <div id="tab_en" class="tab-pane fade in active" style="padding: 40px 0px 0px 0px;">
                            <div class="form-group">
                                <label class="col-md-2">Title (en) </label>
                                <div class="col-md-10">
                                    <a href=""
                                       ><?= $elements->title_en; ?></a>
                                </div>
                            </div>
                            <br/><br/>
                            <div class="form-group" style="margin-top:15px;">
                                <label class="col-md-2">Event type</label>
                                <div class="col-md-10">
                                    <?= $category ?>
                                </div>
                            </div>
                            <br/><br/>
                            <div class="form-group" style="margin-top:15px;">
                                <label class="col-md-2">Event start date</label>
                                <div class="col-md-10">
                                    <?= $elements->event_start_date ?>
                                </div>
                            </div>
                            <br/><br/>
                            <div class="form-group" style="margin-top:15px;">
                                <label class="col-md-2">Event end date</label>
                                <div class="col-md-10">
                                    <?= $elements->event_end_date ?>
                                </div>
                            </div>
                            <br/><br/>
                            <div class="form-group" style="margin-top:15px;">
                                <label class="col-md-2">Publication date</label>
                                <div class="col-md-10">
                                    <?= $elements->publication_date ?>
                                </div>
                            </div>
                            <br/><br/>
                            <div class="form-group" style="margin-top:15px;">
                                <label class="col-md-2">Last updated on</label>
                                <div class="col-md-10">
                                    <?= $elements->last_update_date ?>
                                </div>
                            </div>
                            <br/><br/>
                            <div class="form-group" style="margin-top:15px;">
                                <label class="col-md-2">Status</label>
                                <div class="col-md-10">
                                    <?= $status ?>
                                </div>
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
</div>
