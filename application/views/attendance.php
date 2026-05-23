<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance List - HR CRUD</title>
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/img/logo_warna.png'); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-light">
    <?php $this->load->view('templates/_navbar'); ?>
    <div class="container mb-5">
        <div class="row">
            <div class="col-md-12">

                <!-- Alert Flash Messages -->
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="fas fa-check-circle mr-1"></i>
                        <?php echo $this->session->flashdata('success'); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        <?php echo $this->session->flashdata('error'); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <!-- Card Container Utama -->
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center py-3">
                        <h5 class="card-title mb-0 text-primary font-weight-bold">
                            <i class="fas fa-calendar-check mr-1"></i> Attendance Management
                        </h5>
                        <div class="d-flex align-items-center mt-2 mt-sm-0">
                            <!-- Filter Employee -->
                            <form method="GET" action="<?php echo base_url('attendance'); ?>"
                                class="form-inline mb-0 mr-2">
                                <label for="emp_filter" class="mr-2 text-secondary font-weight-bold d-none d-md-inline"
                                    style="font-size: 0.85rem;">Employee:</label>
                                <select name="employee_id" id="emp_filter" class="form-control form-control-sm"
                                    onchange="this.form.submit()">
                                    <option value="">-- All Employees --</option>
                                    <?php foreach ($employees as $emp): ?>
                                        <option value="<?php echo $emp['id']; ?>" <?php echo ($selected_employee == $emp['id']) ? 'selected' : ''; ?>>
                                            <?php echo $emp['nik'] . ' - ' . $emp['full_name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </form>

                            <button type="button" class="btn btn-success btn-sm" data-toggle="modal"
                                data-target="#importAttendanceModal">
                                <i class="fas fa-file-excel mr-1"></i> Import Excel
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-4">

                        <!-- Live Search Bar -->
                        <div class="row mb-4">
                            <div class="col-md-6 col-lg-4">
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-right-0"><i
                                                class="fas fa-search text-muted"></i></span>
                                    </div>
                                    <input type="text" id="attendanceSearch" class="form-control border-left-0"
                                        placeholder="Search NIK or Name...">
                                </div>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 5%">No</th>
                                        <th style="width: 15%">NIK</th>
                                        <th style="width: 25%">Employee Name</th>
                                        <th style="width: 25%">Time In</th>
                                        <th style="width: 25%">Time Out</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($attendances)): ?>
                                        <?php $no = 1;
                                        foreach ($attendances as $att): ?>
                                            <tr>
                                                <td class="align-middle">
                                                    <?php echo $no++; ?>
                                                </td>
                                                <td class="align-middle font-weight-bold text-secondary">
                                                    <?php echo !empty($att['nik']) ? $att['nik'] : '-'; ?>
                                                </td>
                                                <td class="align-middle font-weight-bold text-dark">
                                                    <?php echo !empty($att['full_name']) ? $att['full_name'] : '-'; ?>
                                                </td>
                                                <td class="align-middle">
                                                    <?php if (!empty($att['time_in'])): ?>
                                                        <span class="badge badge-pill badge-success px-2 py-1">
                                                            <i class="fas fa-sign-in-alt mr-1"></i>
                                                            <?php echo date('d-m-Y H:i', strtotime($att['time_in'])); ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="align-middle">
                                                    <?php if (!empty($att['time_out'])): ?>
                                                        <span class="badge badge-pill badge-warning px-2 py-1 text-dark">
                                                            <i class="fas fa-sign-out-alt mr-1"></i>
                                                            <?php echo date('d-m-Y H:i', strtotime($att['time_out'])); ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                No Data.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Modal Import Excel -->
    <div class="modal fade" id="importAttendanceModal" tabindex="-1" role="dialog"
        aria-labelledby="importAttendanceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="importAttendanceModalLabel">
                        <i class="fas fa-file-upload mr-1"></i> Import Attendance from Excel
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo base_url('attendance/import'); ?>" method="POST" enctype="multipart/form-data">
                    <div class="modal-body p-4">
                        <div class="form-group">
                            <label for="excel_file" class="font-weight-bold">
                                Select Excel File (.xlsx) <span class="text-danger">*</span>
                            </label>
                            <div class="custom-file">
                                <input type="file" name="excel_file" id="excel_file" class="custom-file-input"
                                    accept=".xlsx" required>
                                <label class="custom-file-label" for="excel_file">Choose file...</label>
                            </div>
                            <small class="form-text text-muted mt-2">Maximum file size: 5MB.</small>
                        </div>

                        <div class="alert alert-info border-0 mb-0" role="alert">
                            <h6 class="alert-heading font-weight-bold mb-2">
                                <i class="fas fa-info-circle mr-1"></i> Required Excel format:
                            </h6>
                            <p class="mb-1" style="font-size: 0.875rem;">
                                Excel file must have <strong>3 columns</strong> with the following headers:
                            </p>
                            <table class="table table-sm table-bordered mb-0 bg-white" style="font-size: 0.8rem;">
                                <thead class="thead-light">
                                    <tr>
                                        <th>employee_id</th>
                                        <th>time_in</th>
                                        <th>time_out</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1234567890123</td>
                                        <td>2026-05-23 08:00:00</td>
                                        <td>2026-05-23 17:00:00</td>
                                    </tr>
                                </tbody>
                            </table>
                            <small class="text-muted mt-1 d-block">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                Column <strong>employee_id</strong> must be filled with <strong>Employee NIK</strong>
                                (13 digits).
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top-0">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-upload mr-1"></i> Upload & Preview
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function () {
            // Script Filter Live Search Table
            $('#attendanceSearch').on('keyup', function () {
                var value = $(this).val().toLowerCase();
                $('table tbody tr').filter(function () {
                    if ($(this).find('td').length > 1) {
                        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                    }
                });
            });

            // Update Custom File Label
            $('.custom-file-input').on('change', function () {
                var fileName = $(this).val().split('\\').pop();
                $(this).siblings('.custom-file-label').addClass('selected').html(fileName);
            });
        });
    </script>
</body>

</html>