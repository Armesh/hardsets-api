<?php
namespace App\Repositories;

use Carbon\Carbon;
use App\Models\Muscle;
use App\Models\Program;
use App\Models\Exercise;


class ProgramRepository {

    /**
     * Array of volume for each muscle in this program
     * @return Array
     */
    public static function muscleVolArr(Program $program) {
        foreach (Muscle::all() as $muscle) {
            $vol = MuscleRepository::volInProgram($muscle, $program);
            $arr = ['muscle'=> $muscle->name, 'vol' => $vol];
            $allMusclesVol[$muscle->name] = $arr;
        }
        //Sort it by volume
        uasort($allMusclesVol, function($a, $b) {
            return $a['vol'] < $b['vol'];
        });
        return $allMusclesVol;
    }

    /**
     * Array of reps for each muscle in this program
     * @return Array
     */
    public static function muscleRepsArr(Program $program) {
        foreach (Muscle::all() as $muscle) {
            $vol = MuscleRepository::repsInProgram($muscle, $program);
            $arr = ['muscle'=> $muscle->name, 'reps' => $vol];
            $allMusclesReps[$muscle->id] = $arr;
        }
        return $allMusclesReps;
    }

    /**
     * Calculates the total volume in a  progam
     * @return float
     */
    public static function totalVol(Program $program) {
        $allVol = 0;
        foreach (self::muscleVolArr($program) as $muscleSet) {
            $Vol = $muscleSet['vol'];
            $allVol += $Vol;
        }
        return $allVol;
    }

    /**
     * Calculates the total volume in a  progam, but only primary volume with no overlap
     * @return float
     */
    public static function totalVolPrimary() {
        $allVol = 0;
        foreach (self::muscleVolPrimaryOnlyArr($program) as $muscleSet) {
            $Vol = $muscleSet['vol'];
            $allVol += $Vol;
        }
        return $allVol;
    }

    /**
     * Chest:Back ratio for this program from DB
     * @return string
     */
    public static function pushPullRatio(Program $program) {
        $chest = Muscle::where('name','like', 'chest')->first();
        $lats = Muscle::where('name','like', 'lats')->first();
        $middle_back = Muscle::where('name','like', 'middle back')->first();

        $chest_vol = MuscleRepository::volInProgramPrimary($chest, $program);
        $back_vol = MuscleRepository::volInProgramPrimary($lats, $program) + MuscleRepository::volInProgramPrimary($middle_back, $program);

        return ratio($chest_vol, $back_vol);
    }

}//ProgramRepository