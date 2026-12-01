@extends('layouts.home')

@section('title', 'Contact Us — BloodBank')

@section('main')
    <div class="row justify-content-center g-4">
        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <span class="badge text-bg-danger mb-2">Emergency &amp; Support</span>
                    <h1 class="h3 fw-bold mb-2">Contact With Us</h1>
                    <p class="text-muted mb-4">
                        রক্তদান করতে ইচ্ছুক হলে অথবা জরুরি রক্তের প্রয়োজনে আমাদের সাথে সরাসরি যোগাযোগ করুন বা পাশের ফর্মটি পূরণ করে বার্তা পাঠান।
                    </p>

                    <div class="d-grid gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <span class="badge text-bg-light text-danger p-2 rounded-3 border">
                                <i class="fa-solid fa-location-dot fa-fw"></i>
                            </span>
                            <div>
                                <div class="fw-bold small">Our Address</div>
                                <div class="text-muted small">Shahjalal Super Market, Modina Market, Sylhet</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <span class="badge text-bg-light text-danger p-2 rounded-3 border">
                                <i class="fa-solid fa-phone fa-fw"></i>
                            </span>
                            <div>
                                <div class="fw-bold small">Phone</div>
                                <a href="tel:+8801987847107" class="text-decoration-none fw-semibold">+8801987847107</a>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <span class="badge text-bg-light text-danger p-2 rounded-3 border">
                                <i class="fa-regular fa-envelope fa-fw"></i>
                            </span>
                            <div class="break-word">
                                <div class="fw-bold small">Email</div>
                                <a href="mailto:kabir110409@acc.edu.bd" class="text-decoration-none">kabir110409@acc.edu.bd</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h4 fw-bold mb-3">Send a Message / Blood Request</h2>

                    @if(session('contact_success'))
                        <div class="alert alert-success">{{ session('contact_success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('page.contact.submit') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label small fw-semibold">Your Name *</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="phone" class="form-label small fw-semibold">Phone Number</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="+8801XXXXXXXXX">
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="email" class="form-label small fw-semibold">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control">
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="blood_group" class="form-label small fw-semibold">Needed Blood Group (Optional)</label>
                            <select id="blood_group" name="blood_group" class="form-select">
                                <option value="">Not Applicable / General Inquiry</option>
                                @foreach(\App\Support\BloodGroup::options() as $code => $label)
                                    <option value="{{ $code }}" {{ old('blood_group') === $code ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="subject" class="form-label small fw-semibold">Subject *</label>
                            <input type="text" id="subject" name="subject" value="{{ old('subject') }}" class="form-control" placeholder="e.g. Need O+ blood at Sylhet Osmani Medical" required>
                        </div>

                        <div class="col-12">
                            <label for="message" class="form-label small fw-semibold">Message Details *</label>
                            <textarea id="message" name="message" rows="4" class="form-control" placeholder="Write hospital name, urgency, or your question..." required>{{ old('message') }}</textarea>
                        </div>

                        <div class="col-12 d-grid d-sm-flex justify-content-sm-end">
                            <button type="submit" class="btn btn-danger px-4 fw-semibold">
                                <i class="fa-regular fa-paper-plane me-1"></i>Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
