@extends('layouts.portfolio')

@section('title', $portfolio['name'] . ' - Portfolio')

@section('content')

<!-- Hero Section -->

<section class="hero-section">

    <div class="container">

        <img src="{{ $portfolio['profile_image'] }}" alt="{{ $portfolio['name'] }}" class="profile-img">

        <h1 class="display-4 mb-3">{{ $portfolio['name'] }}</h1>

        <h3 class="mb-4">{{ $portfolio['title'] }}</h3>

        <p class="lead mb-4">{{ $portfolio['bio'] }}</p>

    </div>

</section>

<!-- About Section -->

<section id="about" class="section">

    <div class="container">

        <h2 class="section-title">About Me</h2>

       <p>Mahilig ako mag laro ng mga online game, like LOL,ML. Mahilig rin ako mag luto lalo na pag may pera ako. Nag cocode rin ako pero nag aaral palang kaya di pa masyadong magaling at maalam</p>

    </div>

</section>

<!-- Projects Section -->

<section id="projects" class="section bg-light">

    <div class="container">

        <h2 class="section-title">My Projects</h2>

       Alright, As a first-year IT student diving into your first semester, you totally got this! You can launch your digital identity by crafting a personal portfolio website with HTML and CSS to showcase your skills and ignite your career, unleash your design skills by creating a captivating landing page for a fictional business mastering HTML and CSS for visual impact, forge your desktop application skills by constructing a functional text editor mastering file I/O and GUI programming with Python or Java, harness conversion power by implementing a versatile unit converter application strengthening your programming fundamentals and mathematical prowess, or architect a contact management solution by developing a command-line address book mastering data storage and manipulation in Python or C#! You've got so many awesome choices, and I know you'll rock whatever you pick.

    </div>

</section>

<!-- Contact Section -->

<section id="contact" class="section">

    <div class="container">

        <h2 class="section-title">Get In Touch</h2>

        <p>FB: PaulSantiago</p>
        <p>GMAIL:paulsantiago296@gmail.com</p>
        <p>NUMBER:09564805678</p>

    </div>

</section>

@endsection