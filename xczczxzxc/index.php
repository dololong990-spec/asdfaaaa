<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<link rel="icon" href="">
<meta name="viewport" content="initial-scale=1,user-scalable=no,maximum-scale=1,width=device-width">
<meta name="theme-color" content="#000000">
<title>ADMINISTRATOR</title>
<link href="./css/admin.css" rel="stylesheet">
<link href="./css/login.css" rel="stylesheet">
</head>
<body>
<div id="root">
	<div class="css-1x5bhkn ant-app">
		<div class="login_bg">
			<div class="login_box">
				<form name="foutlogin" class="ant-form ant-form-vertical css-1x5bhkn login_form" action="/_/bbs/login_check.php" onsubmit="return fhead_submit(this);" method="post" autocomplete="off">
				<input type="hidden" name="url" value="/xczczxzxc/main.php">
				<div class="form_title">Login</div>
					<div class="ant-form-item css-1x5bhkn">
						<div class="ant-row ant-form-item-row css-1x5bhkn">
							<div class="ant-col ant-form-item-control css-1x5bhkn">
								<div class="ant-form-item-control-input">
									<div class="ant-form-item-control-input-content">
										<input name="mb_id" placeholder="Username" class="ant-input css-1x5bhkn" type="text" value="">
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="ant-form-item css-1x5bhkn">
						<div class="ant-row ant-form-item-row css-1x5bhkn">
							<div class="ant-col ant-form-item-control css-1x5bhkn">
								<div class="ant-form-item-control-input">
									<div class="ant-form-item-control-input-content">
										<input name="mb_password" type="password" placeholder="Password" class="ant-input css-1x5bhkn">
									</div>
								</div>
							</div>
						</div>
					</div>
					<button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-block">
						<span>Login</span>
					</button>
				</form>
				
				<script>
					function fhead_submit(f)
					{
						var mb_id = $.trim($(f).find("input[name=mb_id]").val());
						var mb_password = $.trim($(f).find("input[name=mb_password]").val());
						var result = true;

						$.ajax({
							url: '/login.php',
							type: 'POST',
							async: false,
							cache: false,
							dataType: 'json',
							data: {
								mb_id: mb_id,
								mb_password, mb_password
							},
							success: function(data) {
								if (data.error) {
									alert(data.error);
									result = false;
								}
							}
						});

						return result;
					}
				</script>
				</div>
			</div>
		</div>
</div>
</body>
</html>