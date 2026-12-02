@extends('layouts.home')

@section('title', 'User Manual — BloodBank')

@section('main')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            <div class="mb-4">
                <h1 class="h3 fw-bold mb-1">User Manual (ব্যবহার নির্দেশিকা)</h1>
                <p class="text-muted small mb-0">এই ওয়েবসাইটটি কীভাবে সহজে ব্যবহার করবেন তার সংক্ষিপ্ত নির্দেশিকা।</p>
            </div>

            <div class="accordion shadow-sm rounded-3 overflow-hidden" id="manualAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#manualHome" aria-expanded="true" aria-controls="manualHome">
                            Home পেজ সম্পর্কিত
                        </button>
                    </h2>
                    <div id="manualHome" class="accordion-collapse collapse show" data-bs-parent="#manualAccordion">
                        <div class="accordion-body">
                            এই পেজে আপনারা রক্তদানের প্রয়োজনীয়তা, কারা রক্ত দিতে পারবেন, রক্তের প্রাপ্যতা (Available Blood Groups) এবং রক্তদানের নিয়মকানুন সম্পর্কে বিস্তারিত জানতে পারবেন। যেকোনো রক্তের গ্রুপে ক্লিক করেই সরাসরি Available ডোনারদের তালিকা দেখতে পারবেন।
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#manualDonor" aria-expanded="false" aria-controls="manualDonor">
                            Donor পেজ সম্পর্কিত
                        </button>
                    </h2>
                    <div id="manualDonor" class="accordion-collapse collapse" data-bs-parent="#manualAccordion">
                        <div class="accordion-body">
                            এইখানে আপনারা সকল নিবন্ধিত রক্তদাতার তথ্য পাবেন। Search বক্সে রক্তের গ্রুপ (যেমন A+, O-), নাম বা এলাকার নাম লিখে খুঁজতে পারবেন এবং Blood Group, Availability ও ৯০ দিন+ যোগ্যতা দিয়ে ফিল্টার করতে পারবেন। মোবাইল থেকে সরাসরি এক ট্যাপেই ডোনারকে কল করা যাবে।
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#manualBlog" aria-expanded="false" aria-controls="manualBlog">
                            Blog পেজ সম্পর্কিত
                        </button>
                    </h2>
                    <div id="manualBlog" class="accordion-collapse collapse" data-bs-parent="#manualAccordion">
                        <div class="accordion-body">
                            রক্তদান ও স্বাস্থ্য সচেতনতামূলক বিভিন্ন প্রবন্ধ এই পেজে প্রকাশিত হয়। আপনি শিরোনাম বা বিষয়বস্তু দিয়ে সার্চ করতে পারবেন এবং প্রতিটি ব্লগ পোস্টের নিচে সরাসরি আপনার মন্তব্য (Comment) লিখতে পারবেন।
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#manualAccount" aria-expanded="false" aria-controls="manualAccount">
                            রক্তদাতা হিসেবে নিবন্ধন (Registration &amp; Dashboard)
                        </button>
                    </h2>
                    <div id="manualAccount" class="accordion-collapse collapse" data-bs-parent="#manualAccordion">
                        <div class="accordion-body">
                            নতুন রক্তদাতা হিসেবে যুক্ত হতে উপরের <strong>Become a Donor</strong> বাটনে ক্লিক করে অ্যাকাউন্ট তৈরি করুন। লগইন করার পর Dashboard থেকে শুধুমাত্র আপনার নিজের ডোনার প্রোফাইল তৈরি, আপডেট বা Availability পরিবর্তন করতে পারবেন।
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#manualAbout" aria-expanded="false" aria-controls="manualAbout">
                            About Us পেজ সম্পর্কিত
                        </button>
                    </h2>
                    <div id="manualAbout" class="accordion-collapse collapse" data-bs-parent="#manualAccordion">
                        <div class="accordion-body">
                            এইখানে আপনারা এই সাইটটি যিনি তৈরি করেছেন তাঁর পরিচিতি, কারিগরি দক্ষতা এবং যোগাযোগের মাধ্যমগুলো সম্পর্কে জানতে পারবেন।
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#manualContact" aria-expanded="false" aria-controls="manualContact">
                            Contact Us পেজ সম্পর্কিত
                        </button>
                    </h2>
                    <div id="manualContact" class="accordion-collapse collapse" data-bs-parent="#manualAccordion">
                        <div class="accordion-body">
                            জরুরি রক্তের প্রয়োজনে অথবা সাইট সংক্রান্ত যেকোনো প্রশ্নে Contact Us পেজের ফর্মের মাধ্যমে বার্তা পাঠাতে বা সরাসরি ফোন ও ইমেইলে যোগাযোগ করতে পারবেন।
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
