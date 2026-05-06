<div class="row" style="float: right;margin: 15px 10px 14px 0px;">
    <button type="button" onclick="window.history.back();" data-toggle="modal" data-target="#add_covid_resources"
            class="btn btn-success btn-xs" style="font-size:16px;">
        <span lass="m-l-5"><i class="fa fa-arrow-left"></i></span> Back
    </button>
</div>
<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12 ">


        <?php
        if ($elements) {
        ?>
        <div class="x_panel">
            <div class="x_content">
                <form id="form_edit_event" method="POST" class="form-horizontal"
                      enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="col-md-2">Title (en)<span class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <input type="hidden" name="publication_date"
                                   value="<?= $elements->publication_date ?>"/>
                            <input type="hidden" name="id" value="<?= $elements->id ?>"/>
                            <input id="title_en" name="title_en" value="<?= $elements->title_en ?>"
                                   class="form-control" type="text" required>
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Title (fr)<span class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <input id="title_en" name="title_fr" value="<?= $elements->title_fr ?>"
                                   class="form-control" type="text" required>
                        </div>
                    </div>

                    <input id="link_media_en" name="link_media_en" value="<?= $elements->link_media_en ?>"
                           class="form-control" type="hidden">

                    <input id="link_media_fr" name="link_media_fr" value="<?= $elements->link_media_fr ?>"
                           class="form-control" type="hidden">


                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Image banner (en)<span
                                    class="text-danger">*</span></label>
                        <span class="col-md-10"></span>
                        <div class="col-md-8">
                            <input type="file" id="image-banner_en" name="image_banner_en" size="33"/>
                            <input type="hidden" id="image_banner_en_old" name="image_banner_en_old"
                                   value="<?= $elements->image_banner_en ?>" size="33"/>
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Image banner (fr)<span
                                    class="text-danger">*</span></label>
                        <span class="col-md-10"></span>
                        <div class="col-md-8">
                            <input type="file" id="image-banner_fr" name="image_banner_fr" size="33"/>
                            <input type="hidden" id="image_banner_fr_old" name="image_banner_fr_old"
                                   value="<?= $elements->image_banner_fr ?>" size="33"/>
                        </div>
                    </div>
                    <br/>

                    <div class="form-group">
                        <label class="col-md-2">Description (en)<span class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <textarea name="description_en"
                                      class="form-control tinyeditor"><?= $elements->description_en ?></textarea>

                        </div>
                    </div>
                    <br/>

                    <div class="form-group">
                        <label class="col-md-2">Description (fr)</label>
                        <div class="col-md-10">
                            <textarea name="description_fr"
                                      class="form-control tinyeditor"><?= $elements->description_fr ?></textarea>

                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Event start date<span class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <input id="event_start_date" name="event_start_date"
                                   value="<?= $elements->event_start_date ?>"
                                   class="form-control" type="datetime-local" required>
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Event end date<span class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <input id="event_end_date" name="event_end_date" value="<?= $elements->event_end_date ?>"
                                   class="form-control" type="datetime-local" required>
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Location<span class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <input id="location" name="location" value="<?= $elements->location ?>" class="form-control"
                                   type="text" required>
                        </div>
                    </div>
                    <br/>

                    <div class="form-group" style="text-align:left !important;">
                        <label class="control-label col-md-2" style="text-align:left !important;">Event type <span
                                    class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <select name="category" required>
                                <option value="conference" <?php if ($elements->category == "conference") {
                                    echo "selected";
                                } ?>>Conference
                                </option>

                                <option value="challenge" <?php if ($elements->category == "challenge") {
                                    echo "selected";
                                } ?>>Challenge
                                </option>
                                <option value="forum" <?php if ($elements->category == "forum") {
                                    echo "selected";
                                } ?>>Forum
                                </option>
                                <option value="seminar" <?php if ($elements->category == "seminar") {
                                    echo "selected";
                                } ?>>Seminar
                                </option>
                                <option value="webinar" <?php if ($elements->category == "webinar") {
                                    echo "selected";
                                } ?>>Webinar
                                </option>
                            </select>
                        </div>
                    </div>

                    <br/><br/>

                    <div class="form-group" style="text-align:left !important;">
                        <label class="control-label col-md-2" style="text-align:left !important;">Status <span
                                    class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <select name="status" required>
                                <option value="1" <?php if ($elements->status == "1") {
                                    echo "1";
                                } ?>>Published
                                </option>

                                <option value="0" <?php if ($elements->status == "0") {
                                    echo "selected";
                                } ?>>Unpublished
                                </option>
                            </select>
                        </div>
                    </div>

            </div>





            <br/>

            <div class="form-group" style="text-align:center;">
                <input type="submit" class="btn btn-primary" value="Update"/>
                <a href="<?php echo base_url('events/'); ?>" class="btn btn-default">Close</a>
            </div>

            </form>
        </div>
    </div>
    <?php
    }
    ?>

</div>
</div>
</div>
