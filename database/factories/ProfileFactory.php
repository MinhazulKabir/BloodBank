<?php

namespace Database\Factories;

use App\Profile;
use App\Support\BloodGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileFactory extends Factory
{
    protected $model = Profile::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'phone_number' => '017' . $this->faker->numerify('########'),
            'email' => $this->faker->safeEmail(),
            'faceebook_id' => 'https://facebook.com/' . $this->faker->userName(),
            'blood_group' => $this->faker->randomElement(BloodGroup::keys()),
            'status' => $this->faker->randomElement([Profile::STATUS_AVAILABLE, Profile::STATUS_UNAVAILABLE]),
            'last_donation' => $this->faker->date('d-m-Y'),
            'location' => $this->faker->city(),
            'details_information' => '<p>' . $this->faker->sentence(12) . '</p>',
        ];
    }
}
