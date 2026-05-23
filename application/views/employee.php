<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee List - HR CRUD</title>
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
                            Employee Management
                        </h5>
                        <div class="d-flex align-items-center mt-2 mt-sm-0">
                            <!-- Filter Department -->
                            <form method="GET" action="<?php echo base_url('employee'); ?>"
                                class="form-inline mb-0 mr-2">
                                <label for="dept_filter" class="mr-2 text-secondary font-weight-bold d-none d-md-inline"
                                    style="font-size: 0.85rem;">Dept Filter:</label>
                                <select name="dept_id" id="dept_filter" class="form-control form-control-sm"
                                    onchange="this.form.submit()">
                                    <option value="">-- All Departments --</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?php echo $dept['id']; ?>" <?php echo ($selected_dept == $dept['id']) ? 'selected' : ''; ?>>
                                            <?php echo $dept['dept_name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </form>

                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                data-target="#addEmployeeModal">
                                <i class="fas fa-plus mr-1"></i> Add Employee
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
                                    <input type="text" id="employeeSearch" class="form-control border-left-0"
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
                                        <th style="width: 12%">NIK</th>
                                        <th style="width: 20%">Full Name</th>
                                        <th style="width: 15%">Department</th>
                                        <th style="width: 15%">Designation</th>
                                        <th style="width: 10%">Gender</th>
                                        <th style="width: 10%">Phone No</th>
                                        <th style="width: 13%">Join & End Date</th>
                                        <th class="text-center" style="width: 10%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($employees)): ?>
                                        <?php $no = 1;
                                        foreach ($employees as $emp): ?>
                                            <tr>
                                                <td class="align-middle">
                                                    <?php echo $no++; ?>
                                                </td>
                                                <td class="align-middle font-weight-bold text-secondary">
                                                    <?php echo $emp['nik']; ?>
                                                </td>
                                                <td class="align-middle font-weight-bold text-dark">
                                                    <?php echo $emp['full_name']; ?>
                                                </td>
                                                <td class="align-middle">
                                                    <?php if (!empty($emp['dept_name'])): ?>
                                                        <span
                                                            class="badge badge-pill badge-primary p-2"><?php echo $emp['dept_name']; ?></span>
                                                    <?php else: ?>
                                                        <span class="badge badge-pill badge-light p-2 text-muted">No
                                                            Department</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="align-middle">
                                                    <?php echo !empty($emp['designation']) ? $emp['designation'] : '-'; ?>
                                                </td>
                                                <td class="align-middle">
                                                    <?php if ($emp['gender'] === 'male'): ?>
                                                        <span class="badge badge-pill badge-info px-2 py-1"><i
                                                                class="fas fa-mars mr-1"></i>Male</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-pill px-2 py-1"
                                                            style="background-color: #fce4ec; color: #d81b60;"><i
                                                                class="fas fa-venus mr-1"></i>Female</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="align-middle">
                                                    <?php echo !empty($emp['phone_no']) ? $emp['phone_no'] : '-'; ?>
                                                </td>
                                                <td class="align-middle" style="font-size: 0.85rem;">
                                                    <div><strong>In:</strong>
                                                        <?php echo !empty($emp['join_date']) ? date('d-m-Y', strtotime($emp['join_date'])) : '-'; ?>
                                                    </div>
                                                    <div><strong>Out:</strong>
                                                        <?php echo !empty($emp['join_end']) ? date('d-m-Y', strtotime($emp['join_end'])) : '-'; ?>
                                                    </div>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <button type="button" class="btn btn-sm btn-outline-info mr-1 btn-edit-emp"
                                                        data-id="<?php echo $emp['id']; ?>"
                                                        data-nik="<?php echo $emp['nik']; ?>"
                                                        data-full_name="<?php echo $emp['full_name']; ?>"
                                                        data-dept_id="<?php echo $emp['dept_id']; ?>"
                                                        data-designation="<?php echo $emp['designation']; ?>"
                                                        data-gender="<?php echo $emp['gender']; ?>"
                                                        data-birth_place="<?php echo $emp['birth_place']; ?>"
                                                        data-birth_date="<?php echo $emp['birth_date']; ?>"
                                                        data-phone_no="<?php echo $emp['phone_no']; ?>"
                                                        data-join_date="<?php echo $emp['join_date']; ?>"
                                                        data-join_end="<?php echo $emp['join_end']; ?>" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </button>

                                                    <a href="<?php echo base_url('employee/delete/' . $emp['id']); ?>"
                                                        class="btn btn-sm btn-outline-danger" title="Delete"
                                                        onclick="return confirm('Are you sure to delete this employee \'<?php echo $emp['full_name']; ?>\'?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="9" class="text-center py-5 text-muted">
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

    <!-- Modal Add Karyawan -->
    <div class="modal fade" id="addEmployeeModal" tabindex="-1" role="dialog" aria-labelledby="addEmployeeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addEmployeeModalLabel">
                        <i class="fas fa-plus-circle mr-1"></i> Add New Employee
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo base_url('employee/store'); ?>" method="POST">
                    <div class="modal-body p-4">
                        <div class="row">
                            <!-- Kolom Kiri -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nik" class="font-weight-bold">NIK <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="nik" id="nik" class="form-control"
                                        placeholder="13 Digits NIK" minlength="13" maxlength="13" required>
                                </div>
                                <div class="form-group">
                                    <label for="full_name" class="font-weight-bold">Full Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="full_name" id="full_name" class="form-control"
                                        placeholder="Employee Full Name" maxlength="50" required>
                                </div>
                                <div class="form-group">
                                    <label for="dept_id" class="font-weight-bold">Department <span
                                            class="text-danger">*</span></label>
                                    <select name="dept_id" id="dept_id" class="form-control" required>
                                        <option value="">-- Select Department --</option>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?php echo $dept['id']; ?>"><?php echo $dept['dept_name']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="designation" class="font-weight-bold">Designation <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="designation" id="designation" class="form-control"
                                        placeholder="e.g., IT Programmer" maxlength="50" required>
                                </div>
                                <div class="form-group">
                                    <label for="gender" class="font-weight-bold">Gender <span
                                            class="text-danger">*</span></label>
                                    <select name="gender" id="gender" class="form-control" required>
                                        <option value="">-- Select Gender --</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                    </select>
                                </div>
                            </div>
                            <!-- Kolom Kanan -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="birth_place" class="font-weight-bold">Birth Place <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="birth_place" id="birth_place" class="form-control"
                                        placeholder="Birth Place" maxlength="50" required>
                                </div>
                                <div class="form-group">
                                    <label for="birth_date" class="font-weight-bold">Birth Date <span
                                            class="text-danger">*</span></label>
                                    <input type="date" name="birth_date" id="birth_date" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="phone_no" class="font-weight-bold">Phone Number <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="phone_no" id="phone_no" class="form-control"
                                        placeholder="e.g., 08123456789" maxlength="13" required>
                                </div>
                                <div class="form-group">
                                    <label for="join_date" class="font-weight-bold">Join Date <span
                                            class="text-danger">*</span></label>
                                    <input type="date" name="join_date" id="join_date" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="join_end" class="font-weight-bold">Join End Date (Contract Limit) <span
                                            class="text-danger">*</span></label>
                                    <input type="date" name="join_end" id="join_end" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top-0">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary px-4">Save Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Karyawan -->
    <div class="modal fade" id="editEmployeeModal" tabindex="-1" role="dialog" aria-labelledby="editEmployeeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="editEmployeeModalLabel">
                        <i class="fas fa-edit mr-1"></i> Edit Employee Detail
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formEditEmployee" action="" method="POST">
                    <div class="modal-body p-4">
                        <div class="row">
                            <!-- Kolom Kiri -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_nik" class="font-weight-bold">NIK <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="nik" id="edit_nik" class="form-control"
                                        placeholder="13 Digit NIK" minlength="13" maxlength="13" required>
                                </div>
                                <div class="form-group">
                                    <label for="edit_full_name" class="font-weight-bold">Full Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="full_name" id="edit_full_name" class="form-control"
                                        placeholder="Employee Full Name" maxlength="50" required>
                                </div>
                                <div class="form-group">
                                    <label for="edit_dept_id" class="font-weight-bold">Department <span
                                            class="text-danger">*</span></label>
                                    <select name="dept_id" id="edit_dept_id" class="form-control" required>
                                        <option value="">-- Select Department --</option>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?php echo $dept['id']; ?>"><?php echo $dept['dept_name']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="edit_designation" class="font-weight-bold">Designation <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="designation" id="edit_designation" class="form-control"
                                        placeholder="e.g., Software Engineer" maxlength="50" required>
                                </div>
                                <div class="form-group">
                                    <label for="edit_gender" class="font-weight-bold">Gender <span
                                            class="text-danger">*</span></label>
                                    <select name="gender" id="edit_gender" class="form-control" required>
                                        <option value="">-- Select Gender --</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                    </select>
                                </div>
                            </div>
                            <!-- Kolom Kanan -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_birth_place" class="font-weight-bold">Birth Place <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="birth_place" id="edit_birth_place" class="form-control"
                                        placeholder="Birth Place" maxlength="50" required>
                                </div>
                                <div class="form-group">
                                    <label for="edit_birth_date" class="font-weight-bold">Birth Date <span
                                            class="text-danger">*</span></label>
                                    <input type="date" name="birth_date" id="edit_birth_date" class="form-control"
                                        required>
                                </div>
                                <div class="form-group">
                                    <label for="edit_phone_no" class="font-weight-bold">Phone Number <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="phone_no" id="edit_phone_no" class="form-control"
                                        placeholder="e.g., 08123456789" maxlength="13" required>
                                </div>
                                <div class="form-group">
                                    <label for="edit_join_date" class="font-weight-bold">Join Date <span
                                            class="text-danger">*</span></label>
                                    <input type="date" name="join_date" id="edit_join_date" class="form-control"
                                        required>
                                </div>
                                <div class="form-group">
                                    <label for="edit_join_end" class="font-weight-bold">Join End Date (Contract Limit)
                                        <span class="text-danger">*</span></label>
                                    <input type="date" name="join_end" id="edit_join_end" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top-0">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-info text-white px-4">Update Employee</button>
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
            $('#employeeSearch').on('keyup', function () {
                var value = $(this).val().toLowerCase();
                $('table tbody tr').filter(function () {
                    if ($(this).find('td').length > 1) {
                        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                    }
                });
            });

            // Script Click Edit Button
            $('.btn-edit-emp').on('click', function () {
                var id = $(this).data('id');
                var nik = $(this).data('nik');
                var full_name = $(this).data('full_name');
                var dept_id = $(this).data('dept_id');
                var designation = $(this).data('designation');
                var gender = $(this).data('gender');
                var birth_place = $(this).data('birth_place');
                var birth_date = $(this).data('birth_date');
                var phone_no = $(this).data('phone_no');
                var join_date = $(this).data('join_date');
                var join_end = $(this).data('join_end');

                // Isi Field Modal Edit
                $('#edit_nik').val(nik);
                $('#edit_full_name').val(full_name);
                $('#edit_dept_id').val(dept_id);
                $('#edit_designation').val(designation);
                $('#edit_gender').val(gender);
                $('#edit_birth_place').val(birth_place);
                $('#edit_birth_date').val(birth_date);
                $('#edit_phone_no').val(phone_no);
                $('#edit_join_date').val(join_date);
                $('#edit_join_end').val(join_end);

                // Set Action Form Action URL
                $('#formEditEmployee').attr('action', '<?php echo base_url("employee/update/"); ?>' + id);

                // Tampilkan Modal
                $('#editEmployeeModal').modal('show');
            });
        });
    </script>
</body>

</html>