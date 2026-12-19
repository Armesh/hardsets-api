<?php

/*
|--------------------------------------------------------------------------
| Model Factories
|--------------------------------------------------------------------------
|
| Here you may define all of your model factories. Model factories give
| you a convenient way to create models for testing and seeding your
| database. Just tell the factory how a default model should look.
|
*/

$factory->define(App\Models\User::class, function (Faker\Generator $faker) {
    return [
        'username' => $faker->userName,
        'email' => $faker->email,
        'password' => '123456',
        'remember_token' => str_random(10),
        'fb_uid' => $faker->randomNumber(5), //it's only 5 so it doesn't match any real user
        'gender' => $faker->randomElement(array ('m','f')),
        'email_verified_at' => now(),
    ];
});

/*User id filled in by caller*/
$factory->define(App\Models\Bodystat::class, function (Faker\Generator $faker) {
    return [
        'chest' => $faker->randomFloat(1, 30, 50),
        'arms' => $faker->randomFloat(1, 12, 16),
        'forearms' => $faker->randomFloat(1, 8, 13),
        'neck' => $faker->randomFloat(1, 10, 15),
        'thighs' => $faker->randomFloat(1, 15, 25),
        'calves' => $faker->randomFloat(1, 11, 16),
        'height' => $faker->randomFloat(2, 55, 80),
        'wrist' => $faker->randomFloat(2, 5, 9),
        'ankle' => $faker->randomFloat(2, 6, 10),
    ];
});

$factory->define(App\Models\Program::class, function (Faker\Generator $faker) {
    return [
        'name' => $faker->catchPhrase,
        'user_id' => App\Models\User::all()->random()->id,
        'rest_bet_set' => $faker->numberBetween($min = 1, $max = 5),
        'rest_bet_exr' => $faker->numberBetween($min = 2, $max = 5)
    ];
});

$factory->define(App\Models\Day::class, function (Faker\Generator $faker) {
    $parts = collect(['Chest','Back','Bicep','Arms','Legs','Push', 'Pull']);
    $bodypart = $parts->random();
    return [
        'name' => $faker->word . ' ' . $bodypart,
        'program_id' => App\Models\Program::all()->random()->id,
        'seq' => $faker->numberBetween($min = 1, $max = 10),
    ];
});

$factory->define(App\Models\DayExercise::class, function (Faker\Generator $faker) {
    $increments = [1.25,2.5,5];
    $k= array_rand($increments);
    $increment = $increments[$k];
    $weight = round($faker->randomFloat($nbMaxDecimals = 2, $min = 10, $max = 180)/$increment, 0) * $increment;

    return [
        'exercise_id' => App\Models\Exercise::inRandomOrder()->first()->id,
        'day_id' => App\Models\Day::inRandomOrder()->first()->id,
        'sets' => $faker->numberBetween($min = 1, $max = 5),
        'reps' => $faker->numberBetween($min = 1, $max = 12),
        'weight' => $weight,
        'seq' => $faker->numberBetween($min = 1, $max = 10),
        'weight_updated_at' => $faker->dateTimeThisDecade($max = 'now')
    ];
});


$factory->define(App\Models\Pr::class, function (Faker\Generator $faker) {
    $increments = [1.25,2.5,5];
    $k= array_rand($increments);
    $increment = $increments[$k];

    $weight = (round($faker->randomFloat($nbMaxDecimals = 2, $min = 50, $max = 180)/$increment, 0) * $increment);

    return [
        'exercise_id' => App\Models\Exercise::inRandomOrder()->first()->id,
        'user_id' => App\Models\User::inRandomOrder()->first()->id,
        'weight' => $weight,
        'date' => $faker->dateTimeThisYear($max = 'now')
    ];
});

$factory->define(App\Models\Bodyweight::class, function (Faker\Generator $faker) {
    return [
        'user_id' => App\Models\User::inRandomOrder()->first()->id,
        'value' => $faker->randomFloat($nbMaxDecimals = 2, $min = 50, $max = 120),
        'date' => $faker->dateTimeThisYear($max = 'now')
    ];
});