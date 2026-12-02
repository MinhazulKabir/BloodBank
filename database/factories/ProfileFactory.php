<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\BloodGroup;
use App\Enums\DonorStatus;
use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    protected $model = Profile::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'phone_number' => '017' . $this->faker->numerify('########'),
            'email' => $this->faker->safeEmail(),
            'facebook_url' => 'https://facebook.com/' . $this->faker->userName(),
            'blood_group' => $this->faker->randomElement(BloodGroup::cases()),
            'status' => $this->faker->randomElement(DonorStatus::cases()),
            'last_donation' => $this->faker->dateTimeBetween('-1 year', '-1 day')->format('d-m-Y'),
            'location' => $this->faker->city(),
            'details_information' => '<p>' . $this->faker->sentence(12) . '</p>',
        ];
    }
}
