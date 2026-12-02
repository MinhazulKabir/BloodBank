<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\User;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('email', 'admin@admin.com')->value('id');

        $posts = [
            [
                'user_id' => $adminId,
                'head_line' => 'রক্তদানের আগে ও পরে কী কী সতর্কতা মেনে চলা উচিত?',
                'post' => '<p>স্বেচ্ছায় রক্তদান একটি মহৎ মানবিক কাজ। রক্তদানের আগে পর্যাপ্ত পানি পান করুন এবং হালকা পুষ্টিকর খাবার খেয়ে আসুন। খালি পেটে কখনোই রক্ত দেওয়া উচিত নয়।</p><p>রক্তদানের পর অন্তত ১০-১৫ মিনিট বিশ্রাম নিন, পর্যাপ্ত তরল পান করুন এবং ২৪ ঘণ্টা ভারী পরিশ্রম এড়িয়ে চলুন। নিয়মিত রক্তদান আপনার শরীরের নতুন রক্তকণিকা তৈরিতে সহায়তা করে এবং হৃদরোগের ঝুঁকি কমায়।</p>',
            ],
            [
                'user_id' => $adminId,
                'head_line' => 'Why Regular Voluntary Blood Donation Matters in Emergencies',
                'post' => '<p>Every two seconds, someone somewhere needs blood—for surgery, trauma care, thalassemia management, or childbirth complications. Maintaining an active directory of verified, healthy donors reduces life-threatening delays when rare blood groups like O- or AB- are urgently needed.</p><p>If you are between 18 and 60 years old and meet the weight and hemoglobin guidelines, donating once every 3–4 months is completely safe and saves multiple lives.</p>',
            ],
            [
                'user_id' => $adminId,
                'head_line' => 'রক্তের গ্রুপ কীভাবে মিলিয়ে নেওয়া হয় এবং ক্রসম্যাচিং কেন জরুরি?',
                'post' => '<p>রোগীর শরীরে রক্ত দেওয়ার আগে কেবল ABO ও Rh গ্রুপ মেলানোই যথেষ্ট নয়, বরং নিরাপদ রক্ত পরিসঞ্চালনের জন্য ল্যাবরেটরিতে ক্রসম্যাচিং পরীক্ষা করা বাধ্যতামূলক।</p><p>রক্তগ্রহণের পূর্বে হেপাটাইটিস-বি, হেপাটাইটিস-সি, এইচআইভি, সিফিলিস এবং ম্যালেরিয়া স্ক্রিনিং রিপোর্ট অবশ্যই নিশ্চিত করে নিন এবং চিকিৎসকের রিকুইজিশন ফরম ছাড়া রক্ত সংগ্রহ বা দান করবেন না।</p>',
            ],
        ];

        foreach ($posts as $index => $data) {
            $blog = Blog::updateOrCreate(
                ['head_line' => $data['head_line']],
                $data
            );

            if ($index === 0 && $blog->comments()->count() === 0) {
                BlogComment::create([
                    'blog_id' => $blog->id,
                    'author_name' => 'Tanvir Ahmed',
                    'comment' => 'খুবই উপকারী তথ্য! নতুন রক্তদাতাদের জন্য এটি দারুণ নির্দেশিকা।',
                ]);
            }
        }
    }
}
