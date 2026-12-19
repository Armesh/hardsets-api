<?php



function responseNotif($title, $message = null, $status) {

	if (null === $message) {
		$message = "";
	}

	if ($status == 1) {
		$theme = "lime";
	} else {
		$theme = "ruby";
	}

	return $response_array = [
		'title' => $title,
		'message' => $message,
		'status' => $status,
		'theme' => $theme,
	];
}


function gcd($a, $b) {
    $_a = abs($a);
    $_b = abs($b);

    while ($_b != 0) {

        $remainder = $_a % $_b;
        $_a = $_b;
        $_b = $remainder;   
    }
    return $a;
}

function ratio()
{
	$input = func_get_args();
	$c = func_num_args();
	if($c < 1)
	    return ''; //empty input
	if($c == 1)
	    return $input[0]; //only 1 input
	$gcd = gcd($input[0], $input[1]); //find gcd of inputs

	if($gcd == 0 ) {return 0;}

	for($i = 2; $i < $c; $i++) 
	    $gcd = gcd($gcd, $input[$i]);
	$var = round(($input[0] / $gcd), 2); //init output

	for($i = 1; $i < $c; $i++)
	    $var .= '<b>:</b>' . round(($input[$i] / $gcd), 2); //calc ratio
	return $var; 
}

function generateDateRange(Carbon\Carbon $from, Carbon\Carbon $to)
{
	$interval = new DateInterval('P1D');
	$to->add($interval);
	$daterange = new DatePeriod($from, $interval ,$to);

	$someDates = [];
	foreach($daterange as $date){
		$someDates[] = $date;
	}
	return $someDates;
}

function fillAllBws($bws, $interval) {
	
	//Ensure $bws are latest to oldest
	if(  $bws[0]->date->lt($bws[1]->date) ) {
		$bws = $bws->reverse();
	}
	//get latest date
	$latestBwDate = $bws->first()->date;
	//get earliest bw date
	$earliestBwDate = $bws->last()->date;
	//get behind date needed to make the filed bws
	$backDate = $bws->first()->date->subDays($interval);

	//Check if data is enough
	if($earliestBwDate->gt($backDate) ) {
		return 'Insufficient Data';	
	}

	//get all dates between the latestBw and the required backDate
	$allDates = array_reverse(generateDateRange($backDate, $latestBwDate));





	$filledBws = collect([]);
	$i = 0;
	$lastInteratedBw;
	$lastExistKey;
	foreach ($allDates as $date) {
		//check if bw for this date exist
		$exist = 0;
		foreach ($bws as $key => $bw) {
			if($bw->date == $date) {$exist = 1; $lastExistKey = $key;}		
		}
		if($exist){ //if exist push into $filledBws and store in $lastInteratedBw
			$lastInteratedBw = $bws[$lastExistKey];
			$filledBws->push($lastInteratedBw);
		}
		else { //else make it and push it
			//Get the next closest BW that exist before $lastInteratedBw;
			$nextBw = $bws[$lastExistKey+1];
			//Find the diff and day diff between them, and divide to get diff per day
			$valDiff = $lastInteratedBw->value - $nextBw->value;
			$dayDiff = $lastInteratedBw->date->diffInDays($nextBw->date);  
			$rateOfChange = $valDiff/$dayDiff;
			//Add this diff to the previous bw to get this non-existing days bw
			$newBw = new App\Models\Bodyweight;
			$newBw->value = $lastInteratedBw->value + $rateOfChange;
			$newBw->date = $date->toDateString();
			$filledBws->push($newBw);
		}
			
		$i++;
	}//foreach

	return $filledBws;
}//kl


?>