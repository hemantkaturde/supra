
<?php
$cncId = (int)($cncData['cnc_id'] ?? 0);
$reportId = (int)($report['id'] ?? 0);
$isEdit = $reportId > 0;

$timeColumns = array(
    'time_7_8'     => '7:00 - 8:00',
    'time_8_9'     => '8:00 - 9:00',
    'time_9_10'    => '9:00 - 10:00',
    'time_10_11'   => '10:00 - 11:00',
    'time_11_12'   => '11:00 - 12:00',
    'time_12_1'    => '12:00 - 1:00',
    'time_1_130'   => '1:00 - 1:30',
    'time_130_230' => '1:30 - 2:30',
    'time_230_330' => '2:30 - 3:30'
);

$details = !empty($details) ? $details : array();

for ($i = count($details); $i < 12; $i++) {
    $details[] = array();
}
?>

<div class="content-wrapper">

    <section class="content-header">
        <h1><?= $isEdit ? 'Edit' : 'Add' ?> Inprocess Dimensional Report</h1>
    </section>

    <section class="content">

        <form id="dimensionalReportForm">

            <input type="hidden" name="cnc_id" value="<?= $cncId ?>">
            <input type="hidden" name="report_id" value="<?= $reportId ?>">

            <div class="box box-primary">

                <div class="box-header with-border">
                    <h3 class="box-title">Job Information</h3>
                </div>

                <div class="box-body">

                    <div class="row">

                        <div class="col-md-3">
                            <label>Job No.</label>
                            <input type="text" class="form-control"
                                   name="job_no"
                                   value="<?= html_escape($report['job_no'] ?? $cncData['job_no'] ?? '') ?>">
                        </div>

                        <div class="col-md-3">
                            <label>Operation</label>
                            <input type="text" class="form-control"
                                   name="operation"
                                   value="<?= html_escape($report['operation'] ?? '') ?>">
                        </div>

                        <div class="col-md-3">
                            <label>Des. / SS</label>
                            <input type="text" class="form-control"
                                   name="des_ss"
                                   value="<?= html_escape($report['des_ss'] ?? '') ?>">
                        </div>

                        <div class="col-md-3">
                            <label>Part No.</label>
                            <input type="text" class="form-control"
                                   name="part_no"
                                   value="<?= html_escape($report['part_no'] ?? $cncData['part_number'] ?? '') ?>">
                        </div>

                    </div>

                    <br>

                    <div class="row">

                        <div class="col-md-3">
                            <label>Operator <span class="text-danger">*</span></label>
                            <select name="operator_id" class="form-control" required>
                                <option value="">Select Operator</option>
                                <?php foreach ($operatorList as $operator) { ?>
                                    <option value="<?= $operator['operator_id'] ?>"
                                        <?= (isset($report['operator_id']) &&
                                             $report['operator_id'] == $operator['operator_id'])
                                             ? 'selected' : '' ?>>
                                        <?= html_escape($operator['operator_name']) ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Shift</label>
                            <input type="text" name="shift" class="form-control"
                                   value="<?= html_escape($report['shift'] ?? '') ?>">
                        </div>

                        <div class="col-md-3">
                            <label>Document No.</label>
                            <input type="text" name="document_no" class="form-control"
                                   value="<?= html_escape($report['document_no'] ?? '') ?>">
                        </div>

                        <div class="col-md-3">
                            <label>Material Grade</label>
                            <input type="text" name="material_grade" class="form-control"
                                   value="<?= html_escape($report['material_grade'] ?? $cncData['material_grade'] ?? '') ?>">
                        </div>

                    </div>

                    <br>

                    <div class="row">

                        <div class="col-md-3">
                            <label>Lot Qty</label>
                            <input type="number" step="0.01" name="lot_qty"
                                   class="form-control"
                                   value="<?= html_escape($report['lot_qty'] ?? $cncData['vendor_po_qty'] ?? '') ?>">
                        </div>

                        <div class="col-md-3">
                            <label>Report Date</label>
                            <input type="date" name="report_date" class="form-control"
                                   value="<?= html_escape($report['report_date'] ?? date('Y-m-d')) ?>">
                        </div>

                        <div class="col-md-3">
                            <label>Inspected By</label>
                            <input type="text" name="inspected_by" class="form-control"
                                   value="<?= html_escape($report['inspected_by'] ?? '') ?>">
                        </div>

                        <div class="col-md-3">
                            <label>Operator Sign</label>
                            <input type="text" name="operator_sign" class="form-control"
                                   value="<?= html_escape($report['operator_sign'] ?? '') ?>">
                        </div>

                    </div>

                </div>
            </div>

            <!-- DIMENSIONAL DETAILS -->

            <div class="box box-info">

                <div class="box-header with-border">
                    <h3 class="box-title">Inprocess Dimensional Measurements</h3>
                </div>

                <div class="box-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">

                            <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Parameter</th>
                                    <?php foreach ($timeColumns as $label) { ?>
                                        <th><?= $label ?></th>
                                    <?php } ?>
                                </tr>
                            </thead>

                            <tbody>

                            <?php for ($i = 0; $i < 12; $i++) {
                                $detail = $details[$i] ?? array();
                            ?>
                                <tr>
                                    <td>
                                        <?= $i + 1 ?>
                                        <input type="hidden"
                                               name="details[<?= $i ?>][sr_no]"
                                               value="<?= $i + 1 ?>">
                                    </td>

                                    <td>
                                        <input type="text"
                                               name="details[<?= $i ?>][parameter]"
                                               class="form-control"
                                               value="<?= html_escape($detail['parameter'] ?? '') ?>">
                                    </td>

                                    <?php foreach ($timeColumns as $column => $label) { ?>
                                        <td>
                                            <input type="text"
                                                   name="details[<?= $i ?>][<?= $column ?>]"
                                                   class="form-control"
                                                   value="<?= html_escape($detail[$column] ?? '') ?>">
                                        </td>
                                    <?php } ?>

                                </tr>
                            <?php } ?>

                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

            <div class="box-footer">
                <button type="submit" id="saveReportBtn" class="btn btn-success">
                    <i class="fa fa-save"></i>
                    <?= $isEdit ? 'Update Report' : 'Save Report' ?>
                </button>

                <a href="<?= ADMIN_PATH ?>inprocessdaimensionalreport/<?= $cncId ?>"
                   class="btn btn-default">
                    Back
                </a>
            </div>

        </form>

    </section>
</div>
