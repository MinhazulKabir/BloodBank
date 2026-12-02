@extends('layouts.home')

@section('title', 'BloodBank — রক্ত দিন জীবন বাঁচান')

@section('main')
    {{-- Hero Section --}}
    <section class="bb-hero p-4 p-md-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="bb-hero-badge mb-3">
                    <i class="fa-solid fa-heart-pulse"></i> স্বেচ্ছায় রক্তদান নেটওয়ার্ক
                </span>
                <h1 class="fw-bold display-6 mb-3">
                    রক্ত দিন জীবন বাঁচান, এক ব্যাগ রক্ত পারে একটি জীবন বাঁচাতে
                </h1>
                <p class="lead text-muted mb-4">
                    জরুরি মুহূর্তে আপনার এলাকার সঠিক রক্তের গ্রুপের রক্তদাতা খুঁজে পেতে অথবা নিজে রক্তদাতা হিসেবে নিবন্ধন করতে আমাদের ডোনার ডিরেক্টরি ব্যবহার করুন।
                </p>
                <div class="d-grid d-sm-flex flex-wrap gap-2 mb-4">
                    <a href="{{ route('donors.index') }}" class="btn btn-danger btn-lg px-4 fw-semibold">
                        <i class="fa-solid fa-magnifying-glass me-2"></i>Find Blood Donor
                    </a>
                    @auth
                        <a href="{{ route('admin.profiles.create') }}" class="btn btn-outline-dark btn-lg px-4 fw-semibold">
                            <i class="fa-solid fa-plus me-2"></i>Add Donor Profile
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-outline-dark btn-lg px-4 fw-semibold">
                            <i class="fa-solid fa-user-plus me-2"></i>Become a Donor
                        </a>
                    @endauth
                </div>

                <div class="row g-2 pt-2 border-top">
                    <div class="col-4">
                        <div class="fw-bold fs-4 text-danger">{{ $totalAvailable }}</div>
                        <div class="small text-muted">Available Now</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold fs-4">{{ $totalDonors }}</div>
                        <div class="small text-muted">Registered Donors</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold fs-4">8</div>
                        <div class="small text-muted">Blood Groups</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 text-center">
                <img class="bb-hero-img" src="{{ asset('assets/img/Blood-Bank.jpg') }}" alt="রক্ত দিন জীবন বাঁচান">
            </div>
        </div>
    </section>

    {{-- Live Available Blood Inventory --}}
    <section class="mb-5">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
            <div>
                <h2 class="h4 fw-bold mb-1">Available Blood Groups Right Now</h2>
                <p class="text-muted small mb-0">যেকোনো রক্তের গ্রুপে ক্লিক করে সরাসরি Available ডোনার দেখুন</p>
            </div>
            <a href="{{ route('donors.index', ['status' => 'available']) }}" class="btn btn-sm btn-outline-danger align-self-start align-self-sm-center fw-semibold">
                View All Available <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row row-cols-2 row-cols-sm-4 row-cols-lg-8 g-2 g-md-3">
            @foreach(\App\Enums\BloodGroup::options() as $code => $label)
                <div class="col">
                    <a href="{{ route('donors.index', ['blood_group' => $code, 'status' => 'available']) }}" class="bb-group-tile">
                        <span class="bb-group-code">{{ $label }}</span>
                        <span class="fw-bold">{{ $bloodCounts[$code] ?? 0 }}</span>
                        <span class="small text-muted">Available</span>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Featured Available Donors --}}
    @if($featuredDonors->isNotEmpty())
        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h4 fw-bold mb-0">Ready to Donate</h2>
                <a href="{{ route('donors.index') }}" class="text-danger text-decoration-none fw-semibold small">
                    All Donors <i class="fa-solid fa-chevron-right ms-1"></i>
                </a>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
                @foreach($featuredDonors as $donor)
                    @include('partials.donor_card', ['donor' => $donor])
                @endforeach
            </div>
        </section>
    @endif

    {{-- Educational Bengali Guide --}}
    <section class="mb-5">
        <div class="text-center mb-4">
            <h2 class="h3 fw-bold">রক্তদান সংক্রান্ত প্রয়োজনীয় তথ্য ও নির্দেশিকা</h2>
            <p class="text-muted mb-0">রক্তদানের আগে ও পরে জানা জরুরি সকল তথ্য এক নজরে</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="bb-guide-card">
                    <h3 class="h5 fw-bold text-danger mb-3">
                        <i class="fa-solid fa-circle-question me-2"></i>কেন রক্তদান করবেন?
                    </h3>
                    <ol class="ps-3 mb-0 d-grid gap-2">
                        <li>প্রথম এবং প্রধান কারণ, আপনার দানকৃত রক্ত একজন মানুষের জীবন বাঁচাবে। রক্তদানের জন্য এর থেকে বড় কারণ আর কি হতে পারে!</li>
                        <li>হয়তো একদিন আপনার নিজের প্রয়োজনে/বিপদে অন্য কেউ এগিয়ে আসবে।</li>
                        <li>নিয়মিত রক্তদানে হৃদরোগের ঝুঁকি কমে বলে হৃদপিন্ড বিশেষজ্ঞরা মনে করেন।</li>
                        <li>স্বেচ্ছায় রক্তদানের মাধ্যমে আপনি জানতে পারেন আপনার শরীরে হেপাটাইটিস-বি, এইডস, সিফিলিস, জন্ডিস ইত্যাদির জীবাণু আছে কিনা।</li>
                        <li>দেহের রোগ প্রতিরোধ ক্ষমতা অনেক গুণ বেড়ে যায়।</li>
                        <li>নিজের মাঝে এক ধরনের আত্মতৃপ্তি উপলব্ধি করতে পারবেন—&ldquo;আমাদের ছোট পরিসরের এই জীবনে কিছু একটা করলাম&rdquo;।</li>
                    </ol>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="bb-guide-card">
                    <h3 class="h5 fw-bold text-danger mb-3">
                        <i class="fa-solid fa-user-check me-2"></i>কারা রক্ত দিতে পারবেন / রক্ত-দানের যোগ্যতা
                    </h3>
                    <ul class="ps-3 mb-0 d-grid gap-2">
                        <li>শারীরিক এবং মানসিকভাবে সুস্থ নিরোগ ব্যক্তি রক্ত দিতে পারবেন।</li>
                        <li>রক্তদাতার বয়স ১৭ থেকে ৬০ বছরের মধ্যে হতে হবে।</li>
                        <li>শারীরিক ওজন মেয়েদের ক্ষেত্রে কমপক্ষে ৪৫ কেজি এবং ছেলেদের ক্ষেত্রে ৪৭ কেজি বা এর বেশি হতে হবে।</li>
                        <li>রক্তে হিমোগ্লোবিনের পরিমাণ, ব্লাড প্রেসার এবং শরীরের তাপমাত্রা স্বাভাবিক থাকতে হবে।</li>
                        <li>শ্বাস-প্রশ্বাসজনিত রোগ যেমন অ্যাজমা বা হাঁপানি থাকলে রক্ত দেওয়া যাবে না।</li>
                        <li>মহিলাদের ক্ষেত্রে ৪ মাস অন্তর এবং পুরুষদের ক্ষেত্রে ৩ মাস অন্তর রক্তদান করা যায়।</li>
                        <li>ম্যালেরিয়া, সিফিলিস, গনোরিয়া, হেপাটাইটিস, এইডস, হৃদরোগ, ডায়াবেটিস, টাইফয়েড ও বাতজ্বরের মতো জটিল রোগ মুক্ত হতে হবে।</li>
                        <li>মহিলাদের মধ্যে যারা গর্ভবতী নন এবং মাসিক চলছে না তারা রক্ত দিতে পারবেন।</li>
                        <li>তিন মাসের মধ্যে যিনি কোথাও রক্ত দেননি এবং অ্যান্টিবায়োটিক জাতীয় বিশেষ ঔষধ সেবন করছেন না।</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="bb-guide-card">
                    <h3 class="h5 fw-bold text-danger mb-3">
                        <i class="fa-solid fa-hospital-user me-2"></i>কাদের রক্তের প্রয়োজন হয়
                    </h3>
                    <div class="row row-cols-1 row-cols-sm-2 g-2 small">
                        <div class="col"><strong>১. দুর্ঘটনা জনিত রক্তক্ষরণ:</strong> আহত রোগীর জন্য।</div>
                        <div class="col"><strong>২. দগ্ধতা:</strong> আগুনে পোড়া রোগীর জন্য ৩-৪ ব্যাগ।</div>
                        <div class="col"><strong>৩. অ্যানিমিয়া:</strong> হিমোগ্লোবিন ও R.B.C ঘাটতিতে।</div>
                        <div class="col"><strong>৪. থ্যালাসেমিয়া:</strong> নিয়মিত ১-২ ব্যাগ প্রয়োজন।</div>
                        <div class="col"><strong>৫. হৃদরোগ ও সার্জারি:</strong> ৬-১০ ব্যাগ রক্ত।</div>
                        <div class="col"><strong>৬. হিমোফিলিয়া:</strong> Platelet উপাদান প্রয়োজন।</div>
                        <div class="col"><strong>৭. প্রসবকালীন রক্তক্ষরণ:</strong> জরুরি ১-২+ ব্যাগ।</div>
                        <div class="col"><strong>৮. ব্লাড ক্যান্সার:</strong> প্রয়োজন অনুযায়ী রক্ত।</div>
                        <div class="col"><strong>৯. কিডনি ডায়ালাইসিস:</strong> ডায়ালাইসিস সময়কালে।</div>
                        <div class="col"><strong>১০. রক্ত বমি:</strong> জরুরি ১-২ ব্যাগ প্রয়োজন।</div>
                        <div class="col"><strong>১১. ডেঙ্গু জ্বর:</strong> ৪ ব্যাগ হতে ১ ব্যাগ Platelet।</div>
                        <div class="col"><strong>১২. অস্ত্রোপচার:</strong> অপারেশনের ধরন অনুযায়ী।</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="bb-guide-card">
                    <h3 class="h5 fw-bold text-danger mb-3">
                        <i class="fa-solid fa-hand-holding-heart me-2"></i>কিভাবে রক্তদান করতে হয় ও উপকারিতা
                    </h3>
                    <ol class="ps-3 mb-3 d-grid gap-2">
                        <li>স্বেচ্ছায় রক্তদান করুন—বিনিময়ে কোনো অর্থ নেবেন না।</li>
                        <li>রক্তদানের পূর্বে রোগী ও ডাক্তারের রিকুইজিশন ফরম অবশ্যই দেখুন এবং একা না গিয়ে বন্ধুকে সাথে নিন।</li>
                        <li>হেপাটাইটিস-বি, হেপাটাইটিস-সি, এইচআইভি, ম্যালেরিয়া ও সিফিলিস স্ক্রিনিং এবং ক্রসম্যাচিং নিশ্চিত করুন (প্রায় ৪০ মিনিট, মূল রক্তদানে মাত্র ১০ মিনিট)।</li>
                    </ol>
                    <div class="p-3 bg-light rounded-3 small">
                        <strong>রক্তদানের উপকারিতা:</strong> রক্তদানের ২ সপ্তাহের মধ্যেই বোন ম্যারো নতুন রক্তকণিকা তৈরি করে, হৃদরোগ ও হার্ট অ্যাটাকের ঝুঁকি কমে এবং পবিত্র কোরআনের সূরা মায়েদার ৩২ নং আয়াত অনুযায়ী একজন মানুষের জীবন বাঁচানো সমগ্র মানবজাতির জীবন বাঁচানোর মতো মহান কাজ।
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Latest Blog Posts --}}
    @if($latestBlogs->isNotEmpty())
        <section class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h4 fw-bold mb-0">Recent Blog Articles</h2>
                <a href="{{ route('blog.index') }}" class="text-danger text-decoration-none fw-semibold small">
                    Read All <i class="fa-solid fa-chevron-right ms-1"></i>
                </a>
            </div>
            <div class="row row-cols-1 row-cols-md-3 g-3">
                @foreach($latestBlogs as $post)
                    @include('partials.blog_card', ['post' => $post])
                @endforeach
            </div>
        </section>
    @endif
@endsection
