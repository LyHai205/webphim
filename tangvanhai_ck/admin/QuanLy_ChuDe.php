<?php
// Dùng chung layout admin
$pageTitle = 'Quản Lý Chủ Đề';
ob_start();
?>
<style>
    .pagination { margin: 0; }
    .page-item.active .page-link { background-color: #0d6efd; border-color: #0d6efd; }
    .modal .form-group { margin-bottom: 10px; }
    h2 { margin-top: 0; }
</style>

<h2 class="text-center">QUẢN LÝ CHỦ ĐỀ</h2>

<p>
    <button id="btnAdd" class="btn btn-success">
        Thêm mới chủ đề
    </button>
</p>

<table class="table">
    <thead>
        <tr>
            <th class="text-center" style="width:50%">Tên chủ đề</th>
            <th class="text-center">Hành động</th>
        </tr>
    </thead>
    <tbody id="tblDSChuDe"></tbody>
</table>

<nav aria-label="Page navigation example" class="text-center">
    <ul class="pagination" id="pagination"></ul>
</nav>

<!-- Modal form thêm/sửa chủ đề -->
<div id="cdModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="cdForm">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Thêm chủ đề</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="MaCD" name="MaCD" />
                    <div class="form-group">
                        <label for="TenChuDe">Tên chủ đề</label>
                        <input type="text" id="TenChuDe" name="TenChuDe" class="form-control" required />
                    </div>
                    <div id="cdError" class="alert alert-danger" style="display:none;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary" id="btnSave">Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../js/jquery-1.11.3.min.js"></script>
<script src="../js/bootstrap.js"></script>
<script>
    const PAGE_SIZE = 7;
    var currentPage = 1;

    $(document).ready(function() {
        loadChuDe(PAGE_SIZE, 1);
    });

    function escapeHtml(text) {
        if (text === null || text === undefined) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/\"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function loadChuDe(pageSize, page) {
        currentPage = page;
        $.get('quanlychude.php', { action: 'getall', pageSize: pageSize, page: page }, function(data) {
            const response = typeof data === 'string' ? JSON.parse(data) : data;
            $('#tblDSChuDe').empty();

            (response.dsCD || []).forEach(function(cd) {
                $('#tblDSChuDe').append(
                    '<tr id="cd_' + cd.MaCD + '">' +
                        '<td class="text-center">' + escapeHtml(cd.TenChuDe) + '</td>' +
                        '<td class="text-center">' +
                            '<button class="btn btn-primary btn-sm" name="view">Chi tiết</button> ' +
                            '<button class="btn btn-warning btn-sm" name="update">Sửa</button> ' +
                            '<button class="btn btn-danger btn-sm" name="delete">Xóa</button>' +
                        '</td>' +
                    '</tr>'
                );
            });

            // xử lý phân trang
            const totalItems = response.totalItems || 0;
            const totalPages = Math.ceil(totalItems / pageSize);
            $('#pagination').empty();
            for (var i = 1; i <= totalPages; i++) {
                $('#pagination').append(
                    '<li class="page-item ' + (i === page ? 'active' : '') + '">' +
                        '<a class="page-link" href="#" data-page="' + i + '">' + i + '</a>' +
                    '</li>'
                );
            }
        }, 'json');
    }

    // click nút phân trang
    $(document).on('click', '#pagination .page-link', function(e) {
        e.preventDefault();
        var p = parseInt($(this).data('page'), 10) || 1;
        loadChuDe(PAGE_SIZE, p);
    });

    // Hiển thị form thêm mới
    $('#btnAdd').on('click', function() {
        $('#cdForm')[0].reset();
        $('#MaCD').val('');
        $('#cdError').hide();
        $('.modal-title').text('Thêm chủ đề');
        $('#cdModal').modal('show');
        $('#cdForm').data('mode', 'create');
        $('#TenChuDe').prop('readonly', false);
        $('#btnSave').show();
    });

    // Mở form sửa
    $(document).on('click', 'button[name="update"]', function() {
        var id = ($(this).closest('tr').attr('id') || '').replace('cd_', '');
        if (!id) return;
        $.get('quanlychude.php', { action: 'get', MaCD: id }, function(res) {
            res = typeof res === 'string' ? JSON.parse(res) : res;
            if (res && res.cd) {
                $('#MaCD').val(res.cd.MaCD);
                $('#TenChuDe').val(res.cd.TenChuDe || '');
                $('#cdError').hide();
                $('.modal-title').text('Sửa chủ đề');
                $('#cdModal').modal('show');
                $('#cdForm').data('mode', 'update');
                $('#TenChuDe').prop('readonly', false);
                $('#btnSave').show();
            }
        }, 'json');
    });

    // Xem chi tiết (readonly)
    $(document).on('click', 'button[name="view"]', function() {
        var id = ($(this).closest('tr').attr('id') || '').replace('cd_', '');
        if (!id) return;
        $.get('quanlychude.php', { action: 'get', MaCD: id }, function(res) {
            res = typeof res === 'string' ? JSON.parse(res) : res;
            if (res && res.cd) {
                $('#MaCD').val(res.cd.MaCD);
                $('#TenChuDe').val(res.cd.TenChuDe || '');
                $('#cdError').hide();
                $('.modal-title').text('Xem chi tiết chủ đề');
                $('#TenChuDe').prop('readonly', true);
                $('#btnSave').hide();
                $('#cdForm').data('mode', 'view');
                $('#cdModal').modal('show');
            }
        }, 'json');
    });

    // Lưu form (create/update)
    $('#cdForm').on('submit', function(e) {
        e.preventDefault();
        var mode = $('#cdForm').data('mode') || 'create';
        if (mode === 'view') { return; }
        var ten = ($('#TenChuDe').val() || '').trim();
        if (!ten) { $('#cdError').text('Tên chủ đề không được trống').show(); return; }
        var payload = { action: mode, TenChuDe: ten };
        if (mode === 'update') { payload.MaCD = $('#MaCD').val(); }
        $.post('quanlychude.php', payload, function(res) {
            res = typeof res === 'string' ? JSON.parse(res) : res;
            if (res && res.code === 1) {
                $('#cdModal').modal('hide');
                loadChuDe(PAGE_SIZE, currentPage);
            } else {
                $('#cdError').text(res && res.message ? res.message : 'Có lỗi xảy ra').show();
            }
        }, 'json');
    });

    // Xóa chủ đề
    $(document).on('click', 'button[name="delete"]', function() {
        var id = ($(this).closest('tr').attr('id') || '').replace('cd_', '');
        if (!id) return;
        if (!confirm('Bạn có chắc muốn xóa chủ đề này?')) return;
        $.post('quanlychude.php', { action: 'delete', MaCD: id }, function(res) {
            res = typeof res === 'string' ? JSON.parse(res) : res;
            if (res && res.code === 1) {
                loadChuDe(PAGE_SIZE, currentPage);
            } else {
                alert(res && res.message ? res.message : 'Xóa thất bại');
            }
        }, 'json');
    });
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/LayouttangvanhaiAdmin.php';
