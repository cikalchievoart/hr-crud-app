<!-- Navbar HR CRUD -->
<style>
    body {
        padding-top: 62px;
    }

    .navbar .nav-link {
        font-size: 0.9rem;
        font-weight: 500;
        transition: all 0.3s ease;
        border-radius: 6px;
        margin: 0 2px;
    }

    .navbar .nav-link:hover {
        background: rgba(255, 255, 255, 0.15);
    }

    .navbar .nav-item.active .nav-link {
        background: rgba(255, 255, 255, 0.2);
        font-weight: 600;
    }

    .navbar-brand {
        font-size: 1.25rem;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm"
    style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); z-index: 1030;">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo base_url(); ?>">
            <img src="<?php echo base_url('assets/img/logo_putih.png'); ?>" alt="HR CRUD" height="35" class="mr-2">
            <span class="font-weight-bold" style="letter-spacing: 0.5px;">HR CRUD</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-toggle="collapse" data-target="#navbarMain"
            aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ml-auto">
                <li
                    class="nav-item <?php echo ($this->uri->segment(1) == '' || $this->uri->segment(1) == 'welcome') ? 'active' : ''; ?>">
                    <a class="nav-link px-3" href="<?php echo base_url(); ?>">
                        Home
                    </a>
                </li>
                <li class="nav-item <?php echo ($this->uri->segment(1) == 'employee') ? 'active' : ''; ?>">
                    <a class="nav-link px-3" href="<?php echo base_url('employee'); ?>">
                        Employee
                    </a>
                </li>
                <li class="nav-item <?php echo ($this->uri->segment(1) == 'department') ? 'active' : ''; ?>">
                    <a class="nav-link px-3" href="<?php echo base_url('department'); ?>">
                        Department
                    </a>
                </li>
                <li class="nav-item <?php echo ($this->uri->segment(1) == 'attendance') ? 'active' : ''; ?>">
                    <a class="nav-link px-3" href="<?php echo base_url('attendance'); ?>">
                        Attendance
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>