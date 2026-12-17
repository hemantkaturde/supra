
<div class="content-wrapper">
    <section class="content-header">
        <h1>Inprocess Dimensional Report</h1>
    </section>

    <section class="content">

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">CNC Job Details</h3>
            </div>

            <div class="box-body">
                <div class="row">
                    <div class="col-md-3">
                        <b>Job No:</b>
                        <?= html_escape($cncData['job_no'] ?? '') ?>
                    </div>
                    <div class="col-md-3">
                        <b>Part No:</b>
                        <?= html_escape($cncData['part_number'] ?? '') ?>
                    </div>
                    <div class="col-md-3">
                        <b>Material Grade:</b>
                        <?= html_escape($cncData['material_grade'] ?? '') ?>
                    </div>
                    <div class="col-md-3">
                        <b>Job Date:</b>
                        <?= !empty($cncData['job_date']) ? date('d-m-Y', strtotime($cncData['job_date'])) : '' ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">Report List</h3>

                <div class="box-tools pull-right">
                    <a href="<?= ADMIN_PATH ?>addnewInprocessDimensionalReport/<?= (int)$cncData['cnc_id'] ?>"
                       class="btn btn-primary btn-sm">
                        <i class="fa fa-plus"></i> Add New Report
                    </a>
                </div>
            </div>

            <div class="box-body">

                <div class="row" style="margin-bottom:15px;">
                    <div class="col-md-4">
                        <input type="text" id="searchReport"
                               class="form-control"
                               placeholder="Search Report...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Sr.No.</th>
                                <th>Report Date</th>
                                <th>Job No.</th>
                                <th>Part No.</th>
                                <th>Operator</th>
                                <th>Document No.</th>
                                <th>Lot Qty</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="reportList">
                            <tr>
                                <td colspan="8" class="text-center">
                                    Loading...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </section>
</div>

<script>
$(document).ready(function () {

    var cnc_id = <?= (int)$cncData['cnc_id'] ?>;
    var searchTimer;

    function loadReportList(search = '') {

        $.ajax({
            url: "<?= ADMIN_PATH ?>fetchInprocessDimensionalReport",
            type: "POST",
            dataType: "json",
            data: {
                cnc_id: cnc_id,
                search: search
            },
            beforeSend: function () {
                $('#reportList').html(
                    '<tr><td colspan="8" class="text-center">Loading...</td></tr>'
                );
            },
            success: function (response) {

                var html = '';

                if (response.status && response.data.length > 0) {

                    $.each(response.data, function (index, row) {

                        html += '<tr id="reportRow' + row.id + '">';
                        html += '<td>' + (index + 1) + '</td>';
                        html += '<td>' + (row.report_date || '') + '</td>';
                        html += '<td>' + escapeHtml(row.job_no) + '</td>';
                        html += '<td>' + escapeHtml(row.part_no) + '</td>';
                        html += '<td>' + escapeHtml(row.operator_name) + '</td>';
                        html += '<td>' + escapeHtml(row.document_no) + '</td>';
                        html += '<td>' + escapeHtml(row.lot_qty) + '</td>';

                        html += '<td>';
                        html += '<a href="<?= ADMIN_PATH ?>editInprocessDimensionalReport/' +
                            row.id + '/' + cnc_id +
                            '" class="btn btn-info btn-xs"><i class="fa fa-pencil"></i></a> ';

                        html += '<button type="button" class="btn btn-danger btn-xs deleteReport" data-id="' +
                            row.id + '" data-cnc="' + cnc_id +
                            '"><i class="fa fa-trash"></i></button>';

                        html += '</td></tr>';
                    });

                } else {
                    html = '<tr><td colspan="8" class="text-center">No Reports Found</td></tr>';
                }

                $('#reportList').html(html);
            },
            error: function () {
                $('#reportList').html(
                    '<tr><td colspan="8" class="text-center text-danger">Unable to load reports.</td></tr>'
                );
            }
        });
    }

    function escapeHtml(value) {
        return $('<div>').text(value == null ? '' : value).html();
    }

    // Initial AJAX listing
    loadReportList();

    // AJAX Search
    $('#searchReport').on('keyup', function () {
        clearTimeout(searchTimer);
        var search = $(this).val();

        searchTimer = setTimeout(function () {
            loadReportList(search);
        }, 300);
    });

    // AJAX Delete
    $(document).on('click', '.deleteReport', function () {

        var id = $(this).data('id');
        var cnc = $(this).data('cnc');

        Swal.fire({
            title: 'Are you sure?',
            text: 'Delete this report?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete'
        }).then(function (result) {

            if (result.isConfirmed) {

                $.ajax({
                    url: "<?= ADMIN_PATH ?>deleteInprocessDimensionalReport",
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: id,
                        cnc_id: cnc
                    },
                    success: function (response) {

                        if (response.status) {
                            Swal.fire('Deleted!', response.message, 'success');
                            loadReportList($('#searchReport').val());
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function () {
                        Swal.fire('Error', 'Unable to delete report.', 'error');
                    }
                });
            }
        });
    });

});
</script>
