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

            ?>
            <div class="x_panel">
                <div class="x_content">
                    <div class="tab-content">
                        <div id="tab_en" class="tab-pane fade in active" style="padding: 40px 0px 0px 0px;">
                            <div class="form-group">
                                <label class="col-md-2">Title (en) </label>
                                <div class="col-md-10">
                                    <?= $elements->title_en; ?>
                                </div>
                            </div>
                            <br/><br/>
                            <div class="form-group">
                                <label class="col-md-2">Title (fr) </label>
                                <div class="col-md-10">
                                    <?= $elements->title_fr; ?>
                                </div>
                            </div>
                            <br/><br/>
                            <div class="form-group" style="margin-top:15px;">
                                <label class="col-md-2">Job type</label>
                                <div class="col-md-10">
                                    <?= $elements->type ?>
                                </div>
                            </div>
                            <br/><br/>
                            <div class="form-group" style="margin-top:15px;">
                                <label class="col-md-2">Location</label>
                                <div class="col-md-10">
                                    <?= $elements->location ?>
                                </div>
                            </div>
                            <br/><br/>
                            <div class="form-group" style="margin-top:15px;">
                                <label class="col-md-2">Deadline</label>
                                <div class="col-md-10">
                                    <?= $elements->deadline ?>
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
