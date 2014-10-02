<?php

	if (!(count($argv) == 3)) {
		echo("<ERROR>ErrorMessage:Invalid args\n");
		exit;
	} elseif (!file_exists ( $argv[1] ) || !file_exists ( $argv[2] )){
		echo("<ERROR>ErrorMessage:File does not exist\n [argv1] $argv[1]\n [argv2]$argv[2]");
		exit;
	}

	$wordData = '';
	for ( $cnt = 1; $cnt <= 2; $cnt++ ){
		//echo "---------- $cnt \n";

		$fno_out = fopen($argv[$cnt], "r");

		$data = '';
		while (!feof($fno_out)) {
			$dataTmp = fgets($fno_out);
			if (!strpos($dataTmp, '<word>')) {
				continue;
			}

			$data = trim(preg_replace("/<\/?word>/", '', $dataTmp));
            break;
		}

		//echo '[data]' . $data . "\n";
		$wordData[$cnt-1] = split(' ', $data);
		//echo '[data_split]' . "\n";
		//echo 'count of wordData' . ($cnt-1) . ' is ' . count($wordData[$cnt-1]) . "\n";
		//print_r($wordData[$cnt-1]);
		//echo "\n";

		fclose($fno_out);
	}

	echo "**************************************************\n";
	if ($wordData[0] == $wordData[1]) {
		echo "same value!\n";
	} else {
		//$wordData[0]にしか存在しない値を返す
		$diffFirstOnly = array_diff($wordData[0], $wordData[1]);
		//$wordData[1]にしか存在しない値を返す
		$diffSecondOnly = array_diff($wordData[1], $wordData[0]);

		//差分表示
		echo "[diff FirstOnly]\n";
		while(list($key, $val) = each($diffFirstOnly)){
			echo $val . "\n";
		}
		echo "[diff SecondOnly]\n";
		while(list($key, $val) = each($diffSecondOnly)){
			echo $val . "\n";
		}
	}
	echo "**************************************************\n";

?>
