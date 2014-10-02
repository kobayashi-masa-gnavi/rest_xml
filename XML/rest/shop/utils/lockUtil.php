<?php


define('LOCK_DIR','/home/crossnet09/ex');
define('LOG_FILE','lockfilelog');

function fileLockWrite($file, $string, $locktype){
	
	$filename = basename($file);
	$md5hash = substr(md5(preg_replace("/.[a-zA-Z0-9]*$/", '', $filename)), 0, 2);
	$msg = "";
	$dates = date("Y-m-d H:i:s");
	$filedates = date("Ymd");
	
	$check_exsist_file = LOCK_DIR . "/" . $locktype . "/" . $md5hash . "/" . $filename . ".lock.*";
	$lock_file = LOCK_DIR . "/" . $locktype . "/" . $md5hash . "/" . $filename . ".lock." . getmypid() . "." . $_SERVER["HOSTNAME"];
	
	
	
	if(!is_dir(LOCK_DIR . "/" . $locktype)){
		mkdir(LOCK_DIR . "/" . $locktype);
	}
	if(!is_dir(LOCK_DIR . "/" . $locktype . "/" . $md5hash)){
		mkdir(LOCK_DIR . "/" . $locktype . "/" . $md5hash);
	}
	
	if(!glob($check_exsist_file)){
		
		if(!touch($lock_file)){
			$msg .= $dates . " : don't create lockfile " . $lock_file . "\n";
		}
		
		$fp = fopen($file , "w");
		fwrite($fp, $string);
		fclose($fp);
		
		if(!unlink($lock_file)){
			$msg .= $dates . " : don't delete lockfile " . $lock_file . "\n";
		}
		
		
	} else {
		sleep(3);
		
		if(!glob($check_exsist_file)){
			if(!touch($lock_file)){
				$msg .= $dates . " : don't create lockfile " . $lock_file . "\n";
			}
			
			fwrite($fp, $string);
			
			if(!unlink($lock_file)){
				$msg .= $dates . " : don't delete lockfile " . $lock_file . "\n";
			}
		} else {
			
			$msg .= $dates . " : exsist lockfile at " . $lock_file . "\n";
		}
	}
	
	if(!empty($msg)){
		$fpl = fopen(LOCK_DIR . "/" . LOG_FILE . $filedates , "a");
		fwrite($fpl, $msg);
		fclose($fpl);
		
		return 0;
	}
	
	return 1;
}

function allDeleteLockFile(){
	
	$dates = date("Y-m-d H:i:s");
	$filedates = date("Ymd");
	
	if(glob(LOCK_DIR . '/*/*/*.lock.' . getmypid() . '.' . $_SERVER["HOSTNAME"])){
		system('rm ' . LOCK_DIR . '/*/*/*.lock.' . getmypid() . '.' . $_SERVER["HOSTNAME"]);
		$msg = $dates . ' : remove lock file ' . LOCK_DIR . '/*/*/*.lock.' . getmypid() . '.' . $_SERVER["HOSTNAME"] . "\n";
		
		$fpl = fopen(LOCK_DIR . "/" . LOG_FILE . $filedates , "a");
		fwrite($fpl, $msg);
		fclose($fpl);
	}
}

?>