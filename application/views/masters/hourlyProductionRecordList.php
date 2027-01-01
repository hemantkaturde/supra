
<div class="content-wrapper">

    <section class="content-header">
        <h1>Hourly Production Record</h1>
    </section>

    <section class="content">

        <!-- CNC JOB DETAILS -->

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
                        <?= !empty($cncData['job_date'])
                            ? date('d-m-Y', strtotime($cncData['job_date']))
                            : '' ?>
                    </div>

                </div>

            </div>

        </div>


        <!-- REPORT LIST -->

        <div class="box box-info">

            <div class="box-header with-border">

                <h3 class="box-title">Report List</h3>

                <div class="box-tools pull-right">

                    <a href="<?= ADMIN_PATH ?>addHourlyProductionRecord/<?= (int)$cncData['cnc_id'] ?>"
                       class="btn btn-primary btn-sm">

                        <i class="fa fa-plus"></i>
                        Add New Report

                    </a>

                </div>

            </div>


            <div class="box-body">

                <div class="row" style="margin-bottom:15px;">

                    <div class="col-md-4">

                        <input type="text"
                               id="searchHourlyReport"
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
                                <th>Vendor PO No.</th>
                                <th>Order Qty.</th>
                                <th>Shift</th>
                                <th>Action</th>

                            </tr>

                        </thead>


                        <tbody id="hourlyReportList">

                            <tr>
                                <td colspan="9" class="text-center">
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


    // =====================================
    // ESCAPE HTML
    // =====================================

    function escapeHtml(value) {

        return $('<div>')
            .text(value == null ? '' : value)
            .html();

    }


    // =====================================
    // LOAD REPORT LIST
    // =====================================

    function loadHourlyReportList(search) {

        search = search || '';

        $.ajax({

            url: "<?= ADMIN_PATH ?>fetchHourlyProductionRecord",

            type: "POST",

            dataType: "json",

            data: {
                cnc_id: cnc_id,
                search: search
            },

            beforeSend: function () {

                $('#hourlyReportList').html(
                    '<tr><td colspan="9" class="text-center">Loading...</td></tr>'
                );

            },

            success: function (response) {

                var html = '';

                if (
                    response.status &&
                    response.data &&
                    response.data.length > 0
                ) {

                    $.each(response.data, function (index, row) {

                        html += '<tr id="hourlyRow' + row.id + '">';

                        html += '<td>' + (index + 1) + '</td>';

                        html += '<td>' +
                            escapeHtml(row.report_date) +
                            '</td>';

                        html += '<td>' +
                            escapeHtml(row.job_no) +
                            '</td>';

                        html += '<td>' +
                            escapeHtml(row.part_no) +
                            '</td>';

                        html += '<td>' +
                            escapeHtml(row.operator_name) +
                            '</td>';

                        html += '<td>' +
                            escapeHtml(row.po_no) +
                            '</td>';

                        html += '<td>' +
                            escapeHtml(row.order_qty) +
                            '</td>';

                        html += '<td>' +
                            escapeHtml(row.shift) +
                            '</td>';

                        html += '<td>';

                        html += '<a href="<?= ADMIN_PATH ?>editHourlyProductionRecord/' +
                            row.id + '/' + cnc_id +
                            '" class="btn btn-info btn-xs" title="Edit">';

                        html += '<i class="fa fa-pencil"></i>';

                        html += '</a> ';


                        html += '<button type="button" ';

                        html += 'class="btn btn-danger btn-xs deleteHourlyReport" ';

                        html += 'data-id="' + row.id + '" ';

                        html += 'data-cnc="' + cnc_id + '" ';

                        html += 'title="Delete">';

                        html += '<i class="fa fa-trash"></i>';

                        html += '</button>';

                        html += '</td>';

                        html += '</tr>';

                    });

                } else {

                    html = '<tr>' +
                        '<td colspan="9" class="text-center">' +
                        'No Reports Found' +
                        '</td></tr>';

                }

                $('#hourlyReportList').html(html);

            },

            error: function (xhr) {

                console.log(xhr.responseText);

                $('#hourlyReportList').html(
                    '<tr><td colspan="9" class="text-center text-danger">' +
                    'Unable to load reports.' +
                    '</td></tr>'
                );

            }

        });

    }


    // Initial Listing

    loadHourlyReportList();


    // =====================================
    // AJAX SEARCH
    // =====================================

    $('#searchHourlyReport').on('keyup', function () {

        clearTimeout(searchTimer);

        var search = $(this).val();

        searchTimer = setTimeout(function () {

            loadHourlyReportList(search);

        }, 300);

    });


    // =====================================
    // PERMANENT DELETE
    // OLD SWEETALERT VERSION
    // =====================================

    $(document).on('click', '.deleteHourlyReport', function (e) {

        e.preventDefault();

        var elemF = $(this);

        swal({

            title: "Are you sure?",

            text: "This report and all hourly production details will be permanently deleted!",

            type: "warning",

            showCancelButton: true,

            closeOnClickOutside: false,

            confirmButtonClass: "btn-sm btn-danger",

            confirmButtonText: "Yes, delete it!",

            cancelButtonText: "No, cancel plz!",

            closeOnConfirm: false,

            closeOnCancel: false

        }, function (isConfirm) {

            if (isConfirm) {

                $.ajax({

                    url: "<?= ADMIN_PATH ?>deleteHourlyProductionRecord",

                    type: "POST",

                    data: {
                        id: elemF.attr('data-id'),
                        cnc_id: elemF.attr('data-cnc')
                    },

                    dataType: "json",

                    success: function (response) {

                        if (response.status == 'success') {

                            swal({

                                title: "Deleted!",

                                text: response.message,

                                type: "success",

                                confirmButtonText: "Ok",

                                closeOnConfirm: true

                            }, function () {

                                loadHourlyReportList(
                                    $('#searchHourlyReport').val()
                                );

                            });

                        } else {

                            swal(
                                "Error",
                                response.message || "Report could not be deleted!",
                                "error"
                            );

                        }

                    },

                    error: function (xhr) {

                        console.log(xhr.responseText);

                        swal(
                            "Error",
                            "Something went wrong!",
                            "error"
                        );

                    }

                });

            } else {

                swal.close();

            }

        });

    });

});

</script>
