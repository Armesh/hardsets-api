<?php

use Illuminate\Database\Seeder;

class ExercisesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('exercises')->delete();
        
        \DB::table('exercises')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'High Incline Dumbbell Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'Ab Crunch Machine',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Ab Roller',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            3 => 
            array (
                'id' => 11,
                'name' => 'Floor Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            4 => 
            array (
                'id' => 17,
                'name' => 'Arnold Dumbbell Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            5 => 
            array (
                'id' => 26,
                'name' => 'Barbell Ab Rollout',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            6 => 
            array (
                'id' => 27,
                'name' => 'Barbell Ab Rollout - On Knees',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            7 => 
            array (
                'id' => 28,
                'name' => 'Barbell Flat Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            8 => 
            array (
                'id' => 29,
                'name' => 'Barbell Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            9 => 
            array (
                'id' => 30,
                'name' => 'Barbell Curls Lying Against An Incline',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            10 => 
            array (
                'id' => 31,
                'name' => 'Barbell Deadlift',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            11 => 
            array (
                'id' => 33,
                'name' => 'Barbell Guillotine Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            12 => 
            array (
                'id' => 34,
                'name' => 'Barbell Hack Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            13 => 
            array (
                'id' => 35,
                'name' => 'Low Incline Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            14 => 
            array (
                'id' => 36,
                'name' => 'Barbell Incline Shoulder Raise',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            15 => 
            array (
                'id' => 37,
                'name' => 'Barbell Lunge',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            16 => 
            array (
                'id' => 38,
                'name' => 'Barbell Rear Delt Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            17 => 
            array (
                'id' => 41,
                'name' => 'Barbell Shoulder Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            18 => 
            array (
                'id' => 42,
                'name' => 'Barbell Shrug',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            19 => 
            array (
                'id' => 43,
                'name' => 'Barbell Shrug Behind The Back',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            20 => 
            array (
                'id' => 44,
                'name' => 'Barbell Side Bend',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            21 => 
            array (
                'id' => 45,
                'name' => 'Barbell Side Split Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            22 => 
            array (
                'id' => 46,
                'name' => 'Barbell Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            23 => 
            array (
                'id' => 48,
                'name' => 'Barbell Step Ups',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            24 => 
            array (
                'id' => 49,
                'name' => 'Barbell Walking Lunge',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            25 => 
            array (
                'id' => 51,
                'name' => 'Bench Dips',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            26 => 
            array (
                'id' => 52,
                'name' => 'Bench Press - With Bands',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            27 => 
            array (
                'id' => 53,
                'name' => 'Bent Over Barbell / Pendly Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            28 => 
            array (
                'id' => 58,
                'name' => 'Bent Over Two-Dumbbell Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            29 => 
            array (
                'id' => 59,
                'name' => 'Bent Over Two-Dumbbell Row With Palms In',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            30 => 
            array (
                'id' => 60,
                'name' => 'Bent Press',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            31 => 
            array (
                'id' => 61,
                'name' => 'Bent-Arm Barbell Pullover',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            32 => 
            array (
                'id' => 62,
                'name' => 'Bent-Arm Dumbbell Pullover',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            33 => 
            array (
                'id' => 63,
                'name' => 'Bent-Knee Hip Raise',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            34 => 
            array (
                'id' => 73,
                'name' => 'Box Squat with Chains',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            35 => 
            array (
                'id' => 74,
                'name' => 'Bradford/Rocky Presses',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            36 => 
            array (
                'id' => 75,
            'name' => 'Butt Lift (Bridge)',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            37 => 
            array (
                'id' => 77,
                'name' => 'Pec Deck Fly',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            38 => 
            array (
                'id' => 78,
                'name' => 'Cable Chest Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            39 => 
            array (
                'id' => 79,
                'name' => 'Cable Crossover',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            40 => 
            array (
                'id' => 80,
                'name' => 'Cable Crunch',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            41 => 
            array (
                'id' => 81,
                'name' => 'Cable Deadlifts',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            42 => 
            array (
                'id' => 82,
                'name' => 'Cable Hammer Curls - Rope Attachment',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            43 => 
            array (
                'id' => 83,
                'name' => 'Cable Hip Adduction',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            44 => 
            array (
                'id' => 84,
                'name' => 'Cable Incline Pushdown',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            45 => 
            array (
                'id' => 85,
                'name' => 'Cable Incline Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            46 => 
            array (
                'id' => 86,
                'name' => 'Cable Internal Rotation',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            47 => 
            array (
                'id' => 87,
                'name' => 'Cable Iron Cross',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            48 => 
            array (
                'id' => 89,
                'name' => 'Cable Lying Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            49 => 
            array (
                'id' => 90,
                'name' => 'Cable One Arm Tricep Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            50 => 
            array (
                'id' => 91,
                'name' => 'Cable Preacher Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            51 => 
            array (
                'id' => 92,
                'name' => 'Bent Over Rear Delt Raise',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            52 => 
            array (
                'id' => 93,
                'name' => 'Cable Reverse Crunch',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            53 => 
            array (
                'id' => 94,
                'name' => 'Cable Rope Overhead Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            54 => 
            array (
                'id' => 95,
                'name' => 'Cable Rope Rear-Delt Rows',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            55 => 
            array (
                'id' => 96,
                'name' => 'Cable Russian Twists',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            56 => 
            array (
                'id' => 97,
                'name' => 'Cable Seated Crunch',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            57 => 
            array (
                'id' => 98,
                'name' => 'Cable Seated Lateral Raise',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            58 => 
            array (
                'id' => 100,
                'name' => 'Cable Shrugs',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            59 => 
            array (
                'id' => 101,
                'name' => 'Cable Wrist Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            60 => 
            array (
                'id' => 102,
                'name' => 'Calf Press',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            61 => 
            array (
                'id' => 103,
                'name' => 'Calf Press On Leg Press Machine',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            62 => 
            array (
                'id' => 106,
                'name' => 'Calf-Machine Shoulder Shrug',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            63 => 
            array (
                'id' => 109,
                'name' => 'Chin Up',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            64 => 
            array (
                'id' => 110,
                'name' => 'Clean and Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            65 => 
            array (
                'id' => 112,
                'name' => 'Close Grip Barbell Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            66 => 
            array (
                'id' => 113,
                'name' => 'Close-Grip Dumbbell Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            67 => 
            array (
                'id' => 114,
                'name' => 'Close-Grip EZ Bar Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            68 => 
            array (
                'id' => 116,
                'name' => 'Close-Grip EZ-Bar Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            69 => 
            array (
                'id' => 117,
                'name' => 'Close-Grip Front Lat Pulldown',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            70 => 
            array (
                'id' => 118,
                'name' => 'Close-Grip Push-Up off of a Dumbbell',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            71 => 
            array (
                'id' => 119,
                'name' => 'Close-Grip Standing Barbell Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            72 => 
            array (
                'id' => 121,
                'name' => 'Concentration Curls',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            73 => 
            array (
                'id' => 127,
                'name' => 'Crunches',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            74 => 
            array (
                'id' => 128,
                'name' => 'Cuban Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            75 => 
            array (
                'id' => 130,
                'name' => 'Decline Barbell Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            76 => 
            array (
                'id' => 131,
                'name' => 'Decline Close-Grip Bench To Skull Crusher',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            77 => 
            array (
                'id' => 132,
                'name' => 'Decline Crunch',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            78 => 
            array (
                'id' => 133,
                'name' => 'Decline Dumbbell Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            79 => 
            array (
                'id' => 134,
                'name' => 'Decline Dumbbell Flyes',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            80 => 
            array (
                'id' => 135,
                'name' => 'Decline Dumbbell Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            81 => 
            array (
                'id' => 136,
                'name' => 'Decline EZ Bar Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            82 => 
            array (
                'id' => 137,
                'name' => 'Decline Oblique Crunch',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            83 => 
            array (
                'id' => 138,
                'name' => 'Decline Push-Up',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            84 => 
            array (
                'id' => 139,
                'name' => 'Decline Reverse Crunch',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            85 => 
            array (
                'id' => 140,
                'name' => 'Decline Smith Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            86 => 
            array (
                'id' => 141,
                'name' => 'Dip Machine',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            87 => 
            array (
                'id' => 142,
                'name' => 'Dips - Chest Version',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            88 => 
            array (
                'id' => 143,
                'name' => 'Dips - Triceps Version',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            89 => 
            array (
                'id' => 144,
                'name' => 'Donkey Calf Raises',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            90 => 
            array (
                'id' => 146,
                'name' => 'Double Kettlebell Jerk',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            91 => 
            array (
                'id' => 147,
                'name' => 'Double Kettlebell Push Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            92 => 
            array (
                'id' => 148,
                'name' => 'Double Kettlebell Snatch',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            93 => 
            array (
                'id' => 149,
                'name' => 'Double Kettlebell Windmill',
                'direction' => 'Pull',
                'mechanics' => 'N/A',
                'video' => NULL,
                'user_id' => 2,
            ),
            94 => 
            array (
                'id' => 151,
                'name' => 'Drag Curl',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            95 => 
            array (
                'id' => 153,
                'name' => 'Flat Dumbbell Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            96 => 
            array (
                'id' => 155,
                'name' => 'Dumbbell Bicep Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            97 => 
            array (
                'id' => 156,
                'name' => 'Dumbbell Clean',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            98 => 
            array (
                'id' => 157,
                'name' => 'Dumbbell Flyes',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            99 => 
            array (
                'id' => 158,
                'name' => 'Dumbbell Incline Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            100 => 
            array (
                'id' => 159,
                'name' => 'Dumbbell Incline Shoulder Raise',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            101 => 
            array (
                'id' => 160,
                'name' => 'Dumbbell Lunges',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            102 => 
            array (
                'id' => 161,
                'name' => 'Dumbbell Lying One-Arm Rear Lateral Raise',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            103 => 
            array (
                'id' => 162,
                'name' => 'Dumbbell Lying Pronation',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            104 => 
            array (
                'id' => 163,
                'name' => 'Dumbbell Lying Rear Lateral Raise',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            105 => 
            array (
                'id' => 164,
                'name' => 'Dumbbell Lying Supination',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            106 => 
            array (
                'id' => 165,
                'name' => 'Dumbbell One-Arm Shoulder Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            107 => 
            array (
                'id' => 166,
                'name' => 'Dumbbell One-Arm Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            108 => 
            array (
                'id' => 167,
                'name' => 'Dumbbell One-Arm Upright Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            109 => 
            array (
                'id' => 168,
                'name' => 'Dumbbell Prone Incline Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            110 => 
            array (
                'id' => 169,
                'name' => 'Dumbbell Raise',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            111 => 
            array (
                'id' => 170,
                'name' => 'Dumbbell Rear Lunge',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            112 => 
            array (
                'id' => 171,
                'name' => 'Dumbbell Scaption',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            113 => 
            array (
                'id' => 173,
                'name' => 'Dumbbell Shoulder Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            114 => 
            array (
                'id' => 174,
                'name' => 'Dumbbell Shrug',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            115 => 
            array (
                'id' => 175,
                'name' => 'Dumbbell Side Bend',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            116 => 
            array (
                'id' => 176,
                'name' => 'Dumbbell Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            117 => 
            array (
                'id' => 178,
                'name' => 'Dumbbell Step Ups',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            118 => 
            array (
                'id' => 179,
                'name' => 'Dumbbell Tricep Extension -Pronated Grip',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            119 => 
            array (
                'id' => 180,
                'name' => 'Elbow to Knee',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            120 => 
            array (
                'id' => 181,
                'name' => 'Elevated Back Lunge',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            121 => 
            array (
                'id' => 182,
                'name' => 'Elevated Cable Rows',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            122 => 
            array (
                'id' => 186,
                'name' => 'External Rotation',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            123 => 
            array (
                'id' => 188,
                'name' => 'External Rotation with Cable',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            124 => 
            array (
                'id' => 189,
                'name' => 'EZ-Bar Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            125 => 
            array (
                'id' => 190,
                'name' => 'Skullcrusher',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            126 => 
            array (
                'id' => 191,
                'name' => 'Face Pull',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            127 => 
            array (
                'id' => 192,
                'name' => 'Finger Curls',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            128 => 
            array (
                'id' => 193,
                'name' => 'Flat Bench Cable Flyes',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            129 => 
            array (
                'id' => 194,
                'name' => 'Flat Bench Leg Pull-In',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            130 => 
            array (
                'id' => 195,
                'name' => 'Flat Bench Lying Leg Raise',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            131 => 
            array (
                'id' => 197,
                'name' => 'Floor Glute-Ham Raise',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            132 => 
            array (
                'id' => 198,
                'name' => 'Flutter Kicks',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            133 => 
            array (
                'id' => 201,
                'name' => 'Front Barbell Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            134 => 
            array (
                'id' => 202,
                'name' => 'Front Barbell Squats To A Bench',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            135 => 
            array (
                'id' => 203,
                'name' => 'Front Cable Raise',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            136 => 
            array (
                'id' => 204,
                'name' => 'Front Dumbbell Raise',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            137 => 
            array (
                'id' => 205,
                'name' => 'Front Incline Dumbbell Raise',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            138 => 
            array (
                'id' => 206,
                'name' => 'Front Plate Raise',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            139 => 
            array (
                'id' => 207,
                'name' => 'Front Raise And Pullover',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            140 => 
            array (
                'id' => 208,
                'name' => 'Front Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            141 => 
            array (
                'id' => 209,
                'name' => 'Front Squats With Two Kettlebells',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            142 => 
            array (
                'id' => 210,
                'name' => 'Front Two-Dumbbell Raise',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            143 => 
            array (
                'id' => 211,
                'name' => 'Lat Pulldown',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            144 => 
            array (
                'id' => 212,
                'name' => 'Gironda Sternum Chins',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            145 => 
            array (
                'id' => 213,
                'name' => 'Glute Kickback',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            146 => 
            array (
                'id' => 214,
                'name' => 'Goblet Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            147 => 
            array (
                'id' => 215,
                'name' => 'Gorilla Chin/Crunch',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            148 => 
            array (
                'id' => 216,
                'name' => 'Machine Hack Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            149 => 
            array (
                'id' => 217,
                'name' => 'Hammer Curls',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            150 => 
            array (
                'id' => 218,
                'name' => 'Hammer Grip Incline DB Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            151 => 
            array (
                'id' => 219,
                'name' => 'Handstand Push-Ups',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            152 => 
            array (
                'id' => 220,
                'name' => 'Hanging Leg Raise',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            153 => 
            array (
                'id' => 221,
                'name' => 'Hanging Pike',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            154 => 
            array (
                'id' => 222,
                'name' => 'High Cable Curls',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            155 => 
            array (
                'id' => 225,
                'name' => 'Hyperextensions',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            156 => 
            array (
                'id' => 226,
                'name' => 'Hyperextensions With No Hyperextension Bench',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            157 => 
            array (
                'id' => 227,
                'name' => 'Seated Overhead Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            158 => 
            array (
                'id' => 228,
                'name' => 'Incline Bench Pull',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            159 => 
            array (
                'id' => 229,
                'name' => 'Incline Cable Chest Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            160 => 
            array (
                'id' => 230,
                'name' => 'Incline Cable Flye',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            161 => 
            array (
                'id' => 231,
                'name' => 'Incline Dumbbell Bench With Palms Facing In',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            162 => 
            array (
                'id' => 232,
                'name' => 'Incline Dumbbell Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            163 => 
            array (
                'id' => 233,
                'name' => 'Incline Dumbbell Flyes',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            164 => 
            array (
                'id' => 235,
                'name' => 'Incline Dumbbell Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            165 => 
            array (
                'id' => 236,
                'name' => 'Incline Hammer Curls',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            166 => 
            array (
                'id' => 237,
                'name' => 'Incline Inner Biceps Curl',
                'direction' => 'N/A',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            167 => 
            array (
                'id' => 238,
                'name' => 'Incline Push-Up',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            168 => 
            array (
                'id' => 239,
                'name' => 'Incline Push-Up Close-Grip',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            169 => 
            array (
                'id' => 240,
                'name' => 'Incline Push-Up Medium',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            170 => 
            array (
                'id' => 241,
                'name' => 'Incline Push-Up Reverse Grip',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            171 => 
            array (
                'id' => 242,
                'name' => 'Incline Push-Up Wide',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            172 => 
            array (
                'id' => 244,
                'name' => 'Inverted Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            173 => 
            array (
                'id' => 245,
                'name' => 'Inverted Row with Straps',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            174 => 
            array (
                'id' => 246,
                'name' => 'Iron Cross',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            175 => 
            array (
                'id' => 249,
                'name' => 'Isometric Wipers',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            176 => 
            array (
                'id' => 252,
                'name' => 'Jefferson Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            177 => 
            array (
                'id' => 253,
                'name' => 'JM Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            178 => 
            array (
                'id' => 254,
                'name' => 'Kettlebell Arnold Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            179 => 
            array (
                'id' => 255,
                'name' => 'Kettlebell Dead Clean',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            180 => 
            array (
                'id' => 256,
                'name' => 'Kettlebell Figure 8',
                'direction' => 'Pull',
                'mechanics' => 'N/A',
                'video' => NULL,
                'user_id' => 2,
            ),
            181 => 
            array (
                'id' => 257,
                'name' => 'Kettlebell Hang Clean',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            182 => 
            array (
                'id' => 258,
                'name' => 'Kettlebell One-Legged Deadlift',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            183 => 
            array (
                'id' => 261,
                'name' => 'Kettlebell Pistol Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            184 => 
            array (
                'id' => 262,
                'name' => 'Kettlebell Seated Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            185 => 
            array (
                'id' => 263,
                'name' => 'Kettlebell Seesaw Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            186 => 
            array (
                'id' => 264,
                'name' => 'Kettlebell Sumo High Pull',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            187 => 
            array (
                'id' => 265,
                'name' => 'Kettlebell Thruster',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            188 => 
            array (
                'id' => 266,
            'name' => 'Kettlebell Turkish Get-Up (Lunge style)',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            189 => 
            array (
                'id' => 268,
                'name' => 'Kettlebell Windmill',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            190 => 
            array (
                'id' => 269,
                'name' => 'Kipping Muscle Up',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            191 => 
            array (
                'id' => 270,
                'name' => 'Knee/Hip Raise On Parallel Bars',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            192 => 
            array (
                'id' => 272,
                'name' => 'Kneeling Cable Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            193 => 
            array (
                'id' => 273,
                'name' => 'Kneeling High Pulley Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            194 => 
            array (
                'id' => 274,
                'name' => 'Kneeling Single-Arm High Pulley Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            195 => 
            array (
                'id' => 275,
                'name' => 'Landmine 180\'s',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            196 => 
            array (
                'id' => 276,
                'name' => 'Landmine Linear Jammer',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            197 => 
            array (
                'id' => 278,
                'name' => 'Leg Extensions',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            198 => 
            array (
                'id' => 279,
                'name' => 'Leg Lift',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            199 => 
            array (
                'id' => 280,
                'name' => 'Leg Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            200 => 
            array (
                'id' => 281,
                'name' => 'Leg Pull-In',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            201 => 
            array (
                'id' => 283,
                'name' => 'Leverage Chest Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            202 => 
            array (
                'id' => 284,
                'name' => 'Leverage Deadlift',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            203 => 
            array (
                'id' => 285,
                'name' => 'Leverage Decline Chest Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            204 => 
            array (
                'id' => 286,
                'name' => 'Leverage High Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            205 => 
            array (
                'id' => 287,
                'name' => 'Leverage Incline Chest Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            206 => 
            array (
                'id' => 288,
            'name' => 'Leverage Low Row (Neutral)',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            207 => 
            array (
                'id' => 290,
                'name' => 'Leverage Shrug',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            208 => 
            array (
                'id' => 291,
                'name' => 'London Bridges',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            209 => 
            array (
                'id' => 292,
                'name' => 'Low Cable Crossover',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            210 => 
            array (
                'id' => 293,
                'name' => 'Low Cable Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            211 => 
            array (
                'id' => 294,
                'name' => 'Low Pulley Row To Neck',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            212 => 
            array (
                'id' => 295,
                'name' => 'Lunge Pass Through',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            213 => 
            array (
                'id' => 296,
                'name' => 'Lunge Sprint',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            214 => 
            array (
                'id' => 297,
                'name' => 'Lying Cable Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            215 => 
            array (
                'id' => 298,
                'name' => 'Lying Cambered Barbell Row',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            216 => 
            array (
                'id' => 299,
                'name' => 'Lying Close-Grip Bar Curl On High Pulley',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            217 => 
            array (
                'id' => 300,
                'name' => 'Lying Close-Grip Barbell Triceps Extension Behind The Head',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            218 => 
            array (
                'id' => 301,
                'name' => 'Lying Close-Grip Barbell Triceps Press To Chin',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            219 => 
            array (
                'id' => 302,
                'name' => 'Lying Dumbbell Tricep Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            220 => 
            array (
                'id' => 305,
                'name' => 'Lying High Bench Barbell Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            221 => 
            array (
                'id' => 306,
                'name' => 'Lying Leg Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            222 => 
            array (
                'id' => 307,
                'name' => 'Lying Machine Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            223 => 
            array (
                'id' => 308,
                'name' => 'Lying One-Arm Lateral Raise',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            224 => 
            array (
                'id' => 309,
                'name' => 'Lying Rear Delt Raise',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            225 => 
            array (
                'id' => 310,
                'name' => 'Lying Supine Dumbbell Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            226 => 
            array (
                'id' => 311,
                'name' => 'Supported T-Bar Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            227 => 
            array (
                'id' => 312,
                'name' => 'Lying Triceps Press',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            228 => 
            array (
                'id' => 313,
                'name' => 'Machine Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            229 => 
            array (
                'id' => 314,
                'name' => 'Machine Bicep Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            230 => 
            array (
                'id' => 315,
                'name' => 'Machine Preacher Curls',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            231 => 
            array (
                'id' => 316,
                'name' => 'Machine Shoulder Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            232 => 
            array (
                'id' => 317,
                'name' => 'Machine Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            233 => 
            array (
                'id' => 318,
                'name' => 'Middle Back Shrug',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            234 => 
            array (
                'id' => 319,
                'name' => 'Mixed Grip Chin',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            235 => 
            array (
                'id' => 320,
                'name' => 'Monster Walk',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            236 => 
            array (
                'id' => 321,
                'name' => 'Muscle Up',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            237 => 
            array (
                'id' => 322,
                'name' => 'Narrow Stance Hack Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            238 => 
            array (
                'id' => 323,
                'name' => 'Narrow Stance Leg Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            239 => 
            array (
                'id' => 324,
                'name' => 'Narrow Stance Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            240 => 
            array (
                'id' => 325,
                'name' => 'Natural Glute Ham Raise',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            241 => 
            array (
                'id' => 327,
                'name' => 'Oblique Crunches',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            242 => 
            array (
                'id' => 328,
                'name' => 'Oblique Crunches - On The Floor',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            243 => 
            array (
                'id' => 329,
                'name' => 'One Arm Chin-Up',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            244 => 
            array (
                'id' => 330,
                'name' => 'One Arm Dumbbell Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            245 => 
            array (
                'id' => 331,
                'name' => 'One Arm Dumbbell Preacher Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            246 => 
            array (
                'id' => 333,
                'name' => 'One Arm Lat Pulldown',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            247 => 
            array (
                'id' => 334,
                'name' => 'One Arm Pronated Dumbbell Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            248 => 
            array (
                'id' => 335,
                'name' => 'One Arm Supinated Dumbbell Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            249 => 
            array (
                'id' => 336,
                'name' => 'One Leg Barbell Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            250 => 
            array (
                'id' => 337,
                'name' => 'Supported One-Arm Dumbbell Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            251 => 
            array (
                'id' => 338,
                'name' => 'One-Arm Flat Bench Dumbbell Flye',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            252 => 
            array (
                'id' => 339,
                'name' => 'One-Arm High-Pulley Cable Side Bends',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            253 => 
            array (
                'id' => 340,
                'name' => 'One-Arm Incline Lateral Raise',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            254 => 
            array (
                'id' => 341,
                'name' => 'One-Arm Kettlebell Clean',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            255 => 
            array (
                'id' => 342,
                'name' => 'One-Arm Kettlebell Clean and Jerk',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            256 => 
            array (
                'id' => 344,
                'name' => 'One-Arm Kettlebell Jerk',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            257 => 
            array (
                'id' => 345,
                'name' => 'One-Arm Kettlebell Military Press To The Side',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            258 => 
            array (
                'id' => 346,
                'name' => 'One-Arm Kettlebell Para Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            259 => 
            array (
                'id' => 347,
                'name' => 'One-Arm Kettlebell Push Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            260 => 
            array (
                'id' => 348,
                'name' => 'One-Arm Kettlebell Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            261 => 
            array (
                'id' => 349,
                'name' => 'One-Arm Kettlebell Snatch',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            262 => 
            array (
                'id' => 350,
                'name' => 'One-Arm Kettlebell Split Jerk',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            263 => 
            array (
                'id' => 351,
                'name' => 'One-Arm Kettlebell Split Snatch',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            264 => 
            array (
                'id' => 352,
                'name' => 'One-Arm Kettlebell Swings',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            265 => 
            array (
                'id' => 353,
                'name' => 'One-Arm Long Bar Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            266 => 
            array (
                'id' => 354,
                'name' => 'One-Arm Medicine Ball Slam',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            267 => 
            array (
                'id' => 355,
                'name' => 'One-Arm Open Palm Kettlebell Clean',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            268 => 
            array (
                'id' => 356,
                'name' => 'One-Arm Overhead Kettlebell Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            269 => 
            array (
                'id' => 357,
                'name' => 'One-Arm Side Deadlift',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            270 => 
            array (
                'id' => 358,
                'name' => 'One-Arm Side Laterals',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            271 => 
            array (
                'id' => 359,
                'name' => 'One-Legged Cable Kickback',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            272 => 
            array (
                'id' => 360,
                'name' => 'Open Palm Kettlebell Clean',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            273 => 
            array (
                'id' => 361,
                'name' => 'Otis-Up',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            274 => 
            array (
                'id' => 362,
                'name' => 'Overhead Cable Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            275 => 
            array (
                'id' => 363,
                'name' => 'Pallof Press',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            276 => 
            array (
                'id' => 365,
                'name' => 'Palms-Down Dumbbell Wrist Curl Over A Bench',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            277 => 
            array (
                'id' => 366,
                'name' => 'Palms-Down Wrist Curl Over A Bench',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            278 => 
            array (
                'id' => 367,
                'name' => 'Palms-Up Barbell Wrist Curl Over A Bench',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            279 => 
            array (
                'id' => 368,
                'name' => 'Palms-Up Dumbbell Wrist Curl Over A Bench',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            280 => 
            array (
                'id' => 369,
                'name' => 'Parallel Bar Dip',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            281 => 
            array (
                'id' => 371,
                'name' => 'Plank',
                'direction' => 'Stat',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            282 => 
            array (
                'id' => 372,
                'name' => 'Plate Pinch',
                'direction' => 'Stat',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            283 => 
            array (
                'id' => 373,
                'name' => 'Plate Twist',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            284 => 
            array (
                'id' => 374,
                'name' => 'Platform Hamstring Slides',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            285 => 
            array (
                'id' => 375,
                'name' => 'Plie Dumbbell Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            286 => 
            array (
                'id' => 376,
                'name' => 'Plyo Kettlebell Pushups',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            287 => 
            array (
                'id' => 377,
                'name' => 'Power Clean',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            288 => 
            array (
                'id' => 378,
                'name' => 'Power Partials',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            289 => 
            array (
                'id' => 379,
                'name' => 'Preacher Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            290 => 
            array (
                'id' => 380,
                'name' => 'Preacher Hammer Dumbbell Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            291 => 
            array (
                'id' => 382,
                'name' => 'Prone Manual Hamstring',
                'direction' => 'Stat',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            292 => 
            array (
                'id' => 383,
                'name' => 'Pull Through',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            293 => 
            array (
                'id' => 384,
                'name' => 'Pullups',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            294 => 
            array (
                'id' => 385,
                'name' => 'Push Up to Side Plank',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            295 => 
            array (
                'id' => 386,
                'name' => 'Push-Up Wide',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            296 => 
            array (
                'id' => 387,
                'name' => 'Push-Ups - Close Triceps Position',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            297 => 
            array (
                'id' => 388,
                'name' => 'Push-Ups With Feet Elevated',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            298 => 
            array (
                'id' => 389,
                'name' => 'Push-Ups With Feet On An Exercise Ball',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            299 => 
            array (
                'id' => 390,
                'name' => 'Pushups',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            300 => 
            array (
                'id' => 391,
            'name' => 'Pushups (Close and Wide Hand Positions)',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            301 => 
            array (
                'id' => 392,
                'name' => 'Reverse Barbell Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            302 => 
            array (
                'id' => 393,
                'name' => 'Reverse Barbell Preacher Curls',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            303 => 
            array (
                'id' => 394,
                'name' => 'Reverse Cable Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            304 => 
            array (
                'id' => 395,
                'name' => 'Reverse Crunch',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            305 => 
            array (
                'id' => 396,
                'name' => 'Reverse Flyes',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            306 => 
            array (
                'id' => 397,
                'name' => 'Reverse Flyes With External Rotation',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            307 => 
            array (
                'id' => 398,
                'name' => 'Reverse Grip Bent-Over Rows',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            308 => 
            array (
                'id' => 399,
                'name' => 'Reverse Grip Triceps Pushdown',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            309 => 
            array (
                'id' => 400,
                'name' => 'Reverse Hyperextension',
                'direction' => 'Pull',
                'mechanics' => 'N/A',
                'video' => NULL,
                'user_id' => 2,
            ),
            310 => 
            array (
                'id' => 401,
                'name' => 'Reverse Machine Flyes',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            311 => 
            array (
                'id' => 402,
                'name' => 'Reverse Plate Curls',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            312 => 
            array (
                'id' => 403,
                'name' => 'Reverse Triceps Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            313 => 
            array (
                'id' => 404,
                'name' => 'Ring Dips',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            314 => 
            array (
                'id' => 406,
                'name' => 'Rocky Pull-Ups/Pulldowns',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            315 => 
            array (
                'id' => 407,
                'name' => 'Romanian Deadlift',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            316 => 
            array (
                'id' => 408,
                'name' => 'Rope Climb',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            317 => 
            array (
                'id' => 409,
                'name' => 'Rope Crunch',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            318 => 
            array (
                'id' => 410,
                'name' => 'Rope Straight-Arm Pulldown',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            319 => 
            array (
                'id' => 411,
                'name' => 'Russian Twist',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            320 => 
            array (
                'id' => 412,
                'name' => 'Scapular Pull-Up',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            321 => 
            array (
                'id' => 414,
                'name' => 'Seated Barbell Military Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            322 => 
            array (
                'id' => 415,
                'name' => 'Seated Barbell Twist',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            323 => 
            array (
                'id' => 416,
                'name' => 'Seated Bent-Over One-Arm Dumbbell Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            324 => 
            array (
                'id' => 417,
                'name' => 'Seated Bent-Over Rear Delt Raise',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            325 => 
            array (
                'id' => 418,
                'name' => 'Seated Bent-Over Two-Arm Dumbbell Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            326 => 
            array (
                'id' => 419,
                'name' => 'Seated Cable Rows',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            327 => 
            array (
                'id' => 421,
                'name' => 'Seated Calf Raise',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            328 => 
            array (
                'id' => 422,
                'name' => 'Seated Close-Grip Concentration Barbell Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            329 => 
            array (
                'id' => 423,
                'name' => 'Seated Dumbbell Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            330 => 
            array (
                'id' => 424,
                'name' => 'Seated Dumbbell Inner Biceps Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            331 => 
            array (
                'id' => 425,
                'name' => 'Seated Dumbbell Palms-Down Wrist Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            332 => 
            array (
                'id' => 426,
                'name' => 'Seated Dumbbell Palms-Up Wrist Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            333 => 
            array (
                'id' => 428,
                'name' => 'Seated Flat Bench Leg Pull-In',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            334 => 
            array (
                'id' => 430,
                'name' => 'Seated Leg Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            335 => 
            array (
                'id' => 431,
                'name' => 'Seated Leg Tucks',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            336 => 
            array (
                'id' => 432,
                'name' => 'Seated One-arm Cable Pulley Rows',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            337 => 
            array (
                'id' => 433,
                'name' => 'Seated One-Arm Dumbbell Palms-Down Wrist Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            338 => 
            array (
                'id' => 434,
                'name' => 'Seated One-Arm Dumbbell Palms-Up Wrist Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            339 => 
            array (
                'id' => 435,
                'name' => 'Seated Palm-Up Barbell Wrist Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            340 => 
            array (
                'id' => 436,
                'name' => 'Seated Palms-Down Barbell Wrist Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            341 => 
            array (
                'id' => 437,
                'name' => 'Seated Side Lateral Raise',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            342 => 
            array (
                'id' => 438,
                'name' => 'Overhead Tricep Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            343 => 
            array (
                'id' => 439,
                'name' => 'Seated Two-Arm Palms-Up Low-Pulley Wrist Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            344 => 
            array (
                'id' => 441,
                'name' => 'Shotgun Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            345 => 
            array (
                'id' => 444,
                'name' => 'Side Jackknife',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            346 => 
            array (
                'id' => 445,
                'name' => 'Side Lateral Raise',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            347 => 
            array (
                'id' => 447,
                'name' => 'Side To Side Chins',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            348 => 
            array (
                'id' => 448,
                'name' => 'Single Dumbbell Raise',
                'direction' => 'N/A',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            349 => 
            array (
                'id' => 449,
                'name' => 'Single Leg Glute Bridge',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            350 => 
            array (
                'id' => 450,
                'name' => 'Single-Arm Cable Crossover',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            351 => 
            array (
                'id' => 451,
                'name' => 'Single-Arm Linear Jammer',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            352 => 
            array (
                'id' => 452,
                'name' => 'Single-Arm Push-Up',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            353 => 
            array (
                'id' => 453,
                'name' => 'Single-Leg High Box Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            354 => 
            array (
                'id' => 454,
                'name' => 'Single-Leg Leg Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            355 => 
            array (
                'id' => 455,
                'name' => 'Sit-Up',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            356 => 
            array (
                'id' => 457,
                'name' => 'Sled Overhead Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            357 => 
            array (
                'id' => 458,
                'name' => 'Sled Reverse Flye',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            358 => 
            array (
                'id' => 459,
                'name' => 'Sled Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            359 => 
            array (
                'id' => 460,
                'name' => 'Smith Incline Shoulder Raise',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            360 => 
            array (
                'id' => 461,
                'name' => 'Smith Machine Behind the Back Shrug',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            361 => 
            array (
                'id' => 462,
                'name' => 'Smith Machine Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            362 => 
            array (
                'id' => 463,
                'name' => 'Smith Machine Bent Over Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            363 => 
            array (
                'id' => 464,
                'name' => 'Smith Machine Calf Raise',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            364 => 
            array (
                'id' => 465,
                'name' => 'Smith Machine Close-Grip Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            365 => 
            array (
                'id' => 466,
                'name' => 'Smith Machine Decline Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            366 => 
            array (
                'id' => 467,
                'name' => 'Smith Machine Hang Power Clean',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            367 => 
            array (
                'id' => 468,
                'name' => 'Smith Machine Hip Raise',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            368 => 
            array (
                'id' => 469,
                'name' => 'Smith Machine Incline Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            369 => 
            array (
                'id' => 470,
                'name' => 'Smith Machine Leg Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            370 => 
            array (
                'id' => 471,
                'name' => 'Smith Machine One-Arm Upright Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            371 => 
            array (
                'id' => 472,
                'name' => 'Smith Machine Shoulder Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            372 => 
            array (
                'id' => 473,
                'name' => 'Smith Machine Pistol Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            373 => 
            array (
                'id' => 475,
                'name' => 'Smith Machine Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            374 => 
            array (
                'id' => 476,
                'name' => 'Smith Machine Stiff-Legged Deadlift',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            375 => 
            array (
                'id' => 477,
                'name' => 'Smith Machine Upright Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            376 => 
            array (
                'id' => 478,
                'name' => 'Smith Single-Leg Split Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            377 => 
            array (
                'id' => 479,
                'name' => 'Snatch Pull',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            378 => 
            array (
                'id' => 482,
                'name' => 'Spell Caster',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            379 => 
            array (
                'id' => 483,
                'name' => 'Spider Crawl',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            380 => 
            array (
                'id' => 484,
                'name' => 'Bracing on Bench Spider Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            381 => 
            array (
                'id' => 485,
                'name' => 'Split Squat with Dumbbells',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            382 => 
            array (
                'id' => 486,
                'name' => 'Squat Jerk',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            383 => 
            array (
                'id' => 487,
                'name' => 'Squat with Plate Movers',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            384 => 
            array (
                'id' => 488,
                'name' => 'Squats - With Bands',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            385 => 
            array (
                'id' => 491,
                'name' => 'Standing Barbell Press Behind Neck',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            386 => 
            array (
                'id' => 492,
                'name' => 'Standing Bent-Over One-Arm Dumbbell Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            387 => 
            array (
                'id' => 493,
                'name' => 'Standing Bent-Over Two-Arm Dumbbell Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            388 => 
            array (
                'id' => 494,
                'name' => 'Standing Biceps Cable Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            389 => 
            array (
                'id' => 495,
                'name' => 'Standing Bradford Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            390 => 
            array (
                'id' => 496,
                'name' => 'Standing Cable Chest Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            391 => 
            array (
                'id' => 497,
                'name' => 'Standing Cable Lift',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            392 => 
            array (
                'id' => 498,
                'name' => 'Standing Cable Wood Chop',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            393 => 
            array (
                'id' => 499,
                'name' => 'Standing Calf Raises',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            394 => 
            array (
                'id' => 500,
                'name' => 'Standing Concentration Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            395 => 
            array (
                'id' => 501,
                'name' => 'Standing Dumbbell Calf Raise',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            396 => 
            array (
                'id' => 502,
                'name' => 'Standing Dumbbell Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            397 => 
            array (
                'id' => 503,
                'name' => 'Standing Dumbbell Reverse Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            398 => 
            array (
                'id' => 504,
                'name' => 'Standing Dumbbell Straight-Arm Front Delt Raise Above Head',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            399 => 
            array (
                'id' => 505,
                'name' => 'Standing Dumbbell Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            400 => 
            array (
                'id' => 506,
                'name' => 'Standing Dumbbell Upright Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            401 => 
            array (
                'id' => 507,
                'name' => 'Standing Front Barbell Raise Over Head',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            402 => 
            array (
                'id' => 508,
                'name' => 'Standing Inner-Biceps Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            403 => 
            array (
                'id' => 509,
                'name' => 'Standing Leg Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            404 => 
            array (
                'id' => 510,
                'name' => 'Standing Low-Pulley Deltoid Raise',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            405 => 
            array (
                'id' => 511,
                'name' => 'Standing Low-Pulley One-Arm Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            406 => 
            array (
                'id' => 512,
                'name' => 'Standing Military Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            407 => 
            array (
                'id' => 513,
                'name' => 'Standing Olympic Plate Hand Squeeze',
                'direction' => 'Stat',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            408 => 
            array (
                'id' => 514,
                'name' => 'Standing One-Arm Cable Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            409 => 
            array (
                'id' => 515,
                'name' => 'Standing One-Arm Dumbbell Curl Over Incline Bench',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            410 => 
            array (
                'id' => 516,
                'name' => 'Standing One-Arm Dumbbell Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            411 => 
            array (
                'id' => 517,
                'name' => 'Standing Overhead Barbell Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            412 => 
            array (
                'id' => 518,
                'name' => 'Standing Palm-In One-Arm Dumbbell Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            413 => 
            array (
                'id' => 519,
                'name' => 'Standing Palms-In Dumbbell Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            414 => 
            array (
                'id' => 520,
                'name' => 'Standing Palms-Up Barbell Behind The Back Wrist Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            415 => 
            array (
                'id' => 521,
                'name' => 'Standing Rope Crunch',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            416 => 
            array (
                'id' => 522,
                'name' => 'Standing Towel Triceps Extension',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            417 => 
            array (
                'id' => 523,
                'name' => 'Step-up with Knee Raise',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            418 => 
            array (
                'id' => 524,
                'name' => 'Stiff Leg Barbell Good Morning',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            419 => 
            array (
                'id' => 525,
                'name' => 'Stiff Legged Barbell Deadlift',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            420 => 
            array (
                'id' => 526,
                'name' => 'Stiff-Legged Dumbbell Deadlift',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            421 => 
            array (
                'id' => 527,
                'name' => 'Straight Bar Bench Mid Rows',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            422 => 
            array (
                'id' => 528,
                'name' => 'Straight Raises on Incline Bench',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            423 => 
            array (
                'id' => 529,
                'name' => 'Straight-Arm Dumbbell Pullover',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            424 => 
            array (
                'id' => 530,
                'name' => 'Straight-Arm Pulldown',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            425 => 
            array (
                'id' => 531,
                'name' => 'Suspended Fallout',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            426 => 
            array (
                'id' => 532,
                'name' => 'Suspended Push-Up',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            427 => 
            array (
                'id' => 533,
                'name' => 'Suspended Reverse Crunch',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            428 => 
            array (
                'id' => 534,
                'name' => 'Suspended Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            429 => 
            array (
                'id' => 535,
                'name' => 'Suspended Split Squat',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            430 => 
            array (
                'id' => 536,
                'name' => 'Svend Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            431 => 
            array (
                'id' => 537,
                'name' => 'T-Bar Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            432 => 
            array (
                'id' => 538,
                'name' => 'Tate Press',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            433 => 
            array (
                'id' => 539,
                'name' => 'Thigh Abductor',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            434 => 
            array (
                'id' => 540,
                'name' => 'Thigh Adductor',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            435 => 
            array (
                'id' => 541,
                'name' => 'Trap Bar Deadlift',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            436 => 
            array (
                'id' => 542,
                'name' => 'Tricep Dumbbell Kickback',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            437 => 
            array (
                'id' => 543,
                'name' => 'Triceps Overhead Extension with Rope',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            438 => 
            array (
                'id' => 544,
                'name' => 'Triceps Pushdown',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            439 => 
            array (
                'id' => 545,
                'name' => 'Triceps Pushdown - Rope Attachment',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            440 => 
            array (
                'id' => 546,
                'name' => 'Triceps Pushdown - V-Bar',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            441 => 
            array (
                'id' => 548,
                'name' => 'Two-Arm Dumbbell Preacher Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            442 => 
            array (
                'id' => 549,
                'name' => 'Two-Arm Kettlebell Clean',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            443 => 
            array (
                'id' => 550,
                'name' => 'Two-Arm Kettlebell Jerk',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            444 => 
            array (
                'id' => 551,
                'name' => 'Two-Arm Kettlebell Military Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            445 => 
            array (
                'id' => 552,
                'name' => 'Two-Arm Kettlebell Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            446 => 
            array (
                'id' => 553,
                'name' => 'Underhand Cable Pulldowns',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            447 => 
            array (
                'id' => 554,
                'name' => 'Barbell  Upright Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            448 => 
            array (
                'id' => 555,
                'name' => 'Upright Cable Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            449 => 
            array (
                'id' => 557,
                'name' => 'V-Bar Lat Pulldowns',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            450 => 
            array (
                'id' => 558,
                'name' => 'V-Bar Pullup',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            451 => 
            array (
                'id' => 559,
                'name' => 'Weighted Ball Hyperextension',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            452 => 
            array (
                'id' => 560,
                'name' => 'Weighted Ball Side Bend',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            453 => 
            array (
                'id' => 561,
                'name' => 'Weighted Bench Dip',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            454 => 
            array (
                'id' => 562,
                'name' => 'Weighted Crunches',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            455 => 
            array (
                'id' => 563,
                'name' => 'Weighted Jump Squat',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            456 => 
            array (
                'id' => 564,
                'name' => 'Weighted Pull Ups',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            457 => 
            array (
                'id' => 565,
                'name' => 'Weighted Sissy Squat',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            458 => 
            array (
                'id' => 567,
                'name' => 'Weighted Squat',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            459 => 
            array (
                'id' => 568,
                'name' => 'Wide Stance Barbell Squat',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            460 => 
            array (
                'id' => 569,
                'name' => 'Wide-Grip Barbell Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            461 => 
            array (
                'id' => 570,
                'name' => 'Wide-Grip Decline Barbell Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            462 => 
            array (
                'id' => 571,
                'name' => 'Wide-Grip Decline Barbell Pullover',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            463 => 
            array (
                'id' => 572,
                'name' => 'Wide-Grip Lat Pulldown',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            464 => 
            array (
                'id' => 573,
                'name' => 'Wide-Grip Pulldown Behind The Neck',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            465 => 
            array (
                'id' => 574,
                'name' => 'Wide-Grip Rear Pull-Up',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            466 => 
            array (
                'id' => 575,
                'name' => 'Wide-Grip Standing Barbell Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            467 => 
            array (
                'id' => 576,
                'name' => 'Wind Sprints',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            468 => 
            array (
                'id' => 578,
                'name' => 'Wrist Rotations with Straight Bar',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            469 => 
            array (
                'id' => 579,
                'name' => 'Zercher Squats',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => NULL,
                'user_id' => 2,
            ),
            470 => 
            array (
                'id' => 580,
                'name' => 'Zottman Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            471 => 
            array (
                'id' => 581,
                'name' => 'Zottman Preacher Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => NULL,
                'user_id' => 2,
            ),
            472 => 
            array (
                'id' => 582,
                'name' => 'One Leg Leg Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            473 => 
            array (
                'id' => 583,
                'name' => 'Lying Hamstrings Curl',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            474 => 
            array (
                'id' => 584,
                'name' => 'Cable Tricep Kickback',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            475 => 
            array (
                'id' => 585,
                'name' => 'Supported T-Bar Row - Underhand Grip',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            476 => 
            array (
                'id' => 586,
                'name' => 'Cable Side Lateral Raise',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            477 => 
            array (
                'id' => 587,
                'name' => 'Barbell Rear Delt Raise',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            478 => 
            array (
                'id' => 588,
                'name' => 'Machine Chest Flyes',
                'direction' => 'Push',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            479 => 
            array (
                'id' => 589,
                'name' => 'Cable Pullover',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            480 => 
            array (
                'id' => 590,
                'name' => 'Dumbbell Lateral Raise',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            481 => 
            array (
                'id' => 591,
                'name' => 'Hammer Strength Isolateral High Row',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            482 => 
            array (
                'id' => 592,
                'name' => 'Hammer Strength Incline Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            483 => 
            array (
                'id' => 593,
                'name' => 'High Incline Dumbbell Bench Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            484 => 
            array (
                'id' => 594,
                'name' => 'Machine Dips - Chest',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            485 => 
            array (
                'id' => 595,
                'name' => 'Low Cable Curls',
                'direction' => 'Pull',
                'mechanics' => 'Isolation',
                'video' => '',
                'user_id' => 2,
            ),
            486 => 
            array (
                'id' => 596,
                'name' => 'Dumbbell Low Incline Bench',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            487 => 
            array (
                'id' => 597,
                'name' => 'BTN Smith Shoulder Press',
                'direction' => 'Push',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
            488 => 
            array (
                'id' => 598,
            'name' => 'Leverage Low Row (Supinated)',
                'direction' => 'Pull',
                'mechanics' => 'Compound',
                'video' => '',
                'user_id' => 2,
            ),
        ));
        
        
    }
}