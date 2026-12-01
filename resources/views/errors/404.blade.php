@extends('layouts.home')

@section('title', '404 Page Not Found — BloodBank')

@section('main')
    <div class="row justify-content-center py-4">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm text-center p-4 p-md-5">
                <div class="display-1 fw-bold text-danger mb-2">404</div>
                <h1 class="h4 fw-bold mb-2">আপনি যে পেজ খুঁজছেন সেটি পাওয়া যায়নি!</h1>
                <p class="text-muted mb-4">
                    অনুরোধকৃত পৃষ্ঠাটি সরানো হয়েছে অথবা ঠিকানাটি সঠিক নয়। আপনি হোম পেজ বা ডোনার ডিরেক্টরি থেকে আবার শুরু করতে পারেন।
                </p>
                <div class="d-grid d-sm-flex justify-content-sm-center gap-2">
                    <a href="{{ route('article.home') }}" class="btn btn-danger fw-semibold px-4">
                        <i class="fa-solid fa-house me-1"></i>Back to Home
                    </a>
                    <a href="{{ route('donar.index') }}" class="btn btn-outline-secondary fw-semibold px-4">
                        <i class="fa-solid fa-droplet me-1"></i>Find Donors
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
