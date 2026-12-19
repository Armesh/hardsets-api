<?php namespace App\Repositories;

class ExerciseRepository {

    /**
     * number of times an exercise appear in a program
     * @return int
     */
    public function exerCountInProgram(\App\Models\Program $exercise, \App\Models\Program $program) {
        return $program->days()->join('day_exercise', 'day_exercise.day_id', '=', 'day.id')
        ->where('day_exercise.exercise_id', '=', $exercise->id)->count();
    }

    /**
     * number of sets of an exercise in program
     * @return int
     */
    public function exerSetsInProgram(\App\Models\Program $exercise, \App\Models\Program $program) {
        return $program->days()->join('day_exercise', 'day_exercise.day_id', '=', 'day.id')
        ->where('day_exercise.exercise_id', '=', $exercise->id)->sum('sets');
    }

}//ExerciseRepository