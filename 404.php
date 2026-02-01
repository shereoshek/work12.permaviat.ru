<?php
include("./settings/connect_datebase.php");
?>
<!DOCTYPE HTML>
<html>
	<head> 
		<meta charset="utf-8">
		<title> Упс( Что-то пошло не так </title>
		
		<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
		<link rel="stylesheet" href="style.css">
	</head>
	<body>
		<div class="top-menu">
			<a href="#" class="singin"><img src="img/ic-login.png"/></a>
		
			<a href="#"><img src="img/logo1.png"/></a>
			<div class="name">
				<a href="index.php">
					<div class="subname">Электронная приемная комиссия</div>
					Пермского авиационного техникума им. А. Д. Швецова
				</a>
			</div>
		</div>
		<div class="space"> </div>
		<div class="main">
			<div class="left-menu">
				<div class="puncts">
					<a href="index.php">
						<div class="img-main"></div>
						<div class="name">Главная</div>
					</a>
				</div>
				<?php
					if (isset($_COOKIE['user'])) {
						if ($_COOKIE['user'] != -1) {
							echo '
								<div class="puncts-log">
									<a href="login.php">
										<div class="img-statement"></div>
										<div class="name">Личный кабинет</div>
									</a>
								</div>
							';
						} else {
							echo '
								<div class="puncts">
									<a href="login.php">
										<div class="img-statement"></div>
										<div class="name">Личный кабинет</div>
									</a>
								</div>
							';
						}
					} else {
						echo '
							<div class="puncts">
								<a href="login.php">
									<div class="img-statement"></div>
									<div class="name">Личный кабинет</div>
								</a>
							</div>
						';
					}
				?>
				
				<?php
					if (isset($_COOKIE['user'])) {
						if ($_COOKIE['user'] != -1) {
							$user_to_query = $mysqli->query("SELECT `roll` FROM `users` WHERE `id` = " . (int)$_COOKIE['user']);
							$user_to_read = $user_to_query->fetch_row();
							
							if ($user_to_read && $user_to_read[0] != 1) {
								// Обычный пользователь
								$message_query = $mysqli->query("SELECT COUNT(`id`) FROM `messages` WHERE `user_to` = " . (int)$_COOKIE['user'] . " AND `visible` = 1");
								$message_read = $message_query->fetch_row();
								
								echo '
									<div class="puncts-log">
										<form style="cursor:pointer;" action="message.php" method="POST">
											<input type="hidden" name="id" value="1" />
											<a onclick="this.parentNode.submit()">
												<div class="img-message"></div>
												<div class="name">Сообщения ('.$message_read[0].')</div>
											</a>
										</form>
									</div>
								';
							} else {
								// Админ
								$message_query = $mysqli->query("SELECT COUNT(*) FROM `messages` WHERE `user_to` = 1 AND `visible` = 1");
								$message_read = $message_query->fetch_row();
								
								echo '
									<div class="puncts-log">
										<a href="dialogs.php"> 
											<div class="img-message"></div>
											<div class="name">Сообщения ('.$message_read[0].')</div>
										</a>
									</div>
								';
							}
						} 
					}
				?>
				<div class="puncts">
					<a href="hostel.php">
						<div class="img-hostel"></div>
						<div class="name">Заявка на общежитие</div>
					</a>
				</div>
				<div class="puncts">
					<a href="http://www.permaviat.ru/" target="_blank">
						<div class="img-official-site"></div>
						<div class="name">Официальный сайт Авиатехникума</div>
					</a>
				</div>
				<div class="puncts">
					<a href="contacts.php">
						<div class="img-contacts"></div>
						<div class="name">Контакты</div>
					</a>
				</div>
				<div class="puncts">
					<a href="instruction.php">
						<div class="img-instruction"></div>
						<div class="name">Инструкция</div>
					</a>
				</div>
			</div>
			<div class="content">
				<div>
					<div class="not-found">404</div>
					<div class="not-found-desc">К сожалению запрашиваемая вами страница не найдена.</div>
				</div>
			</div>
		</div>
	
		<script>
			var oldIndexBackground = [1,1,1,1,1,1,1,1,1,1,1,1, 1]; 
		
			var imageBackground = document.getElementsByClassName('specialty')[0];
			var imageBackground_2 = document.getElementsByClassName('slider')[0];	
			
			var indexBackgroundImage = 1;
			var timeSwap = 10;
						
			var DeltaX = 0;
			var thisWidth = getComputedStyle(imageBackground).width;
			var maxWidth = thisWidth.replace("px", "");
			var maxCountElements = 11;
			var idBlock = 0;
			
			document.getElementsByClassName('slider')[0].style.backgroundPosition = (-maxWidth) + DeltaX+"px 50%";
			
			function randomInteger(min, max) {
			  let rand = min + Math.random() * (max - min);
			  return Math.round(rand);
			}
			
			function SelectElements() {
				oldIndexBackground[idBlock] = indexBackgroundImage;
				idBlock = randomInteger(0, maxCountElements);
				imageBackground = document.getElementsByClassName('specialty')[idBlock];
				imageBackground_2 = document.getElementsByClassName('slider')[idBlock];
				indexBackgroundImage = oldIndexBackground[idBlock];
				setTimeout(StartChangeHaderImage, timeSwap*1000);
			}
			
			SelectElements();
				
			function StartChangeHaderImage() {
				imageBackground.style.backgroundPosition = "0px 50%";
				imageBackground_2.style.backgroundPosition = -maxWidth + " 50%";
				imageBackground.style.backgroundImage = 'URL("img/specialty_'+(idBlock+1)+'(' + indexBackgroundImage + ').png")';		
								
				if(indexBackgroundImage == 3) indexBackgroundImage = 1;
				else indexBackgroundImage++;
										
				imageBackground_2.style.backgroundImage = 'URL("img/specialty_'+(idBlock+1)+'(' + indexBackgroundImage + ').png")';
				
				DeltaX = 0;
				ChangeHaderImage();
			}
			
			function ChangeHaderImage() {
				if(DeltaX + 10 < maxWidth) {
					DeltaX += 10;
					setTimeout(ChangeHaderImage, 10);
					imageBackground.style.backgroundPosition = DeltaX+"px 50%";
					imageBackground_2.style.backgroundPosition = (-maxWidth) + DeltaX+"px 50%";
				} else {
					imageBackground.style.backgroundPosition = maxWidth+"px 50%";
					imageBackground_2.style.backgroundPosition = "0px 50%";
					SelectElements();
				}
			}
		</script>
	</body>
</html>