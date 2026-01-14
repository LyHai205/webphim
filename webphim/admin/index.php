<?php
require_once '../includes/auth_admin.php';

ob_start();
?>



<div class="row g-4">

    <div class="col-md-3">
        <div class="dashboard-card card-slider h-100">
            <div class="card-body text-center">
                <i class="bi bi-images dashboard-icon text-primary"></i>
                <h5 class="dashboard-title mt-2">Quản lý Slider</h5>
                <p class="dashboard-desc">
                    Chỉnh sửa banner trình chiếu
                </p>
                <a href="slider.php" class="btn btn-primary dashboard-btn">
                    Vào quản lý
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card card-genre h-100">
            <div class="card-body text-center">
                <i class="bi bi-tags dashboard-icon text-success"></i>
                <h5 class="dashboard-title mt-2">Quản lý Thể loại</h5>
                <p class="dashboard-desc">
                    Quản lý danh mục phim
                </p>
                <a href="genres.php" class="btn btn-success dashboard-btn">
                    Vào quản lý
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card card-movie h-100">
            <div class="card-body text-center">
                <i class="bi bi-film dashboard-icon text-danger"></i>
                <h5 class="dashboard-title mt-2">Quản lý Phim</h5>
                <p class="dashboard-desc">
                    Thêm và cập nhật phim
                </p>
                <a href="movies.php" class="btn btn-danger dashboard-btn">
                    Vào quản lý
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card card-showtime h-100">
            <div class="card-body text-center">
                <i class="bi bi-calendar-event dashboard-icon text-warning"></i>
                <h5 class="dashboard-title mt-2">Quản lý Suất chiếu</h5>
                <p class="dashboard-desc">
                    Quản lý phòng & lịch chiếu
                </p>
                <a href="quanlysuatchieu.php" class="btn btn-warning dashboard-btn">
                    Vào quản lý
                </a>
            </div>
        </div>
    </div>

</div>


<?php
$content = ob_get_clean();
include 'layout.php';

