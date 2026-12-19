<?php

use Illuminate\Database\Seeder;

class ExerciseMuscleTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('exercise_muscle')->delete();
        
        \DB::table('exercise_muscle')->insert(array (
            0 => 
            array (
                'exercise_id' => 2,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            1 => 
            array (
                'exercise_id' => 3,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            2 => 
            array (
                'exercise_id' => 11,
                'muscle_id' => 1,
                'role' => 'secondary',
            ),
            3 => 
            array (
                'exercise_id' => 26,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            4 => 
            array (
                'exercise_id' => 27,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            5 => 
            array (
                'exercise_id' => 44,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            6 => 
            array (
                'exercise_id' => 60,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            7 => 
            array (
                'exercise_id' => 63,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            8 => 
            array (
                'exercise_id' => 80,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            9 => 
            array (
                'exercise_id' => 93,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            10 => 
            array (
                'exercise_id' => 96,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            11 => 
            array (
                'exercise_id' => 97,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            12 => 
            array (
                'exercise_id' => 110,
                'muscle_id' => 1,
                'role' => 'secondary',
            ),
            13 => 
            array (
                'exercise_id' => 118,
                'muscle_id' => 1,
                'role' => 'secondary',
            ),
            14 => 
            array (
                'exercise_id' => 127,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            15 => 
            array (
                'exercise_id' => 132,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            16 => 
            array (
                'exercise_id' => 137,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            17 => 
            array (
                'exercise_id' => 139,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            18 => 
            array (
                'exercise_id' => 149,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            19 => 
            array (
                'exercise_id' => 175,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            20 => 
            array (
                'exercise_id' => 180,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            21 => 
            array (
                'exercise_id' => 194,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            22 => 
            array (
                'exercise_id' => 195,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            23 => 
            array (
                'exercise_id' => 215,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            24 => 
            array (
                'exercise_id' => 220,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            25 => 
            array (
                'exercise_id' => 221,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            26 => 
            array (
                'exercise_id' => 240,
                'muscle_id' => 1,
                'role' => 'secondary',
            ),
            27 => 
            array (
                'exercise_id' => 241,
                'muscle_id' => 1,
                'role' => 'secondary',
            ),
            28 => 
            array (
                'exercise_id' => 242,
                'muscle_id' => 1,
                'role' => 'secondary',
            ),
            29 => 
            array (
                'exercise_id' => 249,
                'muscle_id' => 1,
                'role' => 'secondary',
            ),
            30 => 
            array (
                'exercise_id' => 256,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            31 => 
            array (
                'exercise_id' => 266,
                'muscle_id' => 1,
                'role' => 'secondary',
            ),
            32 => 
            array (
                'exercise_id' => 268,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            33 => 
            array (
                'exercise_id' => 269,
                'muscle_id' => 1,
                'role' => 'secondary',
            ),
            34 => 
            array (
                'exercise_id' => 270,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            35 => 
            array (
                'exercise_id' => 275,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            36 => 
            array (
                'exercise_id' => 276,
                'muscle_id' => 1,
                'role' => 'secondary',
            ),
            37 => 
            array (
                'exercise_id' => 281,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            38 => 
            array (
                'exercise_id' => 321,
                'muscle_id' => 1,
                'role' => 'secondary',
            ),
            39 => 
            array (
                'exercise_id' => 327,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            40 => 
            array (
                'exercise_id' => 328,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            41 => 
            array (
                'exercise_id' => 339,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            42 => 
            array (
                'exercise_id' => 354,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            43 => 
            array (
                'exercise_id' => 357,
                'muscle_id' => 1,
                'role' => 'secondary',
            ),
            44 => 
            array (
                'exercise_id' => 361,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            45 => 
            array (
                'exercise_id' => 363,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            46 => 
            array (
                'exercise_id' => 371,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            47 => 
            array (
                'exercise_id' => 373,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            48 => 
            array (
                'exercise_id' => 375,
                'muscle_id' => 1,
                'role' => 'secondary',
            ),
            49 => 
            array (
                'exercise_id' => 385,
                'muscle_id' => 1,
                'role' => 'secondary',
            ),
            50 => 
            array (
                'exercise_id' => 386,
                'muscle_id' => 1,
                'role' => 'secondary',
            ),
            51 => 
            array (
                'exercise_id' => 395,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            52 => 
            array (
                'exercise_id' => 409,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            53 => 
            array (
                'exercise_id' => 411,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            54 => 
            array (
                'exercise_id' => 415,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            55 => 
            array (
                'exercise_id' => 428,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            56 => 
            array (
                'exercise_id' => 431,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            57 => 
            array (
                'exercise_id' => 444,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            58 => 
            array (
                'exercise_id' => 455,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            59 => 
            array (
                'exercise_id' => 468,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            60 => 
            array (
                'exercise_id' => 482,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            61 => 
            array (
                'exercise_id' => 483,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            62 => 
            array (
                'exercise_id' => 497,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            63 => 
            array (
                'exercise_id' => 498,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            64 => 
            array (
                'exercise_id' => 521,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            65 => 
            array (
                'exercise_id' => 531,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            66 => 
            array (
                'exercise_id' => 533,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            67 => 
            array (
                'exercise_id' => 560,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            68 => 
            array (
                'exercise_id' => 562,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            69 => 
            array (
                'exercise_id' => 576,
                'muscle_id' => 1,
                'role' => 'primary',
            ),
            70 => 
            array (
                'exercise_id' => 29,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            71 => 
            array (
                'exercise_id' => 30,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            72 => 
            array (
                'exercise_id' => 58,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            73 => 
            array (
                'exercise_id' => 59,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            74 => 
            array (
                'exercise_id' => 82,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            75 => 
            array (
                'exercise_id' => 91,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            76 => 
            array (
                'exercise_id' => 95,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            77 => 
            array (
                'exercise_id' => 109,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            78 => 
            array (
                'exercise_id' => 114,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            79 => 
            array (
                'exercise_id' => 119,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            80 => 
            array (
                'exercise_id' => 121,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            81 => 
            array (
                'exercise_id' => 151,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            82 => 
            array (
                'exercise_id' => 155,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            83 => 
            array (
                'exercise_id' => 158,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            84 => 
            array (
                'exercise_id' => 167,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            85 => 
            array (
                'exercise_id' => 168,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            86 => 
            array (
                'exercise_id' => 169,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            87 => 
            array (
                'exercise_id' => 189,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            88 => 
            array (
                'exercise_id' => 212,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            89 => 
            array (
                'exercise_id' => 215,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            90 => 
            array (
                'exercise_id' => 217,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            91 => 
            array (
                'exercise_id' => 222,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            92 => 
            array (
                'exercise_id' => 232,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            93 => 
            array (
                'exercise_id' => 236,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            94 => 
            array (
                'exercise_id' => 237,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            95 => 
            array (
                'exercise_id' => 245,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            96 => 
            array (
                'exercise_id' => 269,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            97 => 
            array (
                'exercise_id' => 273,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            98 => 
            array (
                'exercise_id' => 274,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            99 => 
            array (
                'exercise_id' => 291,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            100 => 
            array (
                'exercise_id' => 294,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            101 => 
            array (
                'exercise_id' => 297,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            102 => 
            array (
                'exercise_id' => 298,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            103 => 
            array (
                'exercise_id' => 299,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            104 => 
            array (
                'exercise_id' => 305,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            105 => 
            array (
                'exercise_id' => 310,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            106 => 
            array (
                'exercise_id' => 314,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            107 => 
            array (
                'exercise_id' => 315,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            108 => 
            array (
                'exercise_id' => 319,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            109 => 
            array (
                'exercise_id' => 321,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            110 => 
            array (
                'exercise_id' => 329,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            111 => 
            array (
                'exercise_id' => 331,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            112 => 
            array (
                'exercise_id' => 333,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            113 => 
            array (
                'exercise_id' => 348,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            114 => 
            array (
                'exercise_id' => 353,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            115 => 
            array (
                'exercise_id' => 362,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            116 => 
            array (
                'exercise_id' => 379,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            117 => 
            array (
                'exercise_id' => 380,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            118 => 
            array (
                'exercise_id' => 392,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            119 => 
            array (
                'exercise_id' => 393,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            120 => 
            array (
                'exercise_id' => 394,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            121 => 
            array (
                'exercise_id' => 398,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            122 => 
            array (
                'exercise_id' => 402,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            123 => 
            array (
                'exercise_id' => 406,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            124 => 
            array (
                'exercise_id' => 408,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            125 => 
            array (
                'exercise_id' => 422,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            126 => 
            array (
                'exercise_id' => 423,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            127 => 
            array (
                'exercise_id' => 424,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            128 => 
            array (
                'exercise_id' => 432,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            129 => 
            array (
                'exercise_id' => 447,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            130 => 
            array (
                'exercise_id' => 459,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            131 => 
            array (
                'exercise_id' => 463,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            132 => 
            array (
                'exercise_id' => 471,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            133 => 
            array (
                'exercise_id' => 484,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            134 => 
            array (
                'exercise_id' => 494,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            135 => 
            array (
                'exercise_id' => 500,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            136 => 
            array (
                'exercise_id' => 503,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            137 => 
            array (
                'exercise_id' => 506,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            138 => 
            array (
                'exercise_id' => 508,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            139 => 
            array (
                'exercise_id' => 513,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            140 => 
            array (
                'exercise_id' => 514,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            141 => 
            array (
                'exercise_id' => 515,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            142 => 
            array (
                'exercise_id' => 527,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            143 => 
            array (
                'exercise_id' => 534,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            144 => 
            array (
                'exercise_id' => 548,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            145 => 
            array (
                'exercise_id' => 552,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            146 => 
            array (
                'exercise_id' => 553,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            147 => 
            array (
                'exercise_id' => 573,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            148 => 
            array (
                'exercise_id' => 574,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            149 => 
            array (
                'exercise_id' => 575,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            150 => 
            array (
                'exercise_id' => 580,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            151 => 
            array (
                'exercise_id' => 581,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            152 => 
            array (
                'exercise_id' => 585,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            153 => 
            array (
                'exercise_id' => 595,
                'muscle_id' => 2,
                'role' => 'primary',
            ),
            154 => 
            array (
                'exercise_id' => 598,
                'muscle_id' => 2,
                'role' => 'secondary',
            ),
            155 => 
            array (
                'exercise_id' => 1,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            156 => 
            array (
                'exercise_id' => 11,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            157 => 
            array (
                'exercise_id' => 28,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            158 => 
            array (
                'exercise_id' => 33,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            159 => 
            array (
                'exercise_id' => 35,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            160 => 
            array (
                'exercise_id' => 36,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            161 => 
            array (
                'exercise_id' => 51,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            162 => 
            array (
                'exercise_id' => 52,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            163 => 
            array (
                'exercise_id' => 61,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            164 => 
            array (
                'exercise_id' => 62,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            165 => 
            array (
                'exercise_id' => 77,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            166 => 
            array (
                'exercise_id' => 78,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            167 => 
            array (
                'exercise_id' => 79,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            168 => 
            array (
                'exercise_id' => 87,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            169 => 
            array (
                'exercise_id' => 112,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            170 => 
            array (
                'exercise_id' => 113,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            171 => 
            array (
                'exercise_id' => 116,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            172 => 
            array (
                'exercise_id' => 118,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            173 => 
            array (
                'exercise_id' => 130,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            174 => 
            array (
                'exercise_id' => 131,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            175 => 
            array (
                'exercise_id' => 133,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            176 => 
            array (
                'exercise_id' => 134,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            177 => 
            array (
                'exercise_id' => 138,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            178 => 
            array (
                'exercise_id' => 140,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            179 => 
            array (
                'exercise_id' => 141,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            180 => 
            array (
                'exercise_id' => 142,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            181 => 
            array (
                'exercise_id' => 143,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            182 => 
            array (
                'exercise_id' => 153,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            183 => 
            array (
                'exercise_id' => 157,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            184 => 
            array (
                'exercise_id' => 193,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            185 => 
            array (
                'exercise_id' => 207,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            186 => 
            array (
                'exercise_id' => 218,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            187 => 
            array (
                'exercise_id' => 229,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            188 => 
            array (
                'exercise_id' => 230,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            189 => 
            array (
                'exercise_id' => 231,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            190 => 
            array (
                'exercise_id' => 233,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            191 => 
            array (
                'exercise_id' => 235,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            192 => 
            array (
                'exercise_id' => 238,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            193 => 
            array (
                'exercise_id' => 239,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            194 => 
            array (
                'exercise_id' => 240,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            195 => 
            array (
                'exercise_id' => 241,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            196 => 
            array (
                'exercise_id' => 242,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            197 => 
            array (
                'exercise_id' => 246,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            198 => 
            array (
                'exercise_id' => 249,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            199 => 
            array (
                'exercise_id' => 253,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            200 => 
            array (
                'exercise_id' => 276,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            201 => 
            array (
                'exercise_id' => 283,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            202 => 
            array (
                'exercise_id' => 285,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            203 => 
            array (
                'exercise_id' => 287,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            204 => 
            array (
                'exercise_id' => 292,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            205 => 
            array (
                'exercise_id' => 302,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            206 => 
            array (
                'exercise_id' => 313,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            207 => 
            array (
                'exercise_id' => 330,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            208 => 
            array (
                'exercise_id' => 338,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            209 => 
            array (
                'exercise_id' => 361,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            210 => 
            array (
                'exercise_id' => 363,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            211 => 
            array (
                'exercise_id' => 369,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            212 => 
            array (
                'exercise_id' => 376,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            213 => 
            array (
                'exercise_id' => 385,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            214 => 
            array (
                'exercise_id' => 386,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            215 => 
            array (
                'exercise_id' => 387,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            216 => 
            array (
                'exercise_id' => 388,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            217 => 
            array (
                'exercise_id' => 389,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            218 => 
            array (
                'exercise_id' => 390,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            219 => 
            array (
                'exercise_id' => 391,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            220 => 
            array (
                'exercise_id' => 403,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            221 => 
            array (
                'exercise_id' => 404,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            222 => 
            array (
                'exercise_id' => 450,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            223 => 
            array (
                'exercise_id' => 451,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            224 => 
            array (
                'exercise_id' => 452,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            225 => 
            array (
                'exercise_id' => 460,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            226 => 
            array (
                'exercise_id' => 462,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            227 => 
            array (
                'exercise_id' => 465,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            228 => 
            array (
                'exercise_id' => 466,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            229 => 
            array (
                'exercise_id' => 469,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            230 => 
            array (
                'exercise_id' => 483,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            231 => 
            array (
                'exercise_id' => 496,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            232 => 
            array (
                'exercise_id' => 511,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            233 => 
            array (
                'exercise_id' => 516,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            234 => 
            array (
                'exercise_id' => 529,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            235 => 
            array (
                'exercise_id' => 531,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            236 => 
            array (
                'exercise_id' => 532,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            237 => 
            array (
                'exercise_id' => 536,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            238 => 
            array (
                'exercise_id' => 538,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            239 => 
            array (
                'exercise_id' => 561,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            240 => 
            array (
                'exercise_id' => 569,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            241 => 
            array (
                'exercise_id' => 570,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            242 => 
            array (
                'exercise_id' => 571,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            243 => 
            array (
                'exercise_id' => 588,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            244 => 
            array (
                'exercise_id' => 592,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            245 => 
            array (
                'exercise_id' => 593,
                'muscle_id' => 4,
                'role' => 'secondary',
            ),
            246 => 
            array (
                'exercise_id' => 594,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            247 => 
            array (
                'exercise_id' => 596,
                'muscle_id' => 4,
                'role' => 'primary',
            ),
            248 => 
            array (
                'exercise_id' => 31,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            249 => 
            array (
                'exercise_id' => 34,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            250 => 
            array (
                'exercise_id' => 37,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            251 => 
            array (
                'exercise_id' => 45,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            252 => 
            array (
                'exercise_id' => 46,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            253 => 
            array (
                'exercise_id' => 48,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            254 => 
            array (
                'exercise_id' => 49,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            255 => 
            array (
                'exercise_id' => 60,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            256 => 
            array (
                'exercise_id' => 73,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            257 => 
            array (
                'exercise_id' => 75,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            258 => 
            array (
                'exercise_id' => 81,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            259 => 
            array (
                'exercise_id' => 110,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            260 => 
            array (
                'exercise_id' => 148,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            261 => 
            array (
                'exercise_id' => 149,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            262 => 
            array (
                'exercise_id' => 156,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            263 => 
            array (
                'exercise_id' => 160,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            264 => 
            array (
                'exercise_id' => 170,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            265 => 
            array (
                'exercise_id' => 176,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            266 => 
            array (
                'exercise_id' => 178,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            267 => 
            array (
                'exercise_id' => 181,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            268 => 
            array (
                'exercise_id' => 197,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            269 => 
            array (
                'exercise_id' => 198,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            270 => 
            array (
                'exercise_id' => 201,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            271 => 
            array (
                'exercise_id' => 202,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            272 => 
            array (
                'exercise_id' => 208,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            273 => 
            array (
                'exercise_id' => 213,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            274 => 
            array (
                'exercise_id' => 214,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            275 => 
            array (
                'exercise_id' => 225,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            276 => 
            array (
                'exercise_id' => 226,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            277 => 
            array (
                'exercise_id' => 246,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            278 => 
            array (
                'exercise_id' => 252,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            279 => 
            array (
                'exercise_id' => 255,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            280 => 
            array (
                'exercise_id' => 256,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            281 => 
            array (
                'exercise_id' => 257,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            282 => 
            array (
                'exercise_id' => 258,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            283 => 
            array (
                'exercise_id' => 261,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            284 => 
            array (
                'exercise_id' => 264,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            285 => 
            array (
                'exercise_id' => 266,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            286 => 
            array (
                'exercise_id' => 268,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            287 => 
            array (
                'exercise_id' => 276,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            288 => 
            array (
                'exercise_id' => 279,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            289 => 
            array (
                'exercise_id' => 280,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            290 => 
            array (
                'exercise_id' => 284,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            291 => 
            array (
                'exercise_id' => 295,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            292 => 
            array (
                'exercise_id' => 296,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            293 => 
            array (
                'exercise_id' => 306,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            294 => 
            array (
                'exercise_id' => 307,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            295 => 
            array (
                'exercise_id' => 322,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            296 => 
            array (
                'exercise_id' => 323,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            297 => 
            array (
                'exercise_id' => 324,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            298 => 
            array (
                'exercise_id' => 325,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            299 => 
            array (
                'exercise_id' => 336,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            300 => 
            array (
                'exercise_id' => 341,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            301 => 
            array (
                'exercise_id' => 349,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            302 => 
            array (
                'exercise_id' => 350,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            303 => 
            array (
                'exercise_id' => 351,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            304 => 
            array (
                'exercise_id' => 352,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            305 => 
            array (
                'exercise_id' => 355,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            306 => 
            array (
                'exercise_id' => 356,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            307 => 
            array (
                'exercise_id' => 357,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            308 => 
            array (
                'exercise_id' => 359,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            309 => 
            array (
                'exercise_id' => 360,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            310 => 
            array (
                'exercise_id' => 374,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            311 => 
            array (
                'exercise_id' => 375,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            312 => 
            array (
                'exercise_id' => 377,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            313 => 
            array (
                'exercise_id' => 382,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            314 => 
            array (
                'exercise_id' => 383,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            315 => 
            array (
                'exercise_id' => 400,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            316 => 
            array (
                'exercise_id' => 407,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            317 => 
            array (
                'exercise_id' => 430,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            318 => 
            array (
                'exercise_id' => 449,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            319 => 
            array (
                'exercise_id' => 453,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            320 => 
            array (
                'exercise_id' => 467,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            321 => 
            array (
                'exercise_id' => 470,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            322 => 
            array (
                'exercise_id' => 473,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            323 => 
            array (
                'exercise_id' => 475,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            324 => 
            array (
                'exercise_id' => 476,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            325 => 
            array (
                'exercise_id' => 478,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            326 => 
            array (
                'exercise_id' => 479,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            327 => 
            array (
                'exercise_id' => 485,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            328 => 
            array (
                'exercise_id' => 486,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            329 => 
            array (
                'exercise_id' => 487,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            330 => 
            array (
                'exercise_id' => 488,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            331 => 
            array (
                'exercise_id' => 509,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            332 => 
            array (
                'exercise_id' => 523,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            333 => 
            array (
                'exercise_id' => 524,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            334 => 
            array (
                'exercise_id' => 525,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            335 => 
            array (
                'exercise_id' => 526,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            336 => 
            array (
                'exercise_id' => 535,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            337 => 
            array (
                'exercise_id' => 540,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            338 => 
            array (
                'exercise_id' => 541,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            339 => 
            array (
                'exercise_id' => 549,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            340 => 
            array (
                'exercise_id' => 559,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            341 => 
            array (
                'exercise_id' => 563,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            342 => 
            array (
                'exercise_id' => 565,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            343 => 
            array (
                'exercise_id' => 567,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            344 => 
            array (
                'exercise_id' => 568,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            345 => 
            array (
                'exercise_id' => 579,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            346 => 
            array (
                'exercise_id' => 582,
                'muscle_id' => 5,
                'role' => 'secondary',
            ),
            347 => 
            array (
                'exercise_id' => 583,
                'muscle_id' => 5,
                'role' => 'primary',
            ),
            348 => 
            array (
                'exercise_id' => 38,
                'muscle_id' => 6,
                'role' => 'secondary',
            ),
            349 => 
            array (
                'exercise_id' => 43,
                'muscle_id' => 6,
                'role' => 'secondary',
            ),
            350 => 
            array (
                'exercise_id' => 53,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            351 => 
            array (
                'exercise_id' => 58,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            352 => 
            array (
                'exercise_id' => 59,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            353 => 
            array (
                'exercise_id' => 61,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            354 => 
            array (
                'exercise_id' => 62,
                'muscle_id' => 6,
                'role' => 'secondary',
            ),
            355 => 
            array (
                'exercise_id' => 84,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            356 => 
            array (
                'exercise_id' => 95,
                'muscle_id' => 6,
                'role' => 'secondary',
            ),
            357 => 
            array (
                'exercise_id' => 109,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            358 => 
            array (
                'exercise_id' => 110,
                'muscle_id' => 6,
                'role' => 'secondary',
            ),
            359 => 
            array (
                'exercise_id' => 117,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            360 => 
            array (
                'exercise_id' => 158,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            361 => 
            array (
                'exercise_id' => 161,
                'muscle_id' => 6,
                'role' => 'secondary',
            ),
            362 => 
            array (
                'exercise_id' => 182,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            363 => 
            array (
                'exercise_id' => 191,
                'muscle_id' => 6,
                'role' => 'secondary',
            ),
            364 => 
            array (
                'exercise_id' => 207,
                'muscle_id' => 6,
                'role' => 'secondary',
            ),
            365 => 
            array (
                'exercise_id' => 211,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            366 => 
            array (
                'exercise_id' => 212,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            367 => 
            array (
                'exercise_id' => 215,
                'muscle_id' => 6,
                'role' => 'secondary',
            ),
            368 => 
            array (
                'exercise_id' => 228,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            369 => 
            array (
                'exercise_id' => 244,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            370 => 
            array (
                'exercise_id' => 245,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            371 => 
            array (
                'exercise_id' => 269,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            372 => 
            array (
                'exercise_id' => 273,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            373 => 
            array (
                'exercise_id' => 274,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            374 => 
            array (
                'exercise_id' => 286,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            375 => 
            array (
                'exercise_id' => 288,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            376 => 
            array (
                'exercise_id' => 291,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            377 => 
            array (
                'exercise_id' => 294,
                'muscle_id' => 6,
                'role' => 'secondary',
            ),
            378 => 
            array (
                'exercise_id' => 298,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            379 => 
            array (
                'exercise_id' => 311,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            380 => 
            array (
                'exercise_id' => 318,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            381 => 
            array (
                'exercise_id' => 319,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            382 => 
            array (
                'exercise_id' => 321,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            383 => 
            array (
                'exercise_id' => 329,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            384 => 
            array (
                'exercise_id' => 333,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            385 => 
            array (
                'exercise_id' => 337,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            386 => 
            array (
                'exercise_id' => 348,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            387 => 
            array (
                'exercise_id' => 353,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            388 => 
            array (
                'exercise_id' => 354,
                'muscle_id' => 6,
                'role' => 'secondary',
            ),
            389 => 
            array (
                'exercise_id' => 377,
                'muscle_id' => 6,
                'role' => 'secondary',
            ),
            390 => 
            array (
                'exercise_id' => 384,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            391 => 
            array (
                'exercise_id' => 398,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            392 => 
            array (
                'exercise_id' => 406,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            393 => 
            array (
                'exercise_id' => 408,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            394 => 
            array (
                'exercise_id' => 410,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            395 => 
            array (
                'exercise_id' => 412,
                'muscle_id' => 6,
                'role' => 'secondary',
            ),
            396 => 
            array (
                'exercise_id' => 419,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            397 => 
            array (
                'exercise_id' => 432,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            398 => 
            array (
                'exercise_id' => 441,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            399 => 
            array (
                'exercise_id' => 447,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            400 => 
            array (
                'exercise_id' => 459,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            401 => 
            array (
                'exercise_id' => 463,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            402 => 
            array (
                'exercise_id' => 527,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            403 => 
            array (
                'exercise_id' => 529,
                'muscle_id' => 6,
                'role' => 'secondary',
            ),
            404 => 
            array (
                'exercise_id' => 530,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            405 => 
            array (
                'exercise_id' => 534,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            406 => 
            array (
                'exercise_id' => 537,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            407 => 
            array (
                'exercise_id' => 552,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            408 => 
            array (
                'exercise_id' => 553,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            409 => 
            array (
                'exercise_id' => 557,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            410 => 
            array (
                'exercise_id' => 558,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            411 => 
            array (
                'exercise_id' => 559,
                'muscle_id' => 6,
                'role' => 'secondary',
            ),
            412 => 
            array (
                'exercise_id' => 564,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            413 => 
            array (
                'exercise_id' => 572,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            414 => 
            array (
                'exercise_id' => 573,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            415 => 
            array (
                'exercise_id' => 574,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            416 => 
            array (
                'exercise_id' => 585,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            417 => 
            array (
                'exercise_id' => 589,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            418 => 
            array (
                'exercise_id' => 591,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            419 => 
            array (
                'exercise_id' => 598,
                'muscle_id' => 6,
                'role' => 'primary',
            ),
            420 => 
            array (
                'exercise_id' => 34,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            421 => 
            array (
                'exercise_id' => 45,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            422 => 
            array (
                'exercise_id' => 48,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            423 => 
            array (
                'exercise_id' => 49,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            424 => 
            array (
                'exercise_id' => 73,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            425 => 
            array (
                'exercise_id' => 102,
                'muscle_id' => 7,
                'role' => 'primary',
            ),
            426 => 
            array (
                'exercise_id' => 103,
                'muscle_id' => 7,
                'role' => 'primary',
            ),
            427 => 
            array (
                'exercise_id' => 110,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            428 => 
            array (
                'exercise_id' => 144,
                'muscle_id' => 7,
                'role' => 'primary',
            ),
            429 => 
            array (
                'exercise_id' => 146,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            430 => 
            array (
                'exercise_id' => 147,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            431 => 
            array (
                'exercise_id' => 156,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            432 => 
            array (
                'exercise_id' => 160,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            433 => 
            array (
                'exercise_id' => 170,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            434 => 
            array (
                'exercise_id' => 176,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            435 => 
            array (
                'exercise_id' => 178,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            436 => 
            array (
                'exercise_id' => 197,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            437 => 
            array (
                'exercise_id' => 201,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            438 => 
            array (
                'exercise_id' => 202,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            439 => 
            array (
                'exercise_id' => 209,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            440 => 
            array (
                'exercise_id' => 214,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            441 => 
            array (
                'exercise_id' => 252,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            442 => 
            array (
                'exercise_id' => 255,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            443 => 
            array (
                'exercise_id' => 257,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            444 => 
            array (
                'exercise_id' => 261,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            445 => 
            array (
                'exercise_id' => 276,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            446 => 
            array (
                'exercise_id' => 295,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            447 => 
            array (
                'exercise_id' => 296,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            448 => 
            array (
                'exercise_id' => 307,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            449 => 
            array (
                'exercise_id' => 322,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            450 => 
            array (
                'exercise_id' => 323,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            451 => 
            array (
                'exercise_id' => 324,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            452 => 
            array (
                'exercise_id' => 325,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            453 => 
            array (
                'exercise_id' => 336,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            454 => 
            array (
                'exercise_id' => 344,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            455 => 
            array (
                'exercise_id' => 347,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            456 => 
            array (
                'exercise_id' => 349,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            457 => 
            array (
                'exercise_id' => 352,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            458 => 
            array (
                'exercise_id' => 356,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            459 => 
            array (
                'exercise_id' => 357,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            460 => 
            array (
                'exercise_id' => 375,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            461 => 
            array (
                'exercise_id' => 377,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            462 => 
            array (
                'exercise_id' => 400,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            463 => 
            array (
                'exercise_id' => 421,
                'muscle_id' => 7,
                'role' => 'primary',
            ),
            464 => 
            array (
                'exercise_id' => 464,
                'muscle_id' => 7,
                'role' => 'primary',
            ),
            465 => 
            array (
                'exercise_id' => 470,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            466 => 
            array (
                'exercise_id' => 473,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            467 => 
            array (
                'exercise_id' => 478,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            468 => 
            array (
                'exercise_id' => 479,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            469 => 
            array (
                'exercise_id' => 486,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            470 => 
            array (
                'exercise_id' => 487,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            471 => 
            array (
                'exercise_id' => 488,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            472 => 
            array (
                'exercise_id' => 499,
                'muscle_id' => 7,
                'role' => 'primary',
            ),
            473 => 
            array (
                'exercise_id' => 501,
                'muscle_id' => 7,
                'role' => 'primary',
            ),
            474 => 
            array (
                'exercise_id' => 535,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            475 => 
            array (
                'exercise_id' => 549,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            476 => 
            array (
                'exercise_id' => 550,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            477 => 
            array (
                'exercise_id' => 563,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            478 => 
            array (
                'exercise_id' => 565,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            479 => 
            array (
                'exercise_id' => 567,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            480 => 
            array (
                'exercise_id' => 568,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            481 => 
            array (
                'exercise_id' => 579,
                'muscle_id' => 7,
                'role' => 'secondary',
            ),
            482 => 
            array (
                'exercise_id' => 1,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            483 => 
            array (
                'exercise_id' => 11,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            484 => 
            array (
                'exercise_id' => 17,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            485 => 
            array (
                'exercise_id' => 28,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            486 => 
            array (
                'exercise_id' => 33,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            487 => 
            array (
                'exercise_id' => 35,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            488 => 
            array (
                'exercise_id' => 41,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            489 => 
            array (
                'exercise_id' => 51,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            490 => 
            array (
                'exercise_id' => 52,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            491 => 
            array (
                'exercise_id' => 60,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            492 => 
            array (
                'exercise_id' => 61,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            493 => 
            array (
                'exercise_id' => 62,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            494 => 
            array (
                'exercise_id' => 74,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            495 => 
            array (
                'exercise_id' => 78,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            496 => 
            array (
                'exercise_id' => 85,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            497 => 
            array (
                'exercise_id' => 89,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            498 => 
            array (
                'exercise_id' => 90,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            499 => 
            array (
                'exercise_id' => 94,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
        ));
        \DB::table('exercise_muscle')->insert(array (
            0 => 
            array (
                'exercise_id' => 110,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            1 => 
            array (
                'exercise_id' => 112,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            2 => 
            array (
                'exercise_id' => 113,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            3 => 
            array (
                'exercise_id' => 116,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            4 => 
            array (
                'exercise_id' => 118,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            5 => 
            array (
                'exercise_id' => 130,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            6 => 
            array (
                'exercise_id' => 131,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            7 => 
            array (
                'exercise_id' => 133,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            8 => 
            array (
                'exercise_id' => 135,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            9 => 
            array (
                'exercise_id' => 136,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            10 => 
            array (
                'exercise_id' => 138,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            11 => 
            array (
                'exercise_id' => 140,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            12 => 
            array (
                'exercise_id' => 141,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            13 => 
            array (
                'exercise_id' => 142,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            14 => 
            array (
                'exercise_id' => 143,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            15 => 
            array (
                'exercise_id' => 146,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            16 => 
            array (
                'exercise_id' => 147,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            17 => 
            array (
                'exercise_id' => 149,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            18 => 
            array (
                'exercise_id' => 153,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            19 => 
            array (
                'exercise_id' => 159,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            20 => 
            array (
                'exercise_id' => 165,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            21 => 
            array (
                'exercise_id' => 166,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            22 => 
            array (
                'exercise_id' => 173,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            23 => 
            array (
                'exercise_id' => 179,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            24 => 
            array (
                'exercise_id' => 190,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            25 => 
            array (
                'exercise_id' => 207,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            26 => 
            array (
                'exercise_id' => 218,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            27 => 
            array (
                'exercise_id' => 219,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            28 => 
            array (
                'exercise_id' => 227,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            29 => 
            array (
                'exercise_id' => 229,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            30 => 
            array (
                'exercise_id' => 231,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            31 => 
            array (
                'exercise_id' => 235,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            32 => 
            array (
                'exercise_id' => 238,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            33 => 
            array (
                'exercise_id' => 239,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            34 => 
            array (
                'exercise_id' => 240,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            35 => 
            array (
                'exercise_id' => 241,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            36 => 
            array (
                'exercise_id' => 242,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            37 => 
            array (
                'exercise_id' => 249,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            38 => 
            array (
                'exercise_id' => 253,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            39 => 
            array (
                'exercise_id' => 254,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            40 => 
            array (
                'exercise_id' => 262,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            41 => 
            array (
                'exercise_id' => 263,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            42 => 
            array (
                'exercise_id' => 265,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            43 => 
            array (
                'exercise_id' => 266,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            44 => 
            array (
                'exercise_id' => 268,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            45 => 
            array (
                'exercise_id' => 269,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            46 => 
            array (
                'exercise_id' => 272,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            47 => 
            array (
                'exercise_id' => 276,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            48 => 
            array (
                'exercise_id' => 283,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            49 => 
            array (
                'exercise_id' => 285,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            50 => 
            array (
                'exercise_id' => 287,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            51 => 
            array (
                'exercise_id' => 293,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            52 => 
            array (
                'exercise_id' => 300,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            53 => 
            array (
                'exercise_id' => 301,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            54 => 
            array (
                'exercise_id' => 302,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            55 => 
            array (
                'exercise_id' => 312,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            56 => 
            array (
                'exercise_id' => 313,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            57 => 
            array (
                'exercise_id' => 316,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            58 => 
            array (
                'exercise_id' => 317,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            59 => 
            array (
                'exercise_id' => 321,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            60 => 
            array (
                'exercise_id' => 330,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            61 => 
            array (
                'exercise_id' => 334,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            62 => 
            array (
                'exercise_id' => 335,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            63 => 
            array (
                'exercise_id' => 344,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            64 => 
            array (
                'exercise_id' => 345,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            65 => 
            array (
                'exercise_id' => 346,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            66 => 
            array (
                'exercise_id' => 347,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            67 => 
            array (
                'exercise_id' => 349,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            68 => 
            array (
                'exercise_id' => 350,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            69 => 
            array (
                'exercise_id' => 361,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            70 => 
            array (
                'exercise_id' => 363,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            71 => 
            array (
                'exercise_id' => 369,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            72 => 
            array (
                'exercise_id' => 376,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            73 => 
            array (
                'exercise_id' => 377,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            74 => 
            array (
                'exercise_id' => 385,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            75 => 
            array (
                'exercise_id' => 386,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            76 => 
            array (
                'exercise_id' => 387,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            77 => 
            array (
                'exercise_id' => 388,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            78 => 
            array (
                'exercise_id' => 389,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            79 => 
            array (
                'exercise_id' => 390,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            80 => 
            array (
                'exercise_id' => 391,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            81 => 
            array (
                'exercise_id' => 399,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            82 => 
            array (
                'exercise_id' => 403,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            83 => 
            array (
                'exercise_id' => 404,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            84 => 
            array (
                'exercise_id' => 414,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            85 => 
            array (
                'exercise_id' => 416,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            86 => 
            array (
                'exercise_id' => 418,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            87 => 
            array (
                'exercise_id' => 438,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            88 => 
            array (
                'exercise_id' => 451,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            89 => 
            array (
                'exercise_id' => 452,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            90 => 
            array (
                'exercise_id' => 457,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            91 => 
            array (
                'exercise_id' => 462,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            92 => 
            array (
                'exercise_id' => 465,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            93 => 
            array (
                'exercise_id' => 466,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            94 => 
            array (
                'exercise_id' => 469,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            95 => 
            array (
                'exercise_id' => 472,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            96 => 
            array (
                'exercise_id' => 483,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            97 => 
            array (
                'exercise_id' => 486,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            98 => 
            array (
                'exercise_id' => 491,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            99 => 
            array (
                'exercise_id' => 492,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            100 => 
            array (
                'exercise_id' => 493,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            101 => 
            array (
                'exercise_id' => 495,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            102 => 
            array (
                'exercise_id' => 496,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            103 => 
            array (
                'exercise_id' => 502,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            104 => 
            array (
                'exercise_id' => 505,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            105 => 
            array (
                'exercise_id' => 511,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            106 => 
            array (
                'exercise_id' => 512,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            107 => 
            array (
                'exercise_id' => 516,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            108 => 
            array (
                'exercise_id' => 517,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            109 => 
            array (
                'exercise_id' => 518,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            110 => 
            array (
                'exercise_id' => 519,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            111 => 
            array (
                'exercise_id' => 522,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            112 => 
            array (
                'exercise_id' => 529,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            113 => 
            array (
                'exercise_id' => 532,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            114 => 
            array (
                'exercise_id' => 536,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            115 => 
            array (
                'exercise_id' => 538,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            116 => 
            array (
                'exercise_id' => 542,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            117 => 
            array (
                'exercise_id' => 543,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            118 => 
            array (
                'exercise_id' => 544,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            119 => 
            array (
                'exercise_id' => 545,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            120 => 
            array (
                'exercise_id' => 546,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            121 => 
            array (
                'exercise_id' => 550,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            122 => 
            array (
                'exercise_id' => 551,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            123 => 
            array (
                'exercise_id' => 561,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            124 => 
            array (
                'exercise_id' => 569,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            125 => 
            array (
                'exercise_id' => 570,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            126 => 
            array (
                'exercise_id' => 571,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            127 => 
            array (
                'exercise_id' => 584,
                'muscle_id' => 10,
                'role' => 'primary',
            ),
            128 => 
            array (
                'exercise_id' => 592,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            129 => 
            array (
                'exercise_id' => 593,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            130 => 
            array (
                'exercise_id' => 594,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            131 => 
            array (
                'exercise_id' => 596,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            132 => 
            array (
                'exercise_id' => 597,
                'muscle_id' => 10,
                'role' => 'secondary',
            ),
            133 => 
            array (
                'exercise_id' => 26,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            134 => 
            array (
                'exercise_id' => 27,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            135 => 
            array (
                'exercise_id' => 31,
                'muscle_id' => 11,
                'role' => 'primary',
            ),
            136 => 
            array (
                'exercise_id' => 44,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            137 => 
            array (
                'exercise_id' => 45,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            138 => 
            array (
                'exercise_id' => 46,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            139 => 
            array (
                'exercise_id' => 53,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            140 => 
            array (
                'exercise_id' => 60,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            141 => 
            array (
                'exercise_id' => 73,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            142 => 
            array (
                'exercise_id' => 81,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            143 => 
            array (
                'exercise_id' => 110,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            144 => 
            array (
                'exercise_id' => 156,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            145 => 
            array (
                'exercise_id' => 176,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            146 => 
            array (
                'exercise_id' => 225,
                'muscle_id' => 11,
                'role' => 'primary',
            ),
            147 => 
            array (
                'exercise_id' => 226,
                'muscle_id' => 11,
                'role' => 'primary',
            ),
            148 => 
            array (
                'exercise_id' => 246,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            149 => 
            array (
                'exercise_id' => 252,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            150 => 
            array (
                'exercise_id' => 255,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            151 => 
            array (
                'exercise_id' => 257,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            152 => 
            array (
                'exercise_id' => 258,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            153 => 
            array (
                'exercise_id' => 275,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            154 => 
            array (
                'exercise_id' => 324,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            155 => 
            array (
                'exercise_id' => 325,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            156 => 
            array (
                'exercise_id' => 341,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            157 => 
            array (
                'exercise_id' => 349,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            158 => 
            array (
                'exercise_id' => 352,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            159 => 
            array (
                'exercise_id' => 355,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            160 => 
            array (
                'exercise_id' => 357,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            161 => 
            array (
                'exercise_id' => 360,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            162 => 
            array (
                'exercise_id' => 377,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            163 => 
            array (
                'exercise_id' => 383,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            164 => 
            array (
                'exercise_id' => 407,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            165 => 
            array (
                'exercise_id' => 411,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            166 => 
            array (
                'exercise_id' => 467,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            167 => 
            array (
                'exercise_id' => 475,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            168 => 
            array (
                'exercise_id' => 476,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            169 => 
            array (
                'exercise_id' => 479,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            170 => 
            array (
                'exercise_id' => 488,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            171 => 
            array (
                'exercise_id' => 524,
                'muscle_id' => 11,
                'role' => 'primary',
            ),
            172 => 
            array (
                'exercise_id' => 525,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            173 => 
            array (
                'exercise_id' => 526,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            174 => 
            array (
                'exercise_id' => 531,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            175 => 
            array (
                'exercise_id' => 537,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            176 => 
            array (
                'exercise_id' => 549,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            177 => 
            array (
                'exercise_id' => 559,
                'muscle_id' => 11,
                'role' => 'primary',
            ),
            178 => 
            array (
                'exercise_id' => 563,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            179 => 
            array (
                'exercise_id' => 568,
                'muscle_id' => 11,
                'role' => 'secondary',
            ),
            180 => 
            array (
                'exercise_id' => 34,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            181 => 
            array (
                'exercise_id' => 37,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            182 => 
            array (
                'exercise_id' => 45,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            183 => 
            array (
                'exercise_id' => 46,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            184 => 
            array (
                'exercise_id' => 48,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            185 => 
            array (
                'exercise_id' => 49,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            186 => 
            array (
                'exercise_id' => 60,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            187 => 
            array (
                'exercise_id' => 73,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            188 => 
            array (
                'exercise_id' => 81,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            189 => 
            array (
                'exercise_id' => 83,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            190 => 
            array (
                'exercise_id' => 110,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            191 => 
            array (
                'exercise_id' => 146,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            192 => 
            array (
                'exercise_id' => 147,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            193 => 
            array (
                'exercise_id' => 148,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            194 => 
            array (
                'exercise_id' => 156,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            195 => 
            array (
                'exercise_id' => 160,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            196 => 
            array (
                'exercise_id' => 170,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            197 => 
            array (
                'exercise_id' => 176,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            198 => 
            array (
                'exercise_id' => 178,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            199 => 
            array (
                'exercise_id' => 181,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            200 => 
            array (
                'exercise_id' => 201,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            201 => 
            array (
                'exercise_id' => 202,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            202 => 
            array (
                'exercise_id' => 208,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            203 => 
            array (
                'exercise_id' => 209,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            204 => 
            array (
                'exercise_id' => 214,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            205 => 
            array (
                'exercise_id' => 216,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            206 => 
            array (
                'exercise_id' => 246,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            207 => 
            array (
                'exercise_id' => 252,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            208 => 
            array (
                'exercise_id' => 255,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            209 => 
            array (
                'exercise_id' => 261,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            210 => 
            array (
                'exercise_id' => 264,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            211 => 
            array (
                'exercise_id' => 265,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            212 => 
            array (
                'exercise_id' => 266,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            213 => 
            array (
                'exercise_id' => 276,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            214 => 
            array (
                'exercise_id' => 278,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            215 => 
            array (
                'exercise_id' => 280,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            216 => 
            array (
                'exercise_id' => 284,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            217 => 
            array (
                'exercise_id' => 295,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            218 => 
            array (
                'exercise_id' => 296,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            219 => 
            array (
                'exercise_id' => 307,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            220 => 
            array (
                'exercise_id' => 322,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            221 => 
            array (
                'exercise_id' => 323,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            222 => 
            array (
                'exercise_id' => 324,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            223 => 
            array (
                'exercise_id' => 336,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            224 => 
            array (
                'exercise_id' => 344,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            225 => 
            array (
                'exercise_id' => 347,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            226 => 
            array (
                'exercise_id' => 350,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            227 => 
            array (
                'exercise_id' => 351,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            228 => 
            array (
                'exercise_id' => 355,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            229 => 
            array (
                'exercise_id' => 356,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            230 => 
            array (
                'exercise_id' => 357,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            231 => 
            array (
                'exercise_id' => 360,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            232 => 
            array (
                'exercise_id' => 375,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            233 => 
            array (
                'exercise_id' => 377,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            234 => 
            array (
                'exercise_id' => 453,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            235 => 
            array (
                'exercise_id' => 454,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            236 => 
            array (
                'exercise_id' => 467,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            237 => 
            array (
                'exercise_id' => 470,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            238 => 
            array (
                'exercise_id' => 473,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            239 => 
            array (
                'exercise_id' => 475,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            240 => 
            array (
                'exercise_id' => 478,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            241 => 
            array (
                'exercise_id' => 479,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            242 => 
            array (
                'exercise_id' => 485,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            243 => 
            array (
                'exercise_id' => 486,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            244 => 
            array (
                'exercise_id' => 487,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            245 => 
            array (
                'exercise_id' => 488,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            246 => 
            array (
                'exercise_id' => 523,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            247 => 
            array (
                'exercise_id' => 535,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            248 => 
            array (
                'exercise_id' => 541,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            249 => 
            array (
                'exercise_id' => 550,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            250 => 
            array (
                'exercise_id' => 563,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            251 => 
            array (
                'exercise_id' => 565,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            252 => 
            array (
                'exercise_id' => 567,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            253 => 
            array (
                'exercise_id' => 568,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            254 => 
            array (
                'exercise_id' => 579,
                'muscle_id' => 12,
                'role' => 'primary',
            ),
            255 => 
            array (
                'exercise_id' => 582,
                'muscle_id' => 12,
                'role' => 'secondary',
            ),
            256 => 
            array (
                'exercise_id' => 31,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            257 => 
            array (
                'exercise_id' => 42,
                'muscle_id' => 13,
                'role' => 'primary',
            ),
            258 => 
            array (
                'exercise_id' => 43,
                'muscle_id' => 13,
                'role' => 'primary',
            ),
            259 => 
            array (
                'exercise_id' => 53,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            260 => 
            array (
                'exercise_id' => 100,
                'muscle_id' => 13,
                'role' => 'primary',
            ),
            261 => 
            array (
                'exercise_id' => 106,
                'muscle_id' => 13,
                'role' => 'primary',
            ),
            262 => 
            array (
                'exercise_id' => 110,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            263 => 
            array (
                'exercise_id' => 128,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            264 => 
            array (
                'exercise_id' => 156,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            265 => 
            array (
                'exercise_id' => 167,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            266 => 
            array (
                'exercise_id' => 171,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            267 => 
            array (
                'exercise_id' => 174,
                'muscle_id' => 13,
                'role' => 'primary',
            ),
            268 => 
            array (
                'exercise_id' => 182,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            269 => 
            array (
                'exercise_id' => 246,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            270 => 
            array (
                'exercise_id' => 252,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            271 => 
            array (
                'exercise_id' => 255,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            272 => 
            array (
                'exercise_id' => 257,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            273 => 
            array (
                'exercise_id' => 264,
                'muscle_id' => 13,
                'role' => 'primary',
            ),
            274 => 
            array (
                'exercise_id' => 269,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            275 => 
            array (
                'exercise_id' => 286,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            276 => 
            array (
                'exercise_id' => 288,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            277 => 
            array (
                'exercise_id' => 290,
                'muscle_id' => 13,
                'role' => 'primary',
            ),
            278 => 
            array (
                'exercise_id' => 294,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            279 => 
            array (
                'exercise_id' => 298,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            280 => 
            array (
                'exercise_id' => 311,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            281 => 
            array (
                'exercise_id' => 321,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            282 => 
            array (
                'exercise_id' => 341,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            283 => 
            array (
                'exercise_id' => 349,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            284 => 
            array (
                'exercise_id' => 357,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            285 => 
            array (
                'exercise_id' => 377,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            286 => 
            array (
                'exercise_id' => 407,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            287 => 
            array (
                'exercise_id' => 412,
                'muscle_id' => 13,
                'role' => 'primary',
            ),
            288 => 
            array (
                'exercise_id' => 432,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            289 => 
            array (
                'exercise_id' => 448,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            290 => 
            array (
                'exercise_id' => 461,
                'muscle_id' => 13,
                'role' => 'primary',
            ),
            291 => 
            array (
                'exercise_id' => 467,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            292 => 
            array (
                'exercise_id' => 471,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            293 => 
            array (
                'exercise_id' => 479,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            294 => 
            array (
                'exercise_id' => 506,
                'muscle_id' => 13,
                'role' => 'primary',
            ),
            295 => 
            array (
                'exercise_id' => 528,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            296 => 
            array (
                'exercise_id' => 549,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            297 => 
            array (
                'exercise_id' => 554,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            298 => 
            array (
                'exercise_id' => 555,
                'muscle_id' => 13,
                'role' => 'primary',
            ),
            299 => 
            array (
                'exercise_id' => 585,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            300 => 
            array (
                'exercise_id' => 587,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            301 => 
            array (
                'exercise_id' => 598,
                'muscle_id' => 13,
                'role' => 'secondary',
            ),
            302 => 
            array (
                'exercise_id' => 31,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            303 => 
            array (
                'exercise_id' => 37,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            304 => 
            array (
                'exercise_id' => 46,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            305 => 
            array (
                'exercise_id' => 48,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            306 => 
            array (
                'exercise_id' => 49,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            307 => 
            array (
                'exercise_id' => 60,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            308 => 
            array (
                'exercise_id' => 73,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            309 => 
            array (
                'exercise_id' => 75,
                'muscle_id' => 15,
                'role' => 'primary',
            ),
            310 => 
            array (
                'exercise_id' => 81,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            311 => 
            array (
                'exercise_id' => 110,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            312 => 
            array (
                'exercise_id' => 148,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            313 => 
            array (
                'exercise_id' => 149,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            314 => 
            array (
                'exercise_id' => 156,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            315 => 
            array (
                'exercise_id' => 160,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            316 => 
            array (
                'exercise_id' => 170,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            317 => 
            array (
                'exercise_id' => 176,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            318 => 
            array (
                'exercise_id' => 178,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            319 => 
            array (
                'exercise_id' => 181,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            320 => 
            array (
                'exercise_id' => 197,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            321 => 
            array (
                'exercise_id' => 198,
                'muscle_id' => 15,
                'role' => 'primary',
            ),
            322 => 
            array (
                'exercise_id' => 201,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            323 => 
            array (
                'exercise_id' => 202,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            324 => 
            array (
                'exercise_id' => 208,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            325 => 
            array (
                'exercise_id' => 209,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            326 => 
            array (
                'exercise_id' => 213,
                'muscle_id' => 15,
                'role' => 'primary',
            ),
            327 => 
            array (
                'exercise_id' => 214,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            328 => 
            array (
                'exercise_id' => 216,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            329 => 
            array (
                'exercise_id' => 225,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            330 => 
            array (
                'exercise_id' => 226,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            331 => 
            array (
                'exercise_id' => 246,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            332 => 
            array (
                'exercise_id' => 252,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            333 => 
            array (
                'exercise_id' => 255,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            334 => 
            array (
                'exercise_id' => 257,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            335 => 
            array (
                'exercise_id' => 258,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            336 => 
            array (
                'exercise_id' => 261,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            337 => 
            array (
                'exercise_id' => 264,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            338 => 
            array (
                'exercise_id' => 268,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            339 => 
            array (
                'exercise_id' => 275,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            340 => 
            array (
                'exercise_id' => 279,
                'muscle_id' => 15,
                'role' => 'primary',
            ),
            341 => 
            array (
                'exercise_id' => 280,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            342 => 
            array (
                'exercise_id' => 284,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            343 => 
            array (
                'exercise_id' => 295,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            344 => 
            array (
                'exercise_id' => 296,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            345 => 
            array (
                'exercise_id' => 307,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            346 => 
            array (
                'exercise_id' => 322,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            347 => 
            array (
                'exercise_id' => 323,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            348 => 
            array (
                'exercise_id' => 324,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            349 => 
            array (
                'exercise_id' => 325,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            350 => 
            array (
                'exercise_id' => 336,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            351 => 
            array (
                'exercise_id' => 341,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            352 => 
            array (
                'exercise_id' => 349,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            353 => 
            array (
                'exercise_id' => 350,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            354 => 
            array (
                'exercise_id' => 352,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            355 => 
            array (
                'exercise_id' => 355,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            356 => 
            array (
                'exercise_id' => 356,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            357 => 
            array (
                'exercise_id' => 357,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            358 => 
            array (
                'exercise_id' => 359,
                'muscle_id' => 15,
                'role' => 'primary',
            ),
            359 => 
            array (
                'exercise_id' => 360,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            360 => 
            array (
                'exercise_id' => 374,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            361 => 
            array (
                'exercise_id' => 375,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            362 => 
            array (
                'exercise_id' => 377,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            363 => 
            array (
                'exercise_id' => 383,
                'muscle_id' => 15,
                'role' => 'primary',
            ),
            364 => 
            array (
                'exercise_id' => 400,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            365 => 
            array (
                'exercise_id' => 407,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            366 => 
            array (
                'exercise_id' => 449,
                'muscle_id' => 15,
                'role' => 'primary',
            ),
            367 => 
            array (
                'exercise_id' => 453,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            368 => 
            array (
                'exercise_id' => 467,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            369 => 
            array (
                'exercise_id' => 470,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            370 => 
            array (
                'exercise_id' => 473,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            371 => 
            array (
                'exercise_id' => 475,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            372 => 
            array (
                'exercise_id' => 476,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            373 => 
            array (
                'exercise_id' => 478,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            374 => 
            array (
                'exercise_id' => 479,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            375 => 
            array (
                'exercise_id' => 482,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            376 => 
            array (
                'exercise_id' => 485,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            377 => 
            array (
                'exercise_id' => 486,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            378 => 
            array (
                'exercise_id' => 487,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            379 => 
            array (
                'exercise_id' => 488,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            380 => 
            array (
                'exercise_id' => 523,
                'muscle_id' => 15,
                'role' => 'primary',
            ),
            381 => 
            array (
                'exercise_id' => 524,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            382 => 
            array (
                'exercise_id' => 525,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            383 => 
            array (
                'exercise_id' => 526,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            384 => 
            array (
                'exercise_id' => 535,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            385 => 
            array (
                'exercise_id' => 539,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            386 => 
            array (
                'exercise_id' => 540,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            387 => 
            array (
                'exercise_id' => 541,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            388 => 
            array (
                'exercise_id' => 549,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            389 => 
            array (
                'exercise_id' => 559,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            390 => 
            array (
                'exercise_id' => 563,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            391 => 
            array (
                'exercise_id' => 565,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            392 => 
            array (
                'exercise_id' => 567,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            393 => 
            array (
                'exercise_id' => 568,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            394 => 
            array (
                'exercise_id' => 579,
                'muscle_id' => 15,
                'role' => 'secondary',
            ),
            395 => 
            array (
                'exercise_id' => 582,
                'muscle_id' => 15,
                'role' => 'primary',
            ),
            396 => 
            array (
                'exercise_id' => 1,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            397 => 
            array (
                'exercise_id' => 11,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            398 => 
            array (
                'exercise_id' => 17,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            399 => 
            array (
                'exercise_id' => 28,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            400 => 
            array (
                'exercise_id' => 33,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            401 => 
            array (
                'exercise_id' => 35,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            402 => 
            array (
                'exercise_id' => 36,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            403 => 
            array (
                'exercise_id' => 41,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            404 => 
            array (
                'exercise_id' => 51,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            405 => 
            array (
                'exercise_id' => 52,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            406 => 
            array (
                'exercise_id' => 62,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            407 => 
            array (
                'exercise_id' => 74,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            408 => 
            array (
                'exercise_id' => 78,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            409 => 
            array (
                'exercise_id' => 79,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            410 => 
            array (
                'exercise_id' => 110,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            411 => 
            array (
                'exercise_id' => 112,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            412 => 
            array (
                'exercise_id' => 113,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            413 => 
            array (
                'exercise_id' => 116,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            414 => 
            array (
                'exercise_id' => 118,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            415 => 
            array (
                'exercise_id' => 128,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            416 => 
            array (
                'exercise_id' => 130,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            417 => 
            array (
                'exercise_id' => 131,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            418 => 
            array (
                'exercise_id' => 133,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            419 => 
            array (
                'exercise_id' => 138,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            420 => 
            array (
                'exercise_id' => 140,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            421 => 
            array (
                'exercise_id' => 141,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            422 => 
            array (
                'exercise_id' => 142,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            423 => 
            array (
                'exercise_id' => 143,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            424 => 
            array (
                'exercise_id' => 146,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            425 => 
            array (
                'exercise_id' => 147,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            426 => 
            array (
                'exercise_id' => 153,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            427 => 
            array (
                'exercise_id' => 159,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            428 => 
            array (
                'exercise_id' => 165,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            429 => 
            array (
                'exercise_id' => 171,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            430 => 
            array (
                'exercise_id' => 173,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            431 => 
            array (
                'exercise_id' => 203,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            432 => 
            array (
                'exercise_id' => 204,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            433 => 
            array (
                'exercise_id' => 205,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            434 => 
            array (
                'exercise_id' => 206,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            435 => 
            array (
                'exercise_id' => 210,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            436 => 
            array (
                'exercise_id' => 214,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            437 => 
            array (
                'exercise_id' => 218,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            438 => 
            array (
                'exercise_id' => 219,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            439 => 
            array (
                'exercise_id' => 229,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            440 => 
            array (
                'exercise_id' => 230,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            441 => 
            array (
                'exercise_id' => 231,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            442 => 
            array (
                'exercise_id' => 233,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            443 => 
            array (
                'exercise_id' => 235,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            444 => 
            array (
                'exercise_id' => 238,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            445 => 
            array (
                'exercise_id' => 239,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            446 => 
            array (
                'exercise_id' => 240,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            447 => 
            array (
                'exercise_id' => 241,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            448 => 
            array (
                'exercise_id' => 242,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            449 => 
            array (
                'exercise_id' => 246,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            450 => 
            array (
                'exercise_id' => 249,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            451 => 
            array (
                'exercise_id' => 253,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            452 => 
            array (
                'exercise_id' => 254,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            453 => 
            array (
                'exercise_id' => 261,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            454 => 
            array (
                'exercise_id' => 262,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            455 => 
            array (
                'exercise_id' => 263,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            456 => 
            array (
                'exercise_id' => 265,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            457 => 
            array (
                'exercise_id' => 266,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            458 => 
            array (
                'exercise_id' => 276,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            459 => 
            array (
                'exercise_id' => 283,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            460 => 
            array (
                'exercise_id' => 285,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            461 => 
            array (
                'exercise_id' => 287,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            462 => 
            array (
                'exercise_id' => 292,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            463 => 
            array (
                'exercise_id' => 302,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            464 => 
            array (
                'exercise_id' => 313,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            465 => 
            array (
                'exercise_id' => 316,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            466 => 
            array (
                'exercise_id' => 330,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            467 => 
            array (
                'exercise_id' => 342,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            468 => 
            array (
                'exercise_id' => 344,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            469 => 
            array (
                'exercise_id' => 345,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            470 => 
            array (
                'exercise_id' => 346,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            471 => 
            array (
                'exercise_id' => 347,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            472 => 
            array (
                'exercise_id' => 350,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            473 => 
            array (
                'exercise_id' => 356,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            474 => 
            array (
                'exercise_id' => 369,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            475 => 
            array (
                'exercise_id' => 376,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            476 => 
            array (
                'exercise_id' => 378,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            477 => 
            array (
                'exercise_id' => 385,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            478 => 
            array (
                'exercise_id' => 386,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            479 => 
            array (
                'exercise_id' => 387,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            480 => 
            array (
                'exercise_id' => 388,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            481 => 
            array (
                'exercise_id' => 389,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            482 => 
            array (
                'exercise_id' => 390,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            483 => 
            array (
                'exercise_id' => 391,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            484 => 
            array (
                'exercise_id' => 403,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            485 => 
            array (
                'exercise_id' => 404,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            486 => 
            array (
                'exercise_id' => 414,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            487 => 
            array (
                'exercise_id' => 448,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            488 => 
            array (
                'exercise_id' => 451,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            489 => 
            array (
                'exercise_id' => 452,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            490 => 
            array (
                'exercise_id' => 460,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            491 => 
            array (
                'exercise_id' => 462,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            492 => 
            array (
                'exercise_id' => 465,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            493 => 
            array (
                'exercise_id' => 466,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            494 => 
            array (
                'exercise_id' => 469,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            495 => 
            array (
                'exercise_id' => 472,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            496 => 
            array (
                'exercise_id' => 486,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            497 => 
            array (
                'exercise_id' => 491,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            498 => 
            array (
                'exercise_id' => 492,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            499 => 
            array (
                'exercise_id' => 495,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
        ));
        \DB::table('exercise_muscle')->insert(array (
            0 => 
            array (
                'exercise_id' => 496,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            1 => 
            array (
                'exercise_id' => 502,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            2 => 
            array (
                'exercise_id' => 504,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            3 => 
            array (
                'exercise_id' => 507,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            4 => 
            array (
                'exercise_id' => 510,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            5 => 
            array (
                'exercise_id' => 511,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            6 => 
            array (
                'exercise_id' => 512,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            7 => 
            array (
                'exercise_id' => 516,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            8 => 
            array (
                'exercise_id' => 517,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            9 => 
            array (
                'exercise_id' => 518,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            10 => 
            array (
                'exercise_id' => 519,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            11 => 
            array (
                'exercise_id' => 528,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            12 => 
            array (
                'exercise_id' => 532,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            13 => 
            array (
                'exercise_id' => 536,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            14 => 
            array (
                'exercise_id' => 538,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            15 => 
            array (
                'exercise_id' => 550,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            16 => 
            array (
                'exercise_id' => 551,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            17 => 
            array (
                'exercise_id' => 561,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            18 => 
            array (
                'exercise_id' => 569,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            19 => 
            array (
                'exercise_id' => 570,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            20 => 
            array (
                'exercise_id' => 592,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            21 => 
            array (
                'exercise_id' => 593,
                'muscle_id' => 18,
                'role' => 'primary',
            ),
            22 => 
            array (
                'exercise_id' => 594,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            23 => 
            array (
                'exercise_id' => 596,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            24 => 
            array (
                'exercise_id' => 597,
                'muscle_id' => 18,
                'role' => 'secondary',
            ),
            25 => 
            array (
                'exercise_id' => 41,
                'muscle_id' => 19,
                'role' => 'secondary',
            ),
            26 => 
            array (
                'exercise_id' => 98,
                'muscle_id' => 19,
                'role' => 'primary',
            ),
            27 => 
            array (
                'exercise_id' => 161,
                'muscle_id' => 19,
                'role' => 'primary',
            ),
            28 => 
            array (
                'exercise_id' => 163,
                'muscle_id' => 19,
                'role' => 'primary',
            ),
            29 => 
            array (
                'exercise_id' => 167,
                'muscle_id' => 19,
                'role' => 'primary',
            ),
            30 => 
            array (
                'exercise_id' => 173,
                'muscle_id' => 19,
                'role' => 'secondary',
            ),
            31 => 
            array (
                'exercise_id' => 308,
                'muscle_id' => 19,
                'role' => 'primary',
            ),
            32 => 
            array (
                'exercise_id' => 316,
                'muscle_id' => 19,
                'role' => 'secondary',
            ),
            33 => 
            array (
                'exercise_id' => 340,
                'muscle_id' => 19,
                'role' => 'primary',
            ),
            34 => 
            array (
                'exercise_id' => 358,
                'muscle_id' => 19,
                'role' => 'primary',
            ),
            35 => 
            array (
                'exercise_id' => 437,
                'muscle_id' => 19,
                'role' => 'primary',
            ),
            36 => 
            array (
                'exercise_id' => 445,
                'muscle_id' => 19,
                'role' => 'primary',
            ),
            37 => 
            array (
                'exercise_id' => 472,
                'muscle_id' => 19,
                'role' => 'secondary',
            ),
            38 => 
            array (
                'exercise_id' => 477,
                'muscle_id' => 19,
                'role' => 'primary',
            ),
            39 => 
            array (
                'exercise_id' => 554,
                'muscle_id' => 19,
                'role' => 'primary',
            ),
            40 => 
            array (
                'exercise_id' => 586,
                'muscle_id' => 19,
                'role' => 'primary',
            ),
            41 => 
            array (
                'exercise_id' => 590,
                'muscle_id' => 19,
                'role' => 'primary',
            ),
            42 => 
            array (
                'exercise_id' => 597,
                'muscle_id' => 19,
                'role' => 'primary',
            ),
            43 => 
            array (
                'exercise_id' => 3,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            44 => 
            array (
                'exercise_id' => 26,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            45 => 
            array (
                'exercise_id' => 27,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            46 => 
            array (
                'exercise_id' => 38,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            47 => 
            array (
                'exercise_id' => 53,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            48 => 
            array (
                'exercise_id' => 58,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            49 => 
            array (
                'exercise_id' => 60,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            50 => 
            array (
                'exercise_id' => 61,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            51 => 
            array (
                'exercise_id' => 86,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            52 => 
            array (
                'exercise_id' => 92,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            53 => 
            array (
                'exercise_id' => 95,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            54 => 
            array (
                'exercise_id' => 109,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            55 => 
            array (
                'exercise_id' => 117,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            56 => 
            array (
                'exercise_id' => 148,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            57 => 
            array (
                'exercise_id' => 149,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            58 => 
            array (
                'exercise_id' => 156,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            59 => 
            array (
                'exercise_id' => 158,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            60 => 
            array (
                'exercise_id' => 169,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            61 => 
            array (
                'exercise_id' => 186,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            62 => 
            array (
                'exercise_id' => 188,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            63 => 
            array (
                'exercise_id' => 191,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            64 => 
            array (
                'exercise_id' => 207,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            65 => 
            array (
                'exercise_id' => 211,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            66 => 
            array (
                'exercise_id' => 228,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            67 => 
            array (
                'exercise_id' => 256,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            68 => 
            array (
                'exercise_id' => 257,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            69 => 
            array (
                'exercise_id' => 264,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            70 => 
            array (
                'exercise_id' => 268,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            71 => 
            array (
                'exercise_id' => 269,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            72 => 
            array (
                'exercise_id' => 275,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            73 => 
            array (
                'exercise_id' => 286,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            74 => 
            array (
                'exercise_id' => 288,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            75 => 
            array (
                'exercise_id' => 294,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            76 => 
            array (
                'exercise_id' => 309,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            77 => 
            array (
                'exercise_id' => 311,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            78 => 
            array (
                'exercise_id' => 321,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            79 => 
            array (
                'exercise_id' => 337,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            80 => 
            array (
                'exercise_id' => 341,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            81 => 
            array (
                'exercise_id' => 349,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            82 => 
            array (
                'exercise_id' => 351,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            83 => 
            array (
                'exercise_id' => 352,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            84 => 
            array (
                'exercise_id' => 354,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            85 => 
            array (
                'exercise_id' => 355,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            86 => 
            array (
                'exercise_id' => 360,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            87 => 
            array (
                'exercise_id' => 361,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            88 => 
            array (
                'exercise_id' => 363,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            89 => 
            array (
                'exercise_id' => 377,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            90 => 
            array (
                'exercise_id' => 384,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            91 => 
            array (
                'exercise_id' => 396,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            92 => 
            array (
                'exercise_id' => 397,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            93 => 
            array (
                'exercise_id' => 398,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            94 => 
            array (
                'exercise_id' => 401,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            95 => 
            array (
                'exercise_id' => 406,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            96 => 
            array (
                'exercise_id' => 408,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            97 => 
            array (
                'exercise_id' => 417,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            98 => 
            array (
                'exercise_id' => 419,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            99 => 
            array (
                'exercise_id' => 441,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            100 => 
            array (
                'exercise_id' => 447,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            101 => 
            array (
                'exercise_id' => 458,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            102 => 
            array (
                'exercise_id' => 461,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            103 => 
            array (
                'exercise_id' => 463,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            104 => 
            array (
                'exercise_id' => 467,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            105 => 
            array (
                'exercise_id' => 471,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            106 => 
            array (
                'exercise_id' => 482,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            107 => 
            array (
                'exercise_id' => 483,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            108 => 
            array (
                'exercise_id' => 497,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            109 => 
            array (
                'exercise_id' => 498,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            110 => 
            array (
                'exercise_id' => 506,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            111 => 
            array (
                'exercise_id' => 529,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            112 => 
            array (
                'exercise_id' => 531,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            113 => 
            array (
                'exercise_id' => 537,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            114 => 
            array (
                'exercise_id' => 549,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            115 => 
            array (
                'exercise_id' => 553,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            116 => 
            array (
                'exercise_id' => 555,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            117 => 
            array (
                'exercise_id' => 557,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            118 => 
            array (
                'exercise_id' => 558,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            119 => 
            array (
                'exercise_id' => 564,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            120 => 
            array (
                'exercise_id' => 571,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            121 => 
            array (
                'exercise_id' => 572,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            122 => 
            array (
                'exercise_id' => 573,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            123 => 
            array (
                'exercise_id' => 574,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            124 => 
            array (
                'exercise_id' => 585,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            125 => 
            array (
                'exercise_id' => 587,
                'muscle_id' => 20,
                'role' => 'primary',
            ),
            126 => 
            array (
                'exercise_id' => 591,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            127 => 
            array (
                'exercise_id' => 598,
                'muscle_id' => 20,
                'role' => 'secondary',
            ),
            128 => 
            array (
                'exercise_id' => 38,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
            129 => 
            array (
                'exercise_id' => 53,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
            130 => 
            array (
                'exercise_id' => 117,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
            131 => 
            array (
                'exercise_id' => 211,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
            132 => 
            array (
                'exercise_id' => 217,
                'muscle_id' => 21,
                'role' => 'primary',
            ),
            133 => 
            array (
                'exercise_id' => 288,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
            134 => 
            array (
                'exercise_id' => 311,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
            135 => 
            array (
                'exercise_id' => 337,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
            136 => 
            array (
                'exercise_id' => 384,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
            137 => 
            array (
                'exercise_id' => 419,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
            138 => 
            array (
                'exercise_id' => 441,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
            139 => 
            array (
                'exercise_id' => 537,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
            140 => 
            array (
                'exercise_id' => 557,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
            141 => 
            array (
                'exercise_id' => 558,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
            142 => 
            array (
                'exercise_id' => 564,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
            143 => 
            array (
                'exercise_id' => 572,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
            144 => 
            array (
                'exercise_id' => 587,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
            145 => 
            array (
                'exercise_id' => 591,
                'muscle_id' => 21,
                'role' => 'secondary',
            ),
        ));
        
        
    }
}