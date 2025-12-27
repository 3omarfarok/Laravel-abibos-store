<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\clothes>
 */
class ClothesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
      $images=[
        'image/KidsDress.jpg',
        'image/KidsDress2.jpg',
        'image/KidsDress3.jpg',
        'image/KidsDress4.jpg',
        'image/MenT_shirt.jpg',
        'image/MenT_shirt2.jpg',
        'image/MenT_shirt3.jpg',
        'image/MenT_shirt4.jpg',
        'image/WomenDress.jpg',
        'image/WomenDress2.jpg',
      ];
      return [
        'image'=>$images[array_rand($images)],
        'title' => fake()->word(),
        'description'=>fake()->paragraph(),
        'price'=>fake()->numberBetween(315,1420),
        'user_id'=>function(){
          return User::all()->random();
        }
    ];
    }
}
