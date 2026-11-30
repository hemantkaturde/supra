<div class="content-wrapper">

    <section class="content-header">
        <h1>
            <i class="fa fa-paperclip"></i> Sales Tracking Attachments
        </h1>
    </section>

    <section class="content">

        <!-- MAIN SALES TRACKING DETAILS -->

        <div class="box box-info">

            <div class="box-header with-border">
                <h3 class="box-title">
                    <i class="fa fa-info-circle"></i>
                    Sales Tracking Report Details
                </h3>
            </div>

            <div class="box-body">
                 <div class="row">
                    <div class="col-md-4">
                        <label>Invoice Number</label>
                        <p>
                            <?php echo htmlspecialchars(
                                (string)$invoiceNumber['buyer_invoice_number'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>
                        </p>
                    </div>

                    <div class="col-md-4">
                        <label>Buyer Name</label>
                        <p>
                            <?php echo htmlspecialchars(
                                (string)$invoiceNumber['buyer_name'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>
                        </p>
                    </div>
                </div>
            </div>

        </div>


        <!-- UPLOAD FORM -->

        <div class="box box-primary">

            <div class="box-header with-border">
                <h3 class="box-title">Upload Attachment</h3>
            </div>

            <form id="salesTrackingAttachmentForm"
                  enctype="multipart/form-data">

                <div class="box-body">

                    <input type="hidden"
                           name="sales_tracking_report_id"
                           value="<?php echo (int)$report_id; ?>">

                    <div class="row">

                        <div class="col-md-6">

                            <label>Select Attachment</label>

                            <input type="file"
                                   name="attachment"
                                   id="attachment"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx"
                                   required>

                            <small class="text-muted">
                                Allowed: JPG, PNG, PDF, DOC, DOCX, XLS, XLSX. Maximum 10 MB.
                            </small>

                        </div>

                        <div class="col-md-3" style="padding-top:25px;">

                            <button type="button"
                                    id="saveAttachment"
                                    class="btn btn-primary">

                                <i class="fa fa-upload"></i> Upload
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>


        <!-- ATTACHMENT LISTING -->

        <div class="box box-success">

            <div class="box-header with-border">
                <h3 class="box-title">Attachment List</h3>
            </div>

            <div class="box-body table-responsive">

                <table id="attachmentTable"
                       class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th width="60">Sr. No.</th>
                            <th>Attachment Name</th>
                            <th width="180">Created Date</th>
                            <th width="180">Download</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($attachments)) {

                            $i = 1;

                            foreach ($attachments as $row) { ?>

                                <tr id="attachmentRow<?php echo $row['id']; ?>">

                                    <td class="sr-number">
                                        <?php echo $i++; ?>
                                    </td>

                                    <td>
                                        <a href="<?php echo base_url($row['attachment_path']); ?>"
                                           target="_blank">

                                            <i class="fa fa-paperclip"></i>

                                            <?php echo htmlspecialchars(
                                                $row['attachment_name'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>

                                        </a>
                                    </td>

                                    <td>
                                        <?php echo date(
                                            'd-m-Y H:i',
                                            strtotime($row['createdDtm'])
                                        ); ?>
                                    </td>

                                    <td>
                                     <a href="<?php echo base_url($row['attachment_path']); ?>"
                                        download="<?php echo htmlspecialchars($row['attachment_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                        class="btn btn-success btn-xs">

                                            <i class="fa fa-download"></i> Download

                                        </a>
                                    </td>

                                    <td>
                                        <button type="button"
                                                class="btn btn-danger btn-xs deleteAttachment"
                                                data-id="<?php echo $row['id']; ?>">

                                            <i class="fa fa-trash"></i> Delete

                                        </button>
                                    </td>

                                </tr>

                        <?php }

                        } else { ?>

                            <tr class="noAttachment">
                                <td colspan="4" class="text-center">
                                    No attachments found.
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>


        <a href="<?php echo ADMIN_PATH; ?>salestrackingreport"
           class="btn btn-default">

            <i class="fa fa-arrow-left"></i> Back

        </a>

    </section>

</div>