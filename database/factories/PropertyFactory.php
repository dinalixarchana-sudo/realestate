<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class PropertyFactory extends Factory
{
    public function definition(): array { return ['title'=>fake()->sentence(4),'property_image'=>'properties/sample.jpg','description'=>fake()->paragraph(),'location'=>fake()->address(),'price'=>fake()->randomFloat(2,10000,1000000),'contact_number'=>fake()->phoneNumber()]; }
}
