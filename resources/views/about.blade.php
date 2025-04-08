<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/about.css', 'resources/js/about.js'])
    <title>Document</title>
</head>

<body>
    @include('layouts.header')

    <section class="our-story-section">
        <div class="story-content">
            <h2>OUR STORY</h2>
            {{-- Replace placeholder text with your actual story content --}}
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Explicabo officia necessitatibus magnam
                accusamus laborum esse exercitationem commodi. Quis quisquam reiciendis dolorum ad facere, provident sit
                tenetur aperiam nulla facilis pariatur.</p>
        </div>
    </section>

    <section class="content-section about-section">
        {{-- Centered Heading --}}
        <h2>ABOUT CEBU CITY UNIVERSITY FINDER AND PROGRAM RECOMMENDATIONS</h2>
        {{-- Note: Corrected spelling of Recommendations --}}

        {{-- Left-aligned paragraph text --}}
        <p>
            Cebu City University Finders and Program Recommendations is a comprehensive platform designed to help
            students
            discover the best universities and academic programs within Cebu City. Our system provides up-to-date
            information on
            various universities, including their offered courses, admission requirements, and campus facilities. By
            utilizing smart
            recommendations, we match students with programs that align with their interests, skills, and career goals.
            With an easy-to-navigate
            interface, users can efficiently compare different institutions and make informed decisions about their
            education.
            We aim to simplify the university selection process, ensuring that students find the right fit for their
            academic journey.
            Whether you're a high school graduate exploring options or a professional looking for further studies, our
            system is here to
            guide you every step of the way.
        </p>
    </section>

    <section class="content-section team-intro-section">
        {{-- Centered Heading --}}
        <h2>MEET OUR TEAM</h2>
    </section>


    <div class="team-circles">
        <img src="{{ asset('imgs/james.png') }}" alt="Casicas, James M." class="team-circle"
            data-img-src="{{ asset('imgs/james.png') }}" data-name="James M. Casicas" data-role="UI/UX DESIGNER"
            data-description="I bring ideas to life through intuitive and visually appealing designs. My job is to make sure users enjoy every click and interaction with our system. I combine creativity with usability to ensure everything looks great and works smoothly.">

        <img src="{{ asset('imgs/ang.png') }}" alt="Ang, Joost Laven" class="team-circle"
            data-img-src="{{ asset('imgs/ang.png') }}" data-name="Ang, joost laven" data-role="RESEARCHER"
            data-description="I dive deep into user needs, behavior, and trends. My role is all about understanding the “why” behind the system – gathering insights, analyzing data, and making sure we're building solutions that truly matter.">

        <img src="{{ asset('imgs/singson.png') }}" alt="Singson, Johnrey" class="team-circle"
            data-img-src="{{ asset('imgs/singson.png') }}" data-name="Singson, Johnrey"
            data-role="DOCUMENTATION SPECIALIST"
            data-description="I turn complex information into clear, organized, and useful content. Whether it’s technical docs, reports, or user guides, I ensure everything is easy to understand and well-documented for future reference.">

        <img src="{{ asset('imgs/junel.png') }}" alt="Abelgas, Junel" class="team-circle"
            data-img-src="{{ asset('imgs/junel.png') }}" data-name="Abelgas, Junel" data-role="SYSTEM ANALYST"
            data-description="I’m the bridge between problems and solutions. I analyze processes, identify requirements, and help shape the structure of our system to make sure everything functions logically and efficiently.">

        <img src="{{ asset('imgs/james.png') }}" alt="Alinghawa, Mike S." class="team-circle"
            data-img-src=" {{ asset('imgs/james.png') }}" data-name="Alinghawa, Mike S." data-role="BACKEND DEVELOPER"
            data-description="I work behind the scenes to make the system run smoothly. From servers to databases and logic – I build the core functionality that powers the entire experience, ensuring it’s fast, secure, and reliable.">

        <img src="{{ asset('imgs/aldwin.png') }}" alt="Tumulak, Aldwin" class="team-circle"
            data-img-src="{{ asset('imgs/aldwin.png') }}" data-name="Tumulak, Aldwin" data-role="PROJECT MANAGER"
            data-description="I keep everything on track. From setting goals to managing timelines and making sure everyone stays aligned, I help the team stay organized and motivated – turning ideas into delivered projects.">

        <img src="{{ asset('imgs/kate.png') }}" alt="Pahilangco, Kate L." class="team-circle"
            data-img-src="{{ asset('imgs/kate.png') }}" data-name="Pahilangco, Kate L." data-role="FRONTEND DEVELOPER"
            data-description="I turn design into reality. My role is to code the parts of the system users interact with – making sure it looks great, feels smooth, and works perfectly across devices and browsers.">



    </div>



    <div id="team-member-detail-placeholder" class="team-detail-card">

        <button class="close-detail-btn" aria-label="Close details">&times;</button>
        <img id="detail-img" src="" alt="" class="detail-img">
        <div class="detail-info">
            <h3 id="detail-name"></h3>
            <p id="role"></p>
            <p id="detail-description"></p>
        </div>
    </div>

    <section class="mvg-section">
        <div class="mvg-container">
    
            <div class="mvg-box mission-box">
                <h3>MISSION</h3>
                <p>To provide accurate, up-to-date, and personalized recommendations for universities and programs in Cebu City, ensuring that students make informed decisions that align with their educational and career aspirations.</p>
            </div>
    
            <div class="mvg-box vision-box">
                <h3>VISION</h3>
                <p>Cebu City University Finders envisions being the leading platform in guiding students and professionals toward the best educational institutions in Cebu City, fostering academic excellence, career success, and lifelong learning.</p>
            </div>
    
            <div class="mvg-box goal-box">
                <h3>GOAL</h3>
                <p>To simplify and enhance the university selection process by offering reliable information, expert guidance, and tailored recommendations that empower students to choose the best institution for their academic and professional growth.</p>
            </div>
    
        </div>
    </section>

    @include('layouts.sidebar')
    @include('layouts.footer')

</body>

</html>
