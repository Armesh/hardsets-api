<?php namespace App\Repositories;

use Carbon\Carbon;
use App\Models\Muscle;
use App\Models\Program;
use App\Models\Exercise;

class MuscleRepository {

    //Exercises which uses this muscle in a program
    public static function exercisesInProgramUseThisMuscle(Muscle $muscle, Program $program) {
        return $exercises = Exercise::join('exercise_muscle', 'exercise_muscle.exercise_id', '=', 'exercises.id')
        ->where('exercise_muscle.muscle_id','=',$muscle->id)
        ->join('day_exercise', 'day_exercise.exercise_id', '=', 'exercises.id')
        ->join('days', 'day_exercise.day_id', '=', 'days.id')
        ->where('days.program_id', '=', $program->id)
        ->get();
    } //exercisesInProgramUseThisMuscle

    /**
     * Volume for this muscle in program, counts overlap
     * @return float
     */
    public static function volInProgram(Muscle $muscle, Program $program) {
        $vol = 0;
        //Exercises which uses this muscle for this program
        $exercises = self::exercisesInProgramUseThisMuscle($muscle, $program);
        //Loop each exercise
        foreach ($exercises as $exer) {
            //then get the total vol of that exercise in this program for 7 days
            $totalVol = $exer->sets;
            $totalVol = $totalVol/$program->days->count()*7;
            //Then check role of this muscle is primary or secondary for this exercise and calc vol
            if ( $exer->role == 'primary'  ) {
                 $vol += $totalVol;
            }
            else {$vol += $totalVol/2;};
        }
        return round($vol, 1);
    }//volumeInProgram

    /**
     * Volume for this muscle in program, NO overlap
     * @return float
     */
    public static function volInProgramPrimary(Muscle $muscle, Program $program) {
        $vol = 0;
        //Exercises which uses this muscle for this program
        $exercises = self::exercisesInProgramUseThisMuscle($muscle, $program);
        //Loop each exercise
        foreach ($exercises as $exer) {
            //then get the total vol of that exercise in this program for 7 days
            $totalVol = $exer->sets;
            $totalVol = $totalVol/$program->days->count()*7;
            //Then check role of this muscle is primary or secondary for this exercise and colc vol
            if ( $exer->role == 'primary'  ) {
                 $vol += $totalVol;
            }
        }
        return round($vol, 1);
    }//close volumeInProgramPrimary

    /**
     * Reps for this muscle in program, counts overlap
     * @return float
     */
    public static function repsInProgram(Muscle $muscle, Program $program) {
        $vol = 0;
        //Exercises which uses this muscle for this program
        $exercises = self::exercisesInProgramUseThisMuscle($muscle, $program);
        //Loop each exercise
        foreach ($exercises as $exer) {
            //then get the total vol of that exercise in this program
            $totalReps = $exer->reps;
            $totalReps = round($totalReps/$program->days->count(), 1);
            //Then check role of this muscle is primary or secondary for this exercise and colc vol
            if ( $exer->role == 'primary'  ) {
                 $vol += $totalReps;
            }
            else {$vol += $totalReps/2;};
        }
        return $vol;
    }//volumeInProgram





















    // public function repsInProgram(\App\Program $program) {
    //     $repsInProgram = 0;
    //     //Exercises which uses this muscle for this program
    //     $exercises = $this->exercisesInProgramUseThisMuscle($program);

    //     //Loop each exercise
    //     foreach ($exercises as $exer) {
    //         //get the total sets of that exercise in this program
    //         $totalSets = $exer->sets;
    //         $rep_range = explode('-', $exer->rep_range);
    //         $avgRepsPerSet = array_sum($rep_range)/count($rep_range);
    //         $totalReps = $avgRepsPerSet * $totalSets;

    //         //Then check role of this muscle is primary or secondary for this exercise and colc vol
    //         if ( $exer->role == 'primary'  ) {
    //              $repsInProgram += $totalReps;
    //         }
    //         else {$repsInProgram += $totalReps/2;};
    //     }

    //     return $repsInProgram;
    // }//close repsInProgram

}//MuscleRepository