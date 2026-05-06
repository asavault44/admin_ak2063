<div class="row" style="float: right;margin: 15px 10px 14px 0px;">
    <button type="button" onclick="window.history.back();" data-toggle="modal" data-target="#add_covid_resources"
            class="btn btn-success btn-xs" style="font-size:16px;">
        <span lass="m-l-5"><i class="fa fa-arrow-left"></i></span> Back
    </button>
</div>
<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12 ">


        <div class="x_panel">
            <div class="x_content">

                <?php echo form_open_multipart('events/save', array('class' => 'form-horizontal', 'id' => 'form_save_event')); ?>
                <div class="form-group">
                    <label class="control-label col-md-2">Title (en)<span class="text-danger">*</span></label>
                    <div class="col-md-10">
                        <input name="title_en" id="title_en" class="form-control" type="text" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Title (fr)<span class="text-danger">*</span></label>
                    <div class="col-md-10">
                        <input name="title_fr" class="form-control" type="text" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Image banner (en)<span
                                class="text-danger">*</span></label>
                    <div class="col-md-10">
                        <input name="image_banner_en" class="form-control" type="file" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Image banner (fr)</label>
                    <div class="col-md-10">
                        <input name="image_banner_fr" class="form-control" type="file">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Description (en)<span
                                class="text-danger">*</span></label>
                    <div class="col-md-10">
                        <textarea name="description_en" class="form-control tinyeditor"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Description (fr)</label>
                    <div class="col-md-10">
                        <textarea name="description_fr" class="form-control tinyeditor"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Start date<span
                                class="text-danger">*</span></label>
                    <div class="col-md-10">
                        <input name="event_start_date" class="form-control" type="datetime-local" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">End date<span
                                class="text-danger">*</span></label>
                    <div class="col-md-10">
                        <input name="event_end_date" class="form-control" type="datetime-local" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Location<span
                                class="text-danger">*</span></label>
                    <div class="col-md-10">
                        <input name="location" class="form-control" type="text" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Event Type <span class="text-danger">*</span></label>
                    <div class="col-md-10">
                        <select name="category" required>
                            <option value="conference">Conference</option>
                            <option value="challenge">Challenge</option>
                            <option value="forum">Forum</option>
                            <option value="seminar">Seminar</option>
                            <option value="webinar">Webinar</option>
                        </select>
                    </div>
                </div>
            </div>

            <br/>

            <div class="form-group" style="float:right;padding-right:40px;">
                <input type="submit" class="btn btn-primary" value="Save"/>
                <a href="<?php echo base_url('events/'); ?>" class="btn btn-default">Close</a>
            </div>
            </form>
        </div>
    </div>


</div>

