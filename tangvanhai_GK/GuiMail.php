<?php
session_start();

$title = 'Gửi mail';
include 'tangvanhai.Includes/tangvanhai_connectdb.inc';

$notice = $_SESSION['mail_notice'] ?? null;
if ($notice) {
	unset($_SESSION['mail_notice']);
}

ob_start();
?>

<div class="row">
	<div class="col-md-8 col-lg-6 col-md-offset-2 col-lg-offset-3">
		<div class="panel panel-default">
			<div class="panel-heading text-center">
				<h3 class="panel-title">Gửi mail có đính kèm file</h3>
			</div>
			<div class="panel-body">
				<?php if ($notice): ?>
					<div class="alert alert-info text-center" role="alert">
						<?php echo htmlspecialchars($notice, ENT_QUOTES, 'UTF-8'); ?>
					</div>
				<?php endif; ?>
				<form action="XuLyGuiMail.php" name="sendMail" method="post" enctype="multipart/form-data">
					<div class="form-group">
						<label for="fromEmail">Người gửi:</label>
						<input id="fromEmail" name="from" type="email" class="form-control" required />
					</div>
					<div class="form-group">
						<label for="toEmail">Người nhận:</label>
						<input id="toEmail" name="to" type="email" class="form-control" required />
					</div>
					<div class="form-group">
						<label for="subject">Tiêu đề:</label>
						<input id="subject" name="subject" type="text" class="form-control" required />
					</div>
					<div class="form-group">
						<label for="notes">Nội dung:</label>
						<textarea id="notes" name="notes" class="form-control" rows="4" required></textarea>
					</div>
					<div class="form-group">
						<label for="attachment">File đính kèm:</label>
						<input id="attachment" name="attachment" type="file" class="form-control" />
					</div>
					<button type="submit" class="btn btn-primary btn-block">Gửi</button>
				</form>
			</div>
		</div>
	</div>
</div>

<?php
$content = ob_get_clean();
include 'tangvanhai.Includes/tangvanhai_layout.php';
