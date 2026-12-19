<?php

namespace App\Http\Controllers;

use Redis;

class ChartController extends APIController
{

    public function hardsets($program_id)
    {
        $result = null;
        if(Redis::hgetall('program:' . $program_id)) {
            $result = json_decode(Redis::hgetall('program:' . $program_id)['hardsets']);
        }

        return \Response::success($result);
    }

    public function reps(\App\Models\Program $program)
    {
        return json_decode(Redis::hgetall('program:' . $program_id)['reps']);
        // $muscleSets = ProgramRepository::muscleRepsArr($program);
        // usort($muscleSets, function($a, $b) {
        //     return $a['reps'] < $b['reps'];
        // });
        // return $muscleSets;
    }
}
