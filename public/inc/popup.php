<?php 
$session_time = 360;
ini_set( 'session.gc_probability', 1 );
ini_set( 'session.gc_divisor', 1 );
ini_set( 'session.gc_maxlifetime', $session_time );
session_start();
if (isset($_SESSION["popup_count"]) && $_SESSION["popup_count"] == 0){ ?>
	<div class="popup" id="js-popup">
		<div class="popup-inner">
			<div class="close-btn" id="js-close-btn">×</div>
			<img src="https://www.wkp.co.jp/img/price_revision.png" alt="価格改定のお知らせ" style="width:100%">
		</div>
		<div class="black-background" id="js-black-bg"></div>
	</div>
<?php
	$_SESSION["popup_count"] ++;
 } 
 ?>