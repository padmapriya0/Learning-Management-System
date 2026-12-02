@extends('layouts.default')
@push('title', get_phrase('Instructors'))
@push('meta')@endpush
@push('css')
<style>
    .lms1-video-player .plyr--video{
        height: 100%;
    }

    /* Card Style */
    .teacher-card {
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 12px;
        padding: 15px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .teacher-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border-color: #754FFE; /* theme color */
    }

    /* Image */
    .teacher-img {
        height: 230px;
        width: 100%;
        object-fit: cover;
        border-radius: 10px;
        transition: transform 0.4s ease;
    }

    .teacher-card:hover .teacher-img {
        transform: scale(1.05);
    }

    /* Name */
    .teacher-card h5 {
        margin-top: 12px;
        font-size: 18px;
        font-weight: 600;
    }
    .lms1-breadcrumb,
.breadcrumb-item,
.in-title-44px {
    text-transform: capitalize !important;
}
</style>

<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
@endpush
@section('content')
    @php
        use Illuminate\Support\Str;
    @endphp

    <!-- Breadcrumb Area Start -->
    <section class="lms1-breadcrumb-section mb-30px">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-14px lms1-breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="d-flex align-items-center gap-12px">
                                        <img src="{{ asset('assets/frontend/default/image/home-purple-16.svg') }}" alt="">
                                        <span>{{ get_phrase('Home') }}</span>
                                    </a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ get_phrase('Instructors') }}</li>
                            </ol>
                        </nav>
                        <h1 class="in-title-44px">{{ get_phrase('Instructors') }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Area End -->


    <!-- Main Area Start -->
 <section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold" data-aos="fade-down">
            Our Instructors
        </h2>

       <div class="row g-4">

    <div class="col-md-4" data-aos="fade-up">
    <div class="teacher-card text-center">
        <img src="{{ asset('assets/fr/Mohit_Singla.jpeg') }}" 
             class="teacher-img" alt="Mohit Singla">

        <h5>Mohit Singla</h5>

        <!-- Qualification -->
        <p class="teacher-qualification">
            <strong>Qualification:</strong> B.Tech Mechanical
        </p>

        <!-- Experience -->
        <p class="teacher-experience">
            <strong>Experience:</strong> 16+ Years of Teaching Experience
        </p>
    </div>
</div>
   <div class="col-md-4" data-aos="fade-up">
    <div class="teacher-card text-center">
        <img src="{{ asset('assets/fr/Satyam_Kumar.jpeg') }}" 
             class="teacher-img" alt="Satyam Kumar">

        <h5>Satyam Kumar</h5>

        <!-- Qualification -->
        <p class="teacher-qualification">
            <strong>Qualification:</strong> B.Tech in Civil Engineering
        </p>

        <!-- Experience -->
        <p class="teacher-experience">
            <strong>Experience:</strong> 10+ Years of Teaching Experience
        </p>
    </div>
</div>

   <div class="col-md-4" data-aos="fade-up">
    <div class="teacher-card text-center">
        <img src="{{ asset('assets/fr/Deepali_Manchanda.jpeg') }}" 
             class="teacher-img" alt="Deepali Manchanda">

        <h5>Deepali Manchanda</h5>

        <!-- Qualification -->
        <p class="teacher-qualification">
            <strong>Qualification:</strong> M.Sc. Botany
        </p>

        <!-- Experience -->
        <p class="teacher-experience">
            <strong>Experience:</strong> 8+ Years of Teaching Experience
        </p>
    </div>
</div>

    <div class="col-md-4" data-aos="fade-up">
    <div class="teacher-card text-center">
        <img src="{{ asset('assets/fr/') }}" 
             class="teacher-img" alt="Chaithanya S">

        <h5>Chaithanya S</h5>

        <!-- Qualification -->
        <p class="teacher-qualification">
            <strong>Qualification:</strong> M.Sc. Chemistry
        </p>

        <!-- Experience -->
        <p class="teacher-experience">
            <strong>Experience:</strong> 12+ Years of Teaching Experience
        </p>
    </div>
</div>
    <div class="col-md-4" data-aos="fade-up">
    <div class="teacher-card text-center">
        <img src="{{ asset('assets/fr/') }}" 
             class="teacher-img" alt="Kavitha">

        <h5>Kavitha</h5>

        <!-- Qualification -->
        <p class="teacher-qualification">
            <strong>Qualification:</strong> M.Tech in Computer Science
        </p>

        <!-- Experience -->
        <p class="teacher-experience">
            <strong>Experience:</strong> 10+ Years of Teaching Experience
        </p>
    </div>
</div>

   
  

</div>
    </div>
</section>
    <!-- Main Area End -->
@endsection
@push('js')

<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
    AOS.init({
        duration: 1000,
        once: true
    });

    @foreach ($tutors as $key => $tutor)
        var tutorPlayer = new Plyr('.lms-player{{ ++$key }}');
    @endforeach
</script>

@endpush