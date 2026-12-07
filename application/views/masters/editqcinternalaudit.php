                            
                            <?php //print_r($qcinternalauditdata[0]);exit;  ?>
                            
                            <style>
                              .qc-table {
                                /* width: 100%; */
                                border-collapse: collapse;
                                table-layout: fixed;
                                font-size: 14px;
                                color: #000;
                              }

                              .qc-table th,
                              .qc-table td {
                                border: 1px solid #000 !important;
                                padding: 3px 5px;
                                vertical-align: middle;
                                overflow: hidden;
                              }

                              .qc-table input,
                              .qc-table select,
                              .qc-table textarea {
                                width: 100% !important;
                                max-width: 100% !important;
                                min-width: 0 !important;
                                box-sizing: border-box !important;
                                /* border: 0; */
                                /* outline: none; */
                                /* background: transparent; */
                                /* color: #000; */
                                font-size: 14px;
                                padding: 2px 3px;
                                box-shadow: none;
                              }

                              .qc-table input,
                              .qc-table select {
                                height: 25px;
                              }

                              .qc-table textarea {
                                min-height: 30px;
                                resize: vertical;
                              }

                              .qc-label {
                                width: 125px;
                              }

                              .qc-title {
                                text-align: center;
                                font-weight: bold;
                                font-size: 14px;
                                padding: 7px !important;
                              }

                              .qc-center {
                                text-align: center;
                              }

                              .qc-tall td {
                                height: 42px;
                              }

                              .qc-large td {
                                height: 55px;
                              }

                              .qc-footer td {
                                height: 40px;
                                font-weight: bold;
                              }

                              /* LOT ROW */
                              .lot-col-1 {
                                width: 28%;
                              }

                              .lot-col-2 {
                                width: 25%;
                              }

                              .lot-col-3 {
                                width: 47%;
                              }

                              .lot-field {
                                display: flex;
                                align-items: center;
                                gap: 8px;
                                width: 100%;
                              }

                              .lot-field label {
                                margin: 0;
                                white-space: nowrap;
                                font-weight: normal;
                              }

                              .lot-field input {
                                flex: 1 !important;
                                width: auto !important;
                                max-width: 100% !important;
                                min-width: 0 !important;
                                border: 1px solid #000 !important;
                                height: 27px;
                                box-sizing: border-box !important;
                              }

                              .footer-field {
                                display: flex;
                                align-items: center;
                                gap: 8px;
                                width: 100%;
                              }

                              .footer-field label {
                                margin: 0;
                                white-space: nowrap;
                                font-weight: bold;
                              }

                              .footer-input {
                                flex: 1 !important;
                                width: auto !important;
                                max-width: 100% !important;
                                min-width: 0 !important;
                                height: 27px !important;
                                border: 1px solid #000 !important;
                                background: #fff !important;
                                padding: 2px 5px !important;
                                box-sizing: border-box !important;
                              }

                              .qc-actions {
                                margin-bottom: 10px;
                              }

                              @media print {

                                .qc-actions,
                                .qc-save-area,
                                .content-header,
                                .breadcrumb {
                                  display: none !important;
                                }

                                .content-wrapper {
                                  margin-left: 0 !important;
                                }

                                .qc-table {
                                  font-size: 14px;
                                }

                                .qc-table input,
                                .qc-table select,
                                .qc-table textarea {
                                  font-size: 10px;
                                }

                                .footer-input {
                                  border: 1px solid #000 !important;
                                }
                              }
                            </style>
                            <div class="content-wrapper">
                              <!-- Content Header -->
                              <section class="content-header">
                                <h1>
                                  <i class="fa fa-check-square-o"></i> Edit QC Internal Audit <small> Add, Edit, Delete </small>
                                </h1>
                              </section>
                              <section class="content">
                                <!-- Breadcrumb -->
                                <div class="row">
                                  <div class="col-xs-6 text-left">
                                    <ul class="breadcrumb" style="background-color:#ecf0f5 !important">
                                      <li class="completed">
                                        <a href="javascript:void(0);"> Masters </a>
                                      </li>
                                      <li class="active">
                                        <a href="javascript:void(0);"> QC Internal Audit </a>
                                      </li>
                                    </ul>
                                  </div>
                                </div>
                             <button type="button" onclick="printQCAudit()" class="btn btn-success qc-actions">
                                  <i class="fa fa-print"></i> Print PDF
                              </button>
                                <!-- Main Box -->
                                <div class="row">
                                  <div class="col-xs-12">
                                    <div class="box">
                                      <div class="box-body">
                                        <div class="qc-print-heading" style="display:none;">
    QC INTERNAL AUDIT
