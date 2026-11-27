<?php 
	if(isset($title)){
		echo "<p class='holiday both'><a href='https://www.wkp.co.jp/wsys/holiday'>".$title.' >>'."</a>　";
		if(isset($holidays)){
			foreach($holidays as $h){
				echo "<span class='cal'>".$h."</span>&nbsp;";
			}
		}
		echo "</p>";
	}
?>