<?php

namespace Database\Seeders;

use App\Profile;
use App\User;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('email', 'admin@admin.com')->value('id');
        $demoUserId = User::where('email', 'donor@bloodbank.test')->value('id');

        $profiles = [
            [
                'user_id' => $demoUserId,
                'name' => 'Tanvir Ahmed',
                'phone_number' => '+8801711223344',
                'email' => 'tanvir.sylhet@example.com',
                'faceebook_id' => 'https://www.facebook.com/tanvir.donor',
                'blood_group' => 'Oplus',
                'status' => Profile::STATUS_AVAILABLE,
                'last_donation' => now()->subMonths(5)->format('d-m-Y'),
                'location' => 'Zindabazar, Sylhet',
                'details_information' => '<p>Regular voluntary donor near Sylhet MAG Osmani Medical College Hospital. Available for emergency donations.</p>',
            ],
            [
                'user_id' => $adminId,
                'name' => 'Nusrat Jahan',
                'phone_number' => '+8801811334455',
                'email' => 'nusrat.dhaka@example.com',
                'faceebook_id' => 'https://www.facebook.com/nusrat.jahan',
                'blood_group' => 'Aplus',
                'status' => Profile::STATUS_AVAILABLE,
                'last_donation' => now()->subMonths(4)->format('d-m-Y'),
                'location' => 'Dhanmondi, Dhaka',
                'details_information' => '<p>Available around Dhaka Medical College and Dhanmondi area during daytime and emergencies.</p>',
            ],
            [
                'user_id' => $adminId,
                'name' => 'Mahmudul Hasan',
                'phone_number' => '+8801911445566',
                'email' => 'mahmud.ctg@example.com',
                'faceebook_id' => null,
                'blood_group' => 'Bplus',
                'status' => Profile::STATUS_AVAILABLE,
                'last_donation' => now()->subMonths(6)->format('d-m-Y'),
                'location' => 'GEC Circle, Chattogram',
                'details_information' => '<p>Donated 6 times previously. Happy to help patients at Chattogram Medical College Hospital.</p>',
            ],
            [
                'user_id' => $adminId,
                'name' => 'Farhana Yasmin',
                'phone_number' => '+8801611556677',
                'email' => 'farhana.sust@example.com',
                'faceebook_id' => null,
                'blood_group' => 'ABplus',
                'status' => Profile::STATUS_AVAILABLE,
                'last_donation' => now()->subMonths(7)->format('d-m-Y'),
                'location' => 'Akhalia, Sylhet',
                'details_information' => '<p>Student volunteer near SUST campus, Sylhet. Call directly for urgent AB+ needs.</p>',
            ],
            [
                'user_id' => $adminId,
                'name' => 'Rakibul Islam',
                'phone_number' => '+8801722667788',
                'email' => 'rakib.rajshahi@example.com',
                'faceebook_id' => null,
                'blood_group' => 'Ominus',
                'status' => Profile::STATUS_AVAILABLE,
                'last_donation' => now()->subMonths(8)->format('d-m-Y'),
                'location' => 'Shaheb Bazar, Rajshahi',
                'details_information' => '<p>Universal O- emergency donor. Please share doctor requisition when calling.</p>',
            ],
            [
                'user_id' => $adminId,
                'name' => 'Sadia Afrin',
                'phone_number' => '+8801822778899',
                'email' => 'sadia.mirpur@example.com',
                'faceebook_id' => null,
                'blood_group' => 'Aminus',
                'status' => Profile::STATUS_AVAILABLE,
                'last_donation' => now()->subMonths(5)->format('d-m-Y'),
                'location' => 'Mirpur 10, Dhaka',
                'details_information' => '<p>Rare A- blood group donor in Dhaka North. Contact by phone before visiting.</p>',
            ],
            [
                'user_id' => $adminId,
                'name' => 'Kamrul Chowdhury',
                'phone_number' => '+8801922889900',
                'email' => 'kamrul.khulna@example.com',
                'faceebook_id' => null,
                'blood_group' => 'Bminus',
                'status' => Profile::STATUS_UNAVAILABLE,
                'last_donation' => now()->subDays(35)->format('d-m-Y'),
                'location' => 'Sonadanga, Khulna',
                'details_information' => '<p>Recently donated blood 35 days ago. Will be eligible again after completing the 90-day recovery period.</p>',
            ],
            [
                'user_id' => $adminId,
                'name' => 'Tasnim Rahman',
                'phone_number' => '+8801522990011',
                'email' => 'tasnim.sylhet@example.com',
                'faceebook_id' => null,
                'blood_group' => 'ABminus',
                'status' => Profile::STATUS_UNAVAILABLE,
                'last_donation' => now()->subDays(20)->format('d-m-Y'),
                'location' => 'Modina Market, Sylhet',
                'details_information' => '<p>Member of Sylhet Voluntary Blood Donors network. Currently in post-donation rest.</p>',
            ],
        ];

        foreach ($profiles as $data) {
            Profile::updateOrCreate(
                ['phone_number' => $data['phone_number']],
                $data
            );
        }
    }
}
