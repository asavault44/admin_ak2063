<div class="col-md-9 col-sm-12">
    <h3 class="title_content">Edit Highlight</h3>
</div>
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
                <form id="form_edit_highlight" method="POST" class="form-horizontal"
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
                            <input id="title_fr" name="title_fr" value="<?= $elements->title_fr ?>"
                                   class="form-control" type="text" required>
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Description (en)<span
                                    class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <textarea name="description_en" class="form-control" required
                                      maxlength="700"><?= $elements->description_en ?></textarea>

                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Description (fr)<span
                                    class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <textarea name="description_fr" class="form-control" required
                                      maxlength="700"><?= $elements->description_fr ?></textarea>

                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Learn more link (en)</label>

                        <div class="col-md-10">
                            <input id="learn_more_link" name="learn_more_link" value="<?= $elements->learn_more_link ?>"
                                   class="form-control" type="text">

                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Learn more link (fr)</label>

                        <div class="col-md-10">
                            <input id="learn_more_link_fr" name="learn_more_link_fr"
                                   value="<?= $elements->learn_more_link_fr ?>"
                                   class="form-control" type="text">

                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Registration link (en)</label>

                        <div class="col-md-10">
                            <input id="registration_link" name="registration_link"
                                   value="<?= $elements->registration_link ?>"
                                   class="form-control" type="text">

                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Registration link (fr)</label>

                        <div class="col-md-10">
                            <input id="registration_link_fr" name="registration_link_fr"
                                   value="<?= $elements->registration_link_fr ?>"
                                   class="form-control" type="text">

                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Download link (en)</label>
                        <div class="col-md-10">
                            <input id="download_link" name="download_link" value="<?= $elements->download_link ?>"
                                   class="form-control" type="text">
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Download link (fr)</label>
                        <div class="col-md-10">
                            <input id="download_link_fr" name="download_link_fr"
                                   value="<?= $elements->download_link_fr ?>"
                                   class="form-control" type="text">
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Image banner (en)<span
                                    class="text-danger">*</span></label>
                        <span class="col-md-10"></span>
                        <div class="col-md-8">
                            <img src="../../../assets/images/highlights/<?= $elements->image_banner_en ?>"
                                 alt="current banner">
                            <input type="file" id="image-banner" name="image_banner_en" size="33"
                                   style="margin-top:20px;"/>
                            <input type="hidden" id="image_banner_en_old" name="image_banner_en_old"
                                   value="<?= $elements->image_banner_en ?>" size="33"/>
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Image banner (fr)</label>
                        <span class="col-md-10"></span>
                        <div class="col-md-8">
                            <?php if ($elements->image_banner_fr) { ?>
                                <img src="../../../assets/images/highlights/<?= $elements->image_banner_fr ?>"
                                     alt="current banner">
                            <?php } ?>
                            <input type="file" id="image-banner" name="image_banner_fr" size="33"
                                   style="margin-top:20px;"/>
                            <input type="hidden" id="image_banner_fr_old" name="image_banner_fr_old"
                                   value="<?= $elements->image_banner_fr ?>" size="33"/>
                        </div>
                    </div>
            </div>

            <br/>

            <div class="form-group" style="float:right;padding-right:40px;">
                <input type="submit" class="btn btn-primary" value="Update"/>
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
