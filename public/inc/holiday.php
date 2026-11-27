<?php
	error_reporting(E_ALL & ~E_DEPRECATED);

	date_default_timezone_set('Asia/Tokyo');
	//データベース設定
	define("DB_SERVER", "localhost");	//サーバー名
	define("DB_USER",   "root");							//ＤＢユーザー名
	define("DB_PASSWD", "");					//ＤＢパスワード名
	define("DB_NAME",   "wkpdb");				//データベース名
	define("DB_TABLE", "holidays");					//テーブル名
	$title = null;
	

	$con = mysql_connect(DB_SERVER, DB_USER, DB_PASSWD);
	if ($con) {
		// DB接続
		$db = mysql_select_db(DB_NAME, $con);
		$result = mysql_query( 'set character set utf8' );
		$today = date('Y-m-d');
		$sql = "SELECT * FROM holidays WHERE active = 1 and post_start <= '".$today."' and post_end >= '".$today."';";

		$res = mysql_query($sql, $con) or die();

		if ($res){
			$title = null;
			$date_from = null;
			$date_to = null;
			$date_from2 = null;
			$date_to2 = null;
			while ($data = mysql_fetch_array($res, MYSQL_ASSOC)) { 
				$title = $data['title'];
				$date_from = $data['date_from'];
				$date_to = $data['date_to'];
				$date_from2 = $data['date_from_2'];
				$date_to2 = $data['date_to_2'];
				break;
			}
			$holidays = array();
			if ($date_from) {
				$start = getNdayDate($date_from, 0, 1);
				$end = getNdayDate($date_to, 0, 1);
				$start2 = getNdayDate($date_from2, 0, 1);
				$end2 = getNdayDate($date_to2, 0, 1);
				
				$cnt = 0;
				while(1){
					$chkdate = getNdayDate($start, $cnt, 1);

					if ($chkdate > $end){
						break;
					} else {
						array_push($holidays, getNdayDate($chkdate, 0, 2));
						$cnt++;
						
					}
				}
				if ($start2 && $end2){
					$cnt = 0;
					while(1){
						$chkdate = getNdayDate($start2, $cnt, 1);

						if ($chkdate > $end2){
							break;
						} else {
							array_push($holidays, getNdayDate($chkdate, 0, 2));
							$cnt++;
							
						}
					}
				}
			}
		}
	}

	/**
	 * 指定日数先の年月を取得する
	 *
	 * @param 	string	$motodate	日付文字列
	 * @param 	string	$nday		指定日数
	 * @param 	integer	$format		書式
	 * @return	string
	 * @access	public
	 */
	function getNdayDate($motodate, $nday, $format=1){
	
		if (strlen($motodate) && substr($motodate, 0, 1) == 0) return 0;
		
		$date = str_replace("-", "", $motodate);
		$date = str_replace(" 00:00:00", "", $date);
		
		if (strlen($date) == 8) {
			$y = substr($date, 0, 4);
			$m = substr($date, 4, 2);
			$d = substr($date, 6);
		} else {
			return 0;
		}
		$res = mktime(0, 0, 0, $m, $d, $y) + (60*60*24*$nday);
		
		switch($format) {
			case 1:
				$res = date("Ymd", $res);
				break;
				
			case 2:
				$wday = array("Sun"=>"日", "Mon"=>"月", "Tue"=>"火", "Wed"=>"水", "Thu"=>"木", "Fri"=>"金", "Sat"=>"土");
				$youbi = date("D", $res);
				$res = date("n/j", $res)."(".$wday[$youbi].")";
				break;
		}
		return $res;
	}	

?>