</div>
                                        <div class="panel-body">
                                         <form role="form" id="qcinternalauditaddform" action="<?php echo base_url() ?>qcinternalauditaddform" method="post" role="form">
                                            <div class="row">
                                              <div class="col-md-6" style="margin-bottom: -26px">
                                                <table class="qc-table">
                                                  <tr>
                                                    <td class="qc-label"> ID No.<span class="required">*</span></td>
                                                    <td style="width:180px;">
                                                      <input type="text" name="qc_internal_audit_no" id="qc_internal_audit_no" value="<?=$qcinternalauditdata[0]['qc_internal_audit_no'];?>">
                                                      <input type="hidden" name="qc_internal_audit_edit_id" id="qc_internal_audit_edit_id" value="<?=$qcinternalauditdata[0]['qc_internal_audit_id'];?>">
                                                    </td>
                                                  </tr>
                                                  <tr> <?php $current_date = date('Y-m-d');?> <td class="qc-label"> Date </td>
                                                    <td>
                                                      <input type="date" name="qc_internal_audit_date" id="qc_internal_audit_date" value="<?=$qcinternalauditdata[0]['qc_internal_audit_date'];?>">
                                                    </td>
                                                  </tr>
                                                  <tr>
                                                    <td class="qc-label">Buyer Name <span class="required">*</span></td>
                                                    <td>
                                                      <select name="buyer_name_qc_audit" id="buyer_name_qc_audit" class="form-control input-sm">
                                                        <option st-id="" value="">Select Buyer Name</option> <?php foreach ($buyerList as $key => $value) {?> 
                                                        <option value="<?php echo $value['buyer_id']; ?>" <?php if($value['buyer_id']==$qcinternalauditdata[0]['buyer_name_qc_audit']){ echo 'selected';} ?>> <?php echo $value['buyer_name']; ?> </option> <?php } ?>
                                                      </select>
                                                    </td>
                                                  </tr>
                                                  <tr>
                                                    <td class="qc-label">Buyer P.O. No.<span class="required">*</span></td>
                                                    <td>
                                                      <input type="hidden" name="original_buyer_po_number_qc_audit" id="original_buyer_po_number_qc_audit" value="<?=$qcinternalauditdata[0]['buyer_po_number_qc_audit'];?>">
                                                      <select name="buyer_po_number_qc_audit" id="buyer_po_number_qc_audit" class="form-control input-sm">
                                                        <option value="">Select Buyer PO Number</option>
                                                      </select>
                                                    </td>
                                                  </tr>
                                                  <tr>
                                                    <td class="qc-label">FG Part No.<span class="required">*</span></td>
                                                    <td>
                                                      <input type="hidden" name="og_fg_part_no_qc_audit" id="og_fg_part_no_qc_audit" value="<?=$qcinternalauditdata[0]['fg_part_no_qc_audit'];?>">
                                                      <select class="fg_part_no_qc_audit_getincoming" name="fg_part_no_qc_audit" id="fg_part_no_qc_audit" class="form-control input-sm">
                                                        <option value="">Select FG Part No </option>
                                                      </select>
                                                    </td>
                                                  </tr>
                                                  <tr>
                                                    <td class="qc-label"> FG Part Description </td>
                                                    <td>
                                                      <input type="hidden" name="og_part_id" id="og_part_id">
                                                      <input type="text" name="fg_part_description_qc_audit" id="fg_part_description_qc_audit" value="<?=$qcinternalauditdata[0]['fg_part_description_qc_audit'];?>">
                                                    </td>
                                                  </tr>
                                                  <tr>
                                                    <td class="qc-label"> Buyer P.O. Qty </td>
                                                    <td>
                                                      <input type="number" name="buyer_po_qty_qc_audit" id="buyer_po_qty_qc_audit" value="<?=$qcinternalauditdata[0]['buyer_po_qty_qc_audit'];?>">
                                                    </td>
                                                  </tr>
                                                  <tr>
                                                    <td class="qc-label"> Vendor Name </td>
                                                    <td>
                                                      <input type="text" name="vendor_name_qc_audit" id="vendor_name_qc_audit" value="<?=$qcinternalauditdata[0]['vendor_name'];?>">
                                                      <input type="hidden" name="vendor_id_qc_audit" id="vendor_id_qc_audit" value="<?=$qcinternalauditdata[0]['vendor_id_qc_audit'];?>">
                                                    </td>
                                                  </tr>
                                                  <tr>
                                                    <td class="qc-label"> Vendor P.O. No.</td>
                                                    <td>
                                                      <input type="text" name="vendor_po_no_qc_audit" id="vendor_po_no_qc_audit"  value="<?=$qcinternalauditdata[0]['vendor_po'];?>">
                                                      <input type="hidden" name="vendor_po_id_qc_audit" id="vendor_po_id_qc_audit" value="<?=$qcinternalauditdata[0]['vendor_po_id_qc_audit'];?>">
                                                    </td>
                                                  </tr>
                                                  <tr>
                                                    <td class="qc-label">Vendor P.O. Qty</td>
                                                    <td>
                                                      <input type="number" id="vendor_po_qty_qc_audit" name="vendor_po_qty_qc_audit" value="<?=$qcinternalauditdata[0]['vendor_po_qty_qc_audit'];?>">
                                                    </td>
                                                  </tr>
                                                </table>
                                                <br>
                                                <!-- =========================================
                                                    DISPATCH
                                                ========================================== -->
                                                <table class="qc-table">
                                                  <tr>
                                                    <td style="width:125px;">
                                                      <b> Dispatch Qty (in Pcs) </b>
                                                    </td>
                                                    <td style="width:292px;">
                                                      <input type="text" id="dispatch_qty_qc_adit" name="dispatch_qty_qc_adit"  value="<?=$qcinternalauditdata[0]['dispatch_qty_qc_adit'];?>">
                                                    </td>
                                                  </tr>
                                                </table>
                                                <br>
                                                <br>
                                              </div>
                                              <div class="col-md-6">
                                                <div id="incoming_data_qc_audit"></div>
                                              </div>
                                            </div>
                                            <!-- =========================================
                                                    CHECK POINTS
                                                ========================================== -->
                                            <table class="qc-table" style="width: 100%">
                                              <tr>
                                                <th> Check points </th>
                                                <th> Responsible person </th>
                                                <th> Observation </th>
                                              </tr>
                                              <!-- 1 -->
                                              <tr>
                                                <td> Verify the received material </td>
                                                <td>
                                                  <input type="text" name="input_1" value="<?=$qcinternalauditdata[0]['input_1'];?>">
                                                </td>
                                                <td>
                                                  <input type="text" name="input_2" value="<?=$qcinternalauditdata[0]['input_2'];?>">
                                                </td>
                                              </tr>
                                              <!-- 2 -->
                                              <tr class="qc-tall">
                                                <td> Enter the incoming details from the invoice details </td>
                                                <td>
                                                  <input type="text" name="input_3" value="<?=$qcinternalauditdata[0]['input_3'];?>">
                                                </td>
                                                <td>
                                                  <input type="text" name="input_4" value="<?=$qcinternalauditdata[0]['input_4'];?>">
                                                </td>
                                              </tr>
                                              <!-- 3 -->
                                              <tr class="qc-tall">
                                                <td> Visual checking of material as per the invoice declaration &amp; check if it is matching </td>
                                                <td>
                                                  <input type="text" name="input_5" value="<?=$qcinternalauditdata[0]['input_5'];?>">
                                                </td>
                                                <td>
                                                  <input type="text" name="input_6" value="<?=$qcinternalauditdata[0]['input_6'];?>">
                                                </td>
                                              </tr>
                                              <!-- 4 -->
                                              <tr>
                                                <td> Additional Process </td>
                                                <td class="qc-center">
                                                  <input type="text" name="input_7" value="<?=$qcinternalauditdata[0]['input_7'];?>">
                                                </td>
                                                <td>
                                                  <input type="text" name="input_8" value="<?=$qcinternalauditdata[0]['input_8'];?>">
                                                </td>
                                              </tr>
                                              <!-- 5 -->
                                              <tr class="qc-tall">
                                                <td> Dimensions report Doc. No.SID/RI34 Rev. 13 </td>
                                                <td>
                                                  <input type="text" name="input_9" value="<?=$qcinternalauditdata[0]['input_9'];?>">
                                                </td>
                                                <td>
                                                  <input type="text" name="input_10" value="<?=$qcinternalauditdata[0]['input_10'];?>">
                                                </td>
                                              </tr>
                                              <!-- 6 -->
                                              <tr class="qc-tall">
                                                <td> Visual 100% checking </td>
                                                <td class="qc-center">
                                                 <input type="text" name="input_11" value="<?=$qcinternalauditdata[0]['input_11'];?>">
                                                </td>
                                                <td>
                                                  <input type="text" name="input_12" value="<?=$qcinternalauditdata[0]['input_12'];?>">
                                                </td>
                                              </tr>
                                              <!-- 7 -->
                                              <tr class="qc-large">
                                                <td> Sampling as per the sampling plan Doc. No. SIS/R Rev.02 </td>
                                                <td class="qc-center">
                                                 <input type="text" name="input_13" value="<?=$qcinternalauditdata[0]['input_13'];?>">
                                                </td>
                                                <td>
                                                  <input type="text" name="input_14" value="<?=$qcinternalauditdata[0]['input_14'];?>">
                                                </td>
                                              </tr>
                                              <!-- 8 -->
                                              <tr>
                                                <td> Rework material - (Yes or No) &amp; if Yes Rework Challan No.</td>
                                                <td class="qc-center">
                                                  <select name="input_15" class="form-control input-sm">
                                                    <option value=""> Select Yes / No </option>
                                                    <option value="Yes" <?php if($qcinternalauditdata[0]['input_15']=='Yes'){ echo 'Selected';} ?>> Yes </option>
                                                    <option value="No" <?php if($qcinternalauditdata[0]['input_15']=='No'){ echo 'Selected';} ?>> No </option>
                                                  </select>
                                                </td>
                                                <td>
                                                  <input type="text" name="input_16" value="<?=$qcinternalauditdata[0]['input_16'];?>">
                                                </td>
                                              </tr>
                                              <!-- REWORK CHALLAN -->
                                              <tr>
                                                <td>Dispatch Invoice Generated By</td>
                                                <td class="qc-center">
                                                  <input type="text" name="input_17" value="<?=$qcinternalauditdata[0]['input_17'];?>">
                                                </td>
                                                <td>
                                                  <input type="text" name="input_18" value="<?=$qcinternalauditdata[0]['input_18'];?>">
                                                </td>
                                              </tr>
                                              <!-- REJECTION -->
                                              <tr>
                                                <td> Rejection Material </td>
                                                <td class="qc-center">
                                                  <textarea name="input_19"><?=$qcinternalauditdata[0]['input_19'];?></textarea>
                                                </td>
                                                <td>
                                                  <textarea name="input_20"><?=$qcinternalauditdata[0]['input_20'];?></textarea>
                                                </td>
                                              </tr>
                                              <!-- PACKING -->
                                              <tr>
                                                <td> Packing </td>
                                                <td class="qc-center">
                                                 <input type="text" name="input_21" value="<?=$qcinternalauditdata[0]['input_21'];?>">
                                                </td>
                                                <td>
                                                  <input type="text" name="input_22" value="<?=$qcinternalauditdata[0]['input_22'];?>">
                                                </td>
                                              </tr>
                                              <!-- REVIEW -->
                                              <tr>
                                                <td> Review &amp; verify check list </td>
                                                <td class="qc-center">
                                                  <input type="text" name="input_23" value="<?=$qcinternalauditdata[0]['input_23'];?>">
                                                </td>
                                                <td>
                                                  <input type="text" name="input_24" value="<?=$qcinternalauditdata[0]['input_24'];?>">
                                                </td>
                                              </tr>
                                              <!-- PRE EXPORT -->
                                              <tr>
                                                <td> Pre Exports details </td>
                                                <td>
                                                  <textarea name="input_25"><?=$qcinternalauditdata[0]['input_25'];?></textarea>
                                                </td>
                                                <td>
                                                  <textarea name="input_26"><?=$qcinternalauditdata[0]['input_26'];?></textarea>
                                                </td>
                                              </tr>
                                              <!-- SEA / AIR -->
                                              <tr>
                                                <td> By Sea/By Air </td>
                                                <td>
                                                  <input type="text" name="input_27" value="<?=$qcinternalauditdata[0]['input_27'];?>">
                                                </td>
                                                <td>
                                                  <select name="input_28" class="form-control input-sm">
                                                    <option value=""> </option>
                                                    <option value="Sea" <?php if($qcinternalauditdata[0]['input_28']=='Sea'){ echo 'Selected';} ?>> By Sea </option>
                                                    <option value="Air" <?php if($qcinternalauditdata[0]['input_28']=='Air'){ echo 'Selected';} ?>> By Air </option>
                                                  </select>
                                                </td>
                                              </tr>
                                              <!-- FOOTER -->
                                              <tr class="qc-footer">
                                                <td>
                                                  <div class="footer-field">
                                                    <label> Verified by :- </label>
                                                    
                                                  </div>
                                                </td>
                                                <td>
                                                  <div class="footer-field">
                                                   <input type="text" name="input_29" class="footer-input" value="<?=$qcinternalauditdata[0]['input_29'];?>">
                                                  </div>
                                                </td>
                                                <td>
                                                  <div class="footer-field">
                                                    <label> Doc. No. </label>
                                                    <input type="text" name="input_30" class="footer-input" value="<?=$qcinternalauditdata[0]['input_30'];?>">
                                                  </div>
                                                </td>
                                              </tr>
                                            </table>
                                            <br>
                                            <!-- BUTTONS -->
                                            <div class="text-right qc-save-area">
                                              <button type="submit" id="saveqcinternalaudit" class="btn btn-primary"><i class="fa fa-save"></i> Save </button>
                                              <input type="button" onclick="location.href = '<?php echo base_url() ?>qcinternalaudit'" class="btn btn-default" value="Back" />
                                            </div>
                                          </form>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </section>
                            </div>
                            <script type="text/javascript" src="assets/js/common.js" charset="utf-8">
                            </script>

                            <style>

                              @media print {

    @page {
        size: A4 portrait;
        margin: 8mm;
    }

    body {
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
    }

    .content-wrapper {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }

    .content {
        padding: 0 !important;
        margin: 0 !important;
    }

    .box,
    .box-body,
    .panel-body {
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .qc-actions,
    .qc-save-area,
    .content-header,
    .breadcrumb,
    .text-right {
        display: none !important;
    }

    .qc-table {
        width: 100% !important;
        border-collapse: collapse !important;
        table-layout: fixed !important;
        font-size: 12px !important;
        page-break-inside: auto;
    }

    .qc-table tr {
        page-break-inside: avoid;
    }

    .qc-table th,
    .qc-table td {
        border: 1px solid #000 !important;
        color: #000 !important;
        padding: 3px 4px !important;
        overflow: visible !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .qc-table input,
    .qc-table select,
    .qc-table textarea {
        width: 100% !important;
        max-width: 100% !important;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        background: transparent !important;
        color: #000 !important;
        font-size: 14px !important;
        padding: 1px !important;
        appearance: none !important;
        -webkit-appearance: none !important;
    }

    .qc-table input,
    .qc-table select {
        height: auto !important;
    }

    .qc-table textarea {
        resize: none !important;
        overflow: visible !important;
    }

    .footer-input {
        border: none !important;
    }

    input[type="date"]::-webkit-calendar-picker-indicator {
        display: none !important;
    }

     .main-footer,
    footer,
    .content-wrapper .main-footer,
    body > .main-footer {
        display: none !important;
        visibility: hidden !important;
        height: 0 !important;
    }
}


@media print {

    /* Dropdown arrow and border remove */
    .qc-table select {
        appearance: none !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        background: transparent !important;
        background-image: none !important;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        padding: 0 2px !important;
    }

    .qc-table select::-ms-expand {
        display: none !important;
    }

    /* Calendar icon hide */
    .qc-table input[type="date"]::-webkit-calendar-picker-indicator {
        display: none !important;
    }

    /* Table borders maintain */
    .qc-table {
        border-collapse: collapse !important;
        border: 1px solid #000 !important;
    }

    .qc-table th,
    .qc-table td {
        border: 1px solid #000 !important;
    }

    /* Input borders remove */
    .qc-table input,
    .qc-table textarea {
        border: none !important;
        box-shadow: none !important;
        background: transparent !important;
    }

    /* Print heading */
    .qc-print-heading {
        display: block !important;
        text-align: center !important;
        font-size: 14px !important;
        font-weight: bold !important;
        padding: 5px !important;
        margin-bottom: 5px !important;
        border: 1px solid #000 !important;
    }

    
}


@media print {

    .qc-print-select {
        display: none !important;
    }

    .qc-print-select-text {
        display: inline-block !important;
        width: 100% !important;
        border: none !important;
        background: transparent !important;
        color: #000 !important;
        font-size: 12px !important;
        padding: 0 !important;
    }

    .qc-table input[type="date"]::-webkit-calendar-picker-indicator {
        display: none !important;
        opacity: 0 !important;
        width: 0 !important;
    }
}

.qc-print-select-text {
    display: none;
}

/* Print-only selected dropdown text, including Select2 */
@media print {
    body.qc-printing .qc-table select.qc-print-select,
    body.qc-printing .qc-table .select2-container.qc-print-select2-container {
        display: none !important;
        visibility: hidden !important;
    }

    body.qc-printing .qc-table .qc-print-select-text {
        display: inline-block !important;
        visibility: visible !important;
        width: 100% !important;
        color: #000 !important;
        background: transparent !important;
        border: 0 !important;
        box-shadow: none !important;
        font-size: 14px !important;
        line-height: 1.3 !important;
        padding: 0 !important;
        margin: 0 !important;
    }
}

                            </style>

                            <!-- <script>
function printQCAudit() {

    // Select and textarea values ko print ke liye preserve karein
    document.querySelectorAll('.qc-table select').forEach(function(el) {
        el.setAttribute('data-print-value', el.options[el.selectedIndex]?.text || '');
    });

    window.print();
}
</script> -->


<!-- <script>
function printQCAudit() {

    var auditNo = document.getElementById('qc_internal_audit_no').value;

    var oldTitle = document.title;

    document.title = 'QC Internal Audit - ' + auditNo;

    window.print();

    setTimeout(function() {
        document.title = oldTitle;
    }, 1000);
}
</script> -->


<script>
function printQCAudit() {

    var auditNoElement = document.getElementById('qc_internal_audit_no');
    var auditNo = auditNoElement ? auditNoElement.value : '';
    var oldTitle = document.title;

    document.title = 'QC Internal Audit - ' + auditNo;

    // Remove leftovers from any previous print attempt.
    document.querySelectorAll('.qc-print-select-text').forEach(function(span) {
        span.remove();
    });

    document.querySelectorAll('.qc-print-select2-container').forEach(function(container) {
        container.classList.remove('qc-print-select2-container');
    });

    var selects = document.querySelectorAll('#qcinternalauditaddform .qc-table select');

    selects.forEach(function(select) {

        var selectedOption = select.options[select.selectedIndex];
        var selectedText = selectedOption ? selectedOption.text.trim() : '';

        // Select2 renders a visible .select2-container next to the original select.
        var select2Container = select.nextElementSibling;
        var insertAfter = select;

        if (select2Container && select2Container.classList.contains('select2-container')) {
            select2Container.classList.add('qc-print-select2-container');
            insertAfter = select2Container;
        }

        var span = document.createElement('span');
        span.className = 'qc-print-select-text';
        span.textContent = selectedText;

        select.classList.add('qc-print-select');
        insertAfter.parentNode.insertBefore(span, insertAfter.nextSibling);
    });

    document.body.classList.add('qc-printing');

    function cleanup() {
        document.body.classList.remove('qc-printing');

        document.querySelectorAll('.qc-print-select-text').forEach(function(span) {
            span.remove();
        });

        document.querySelectorAll('.qc-print-select').forEach(function(select) {
            select.classList.remove('qc-print-select');
        });

        document.querySelectorAll('.qc-print-select2-container').forEach(function(container) {
            container.classList.remove('qc-print-select2-container');
        });

        document.title = oldTitle;
        window.removeEventListener('afterprint', cleanup);
    }

    window.addEventListener('afterprint', cleanup);

    window.print();
}
</script>