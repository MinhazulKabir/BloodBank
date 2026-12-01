@extends('layouts.home')

@section('title', 'About Us — BloodBank')

@section('main')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center g-4">
                        <div class="col-12 col-md-4 text-center">
                            <div class="rounded-circle bg-danger-subtle border border-danger-subtle d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 170px; height: 170px;">
                                <img src="{{ asset('assets/img/blood-clipart-blood-clipart.png') }}" alt="Minhazul Kabir" class="img-fluid p-4" style="max-height: 150px;">
                            </div>
                        </div>
                        <div class="col-12 col-md-8 text-center text-md-start">
                            <span class="badge text-bg-danger mb-2">Creator &amp; Maintainer</span>
                            <h1 class="h2 fw-bold mb-2">Minhazul Kabir</h1>
                            <p class="text-muted mb-3">
                                Computer Science and Engineering graduate from <a href="https://www.sust.edu/" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-semibold">Shahjalal University of Science and Technology (SUST)</a>. Passionate about building reliable software and community-driven healthcare tools.
                            </p>
                            <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-2">
                                <a href="https://bd.linkedin.com/in/minhazulkabir" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                                    <i class="fa-brands fa-linkedin me-1"></i>LinkedIn
                                </a>
                                <a href="https://github.com/MinhazulKabir" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-dark">
                                    <i class="fa-brands fa-github me-1"></i>GitHub
                                </a>
                                <a href="mailto:kabir110409@acc.edu.bd" class="btn btn-sm btn-outline-danger">
                                    <i class="fa-regular fa-envelope me-1"></i>Email
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Technical Skills --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white fw-bold py-3">
                    <i class="fa-solid fa-code me-2"></i>Technical Skills &amp; Stack
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <tbody>
                            <tr>
                                <th style="width: 34%;">Languages / Web</th>
                                <td>PHP, Java, C, JavaScript, HTML5, CSS3, SQL</td>
                            </tr>
                            <tr>
                                <th>Frameworks &amp; Libraries</th>
                                <td>Laravel, Bootstrap 5, jQuery</td>
                            </tr>
                            <tr>
                                <th>Open Source &amp; CMS</th>
                                <td>WordPress</td>
                            </tr>
                            <tr>
                                <th>Databases</th>
                                <td>MySQL, SQLite</td>
                            </tr>
                            <tr>
                                <th>Version Control</th>
                                <td>Git &amp; GitHub</td>
                            </tr>
                            <tr>
                                <th>Tools</th>
                                <td>IntelliJ IDEA, NetBeans, Code::Blocks, LaTeX, MATLAB</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Contact Channels --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body p-3 p-md-4">
                    <h2 class="h5 fw-bold mb-3">Ways to Connect With Me</h2>

                    <ul class="nav nav-pills flex-wrap gap-2 mb-3" id="contactTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-facebook" type="button" role="tab">Facebook</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-email" type="button" role="tab">Email</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-github" type="button" role="tab">GitHub</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-linkedin" type="button" role="tab">LinkedIn</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-fcc" type="button" role="tab">freeCodeCamp</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-academia" type="button" role="tab">Academia</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-instagram" type="button" role="tab">Instagram</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-twitter" type="button" role="tab">Twitter</button>
                        </li>
                    </ul>

                    <div class="tab-content p-3 bg-light rounded-3 break-word">
                        <div class="tab-pane fade show active" id="tab-facebook" role="tabpanel">
                            Connect on Facebook: <a href="https://www.facebook.com/MinhazulKabir" target="_blank" rel="noopener noreferrer">https://www.facebook.com/MinhazulKabir</a>
                        </div>
                        <div class="tab-pane fade" id="tab-email" role="tabpanel">
                            Reach out by email at <a href="mailto:kabir110409@acc.edu.bd">kabir110409@acc.edu.bd</a> or <a href="mailto:mdminhazulkabir@gmail.com">mdminhazulkabir@gmail.com</a>.
                        </div>
                        <div class="tab-pane fade" id="tab-github" role="tabpanel">
                            Explore source code and projects on GitHub: <a href="https://github.com/MinhazulKabir" target="_blank" rel="noopener noreferrer">https://github.com/MinhazulKabir</a>
                        </div>
                        <div class="tab-pane fade" id="tab-linkedin" role="tabpanel">
                            Professional profile on LinkedIn: <a href="https://bd.linkedin.com/in/minhazulkabir" target="_blank" rel="noopener noreferrer">https://bd.linkedin.com/in/minhazulkabir</a>
                        </div>
                        <div class="tab-pane fade" id="tab-fcc" role="tabpanel">
                            Developer portfolio on freeCodeCamp: <a href="https://www.freecodecamp.org/portfolio/minhazulkabir" target="_blank" rel="noopener noreferrer">https://www.freecodecamp.org/portfolio/minhazulkabir</a>
                        </div>
                        <div class="tab-pane fade" id="tab-academia" role="tabpanel">
                            Academic publications on Academia.edu: <a href="https://sust.academia.edu/MinhazulKabir" target="_blank" rel="noopener noreferrer">https://sust.academia.edu/MinhazulKabir</a>
                        </div>
                        <div class="tab-pane fade" id="tab-instagram" role="tabpanel">
                            Photos &amp; updates on Instagram: <a href="https://www.instagram.com/minhazulkabir/" target="_blank" rel="noopener noreferrer">https://www.instagram.com/minhazulkabir/</a>
                        </div>
                        <div class="tab-pane fade" id="tab-twitter" role="tabpanel">
                            Updates on X/Twitter: <a href="https://twitter.com/mminhazulkabir" target="_blank" rel="noopener noreferrer">https://twitter.com/mminhazulkabir</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
