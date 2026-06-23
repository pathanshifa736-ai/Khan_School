<?php

$pageTitle = "About Khan School | Trusted School in Surat";

$pageDescription = "Learn about Khan School, a leading educational institution in Surat providing quality education, experienced teachers, modern facilities, and holistic student development.
";




$breadcrumbSchema = '
<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"BreadcrumbList",
  "itemListElement":[
    {
      "@type":"ListItem",
      "position":1,
      "name":"Home",
      "item":"https://khanschool.kesug.com/"
    },
    {
      "@type":"ListItem",
      "position":2,
      "name":"About Us",
      "item":"https://khanschool.kesug.com/about-khan-school.php"
    }
  ]
}
</script>';
include 'header.php';
?>

    <!-- Page Banner -->
    <div class="page-banner">
        <h1>About Khan School</h1>
      <p>Discover our journey, educational values, dedicated faculty, and commitment to nurturing young minds with quality learning and holistic development in Surat.</p>
    </div>

    <!-- School History -->
    <section>
        <div class="container">
            <div class="section-title">
                <h3>Our History</h3>
                <p>A journey of growth and excellence</p>
            </div>
            <div class="timeline">
                <div class="timeline-item">
                    <h4>1998 - The Beginning</h4>
                    <p>Khan School was founded with just 50 students and 6 teachers, with a vision to provide affordable, quality education to children in Surat.</p>
                </div>
                <div class="timeline-item">
                    <h4>2005 - New Campus</h4>
                    <p>The school moved to a larger, purpose-built campus with modern classrooms, a library, and dedicated playgrounds to support a growing student body.</p>
                </div>
                <div class="timeline-item">
                    <h4>2012 - Senior Secondary Recognition</h4>
                    <p>Khan School was officially recognized to offer education up to Grade 12, with Science, Commerce, and Arts streams.</p>
                </div>
                <div class="timeline-item">
                    <h4>2020 - Digital Learning</h4>
                    <p>Smart classrooms and digital learning tools were introduced across all grades to enhance the teaching and learning experience.</p>
                </div>
                <div class="timeline-item">
                    <h4>Today</h4>
                    <p>With over 1,500 students and 80+ staff members, Khan School continues to be a leading institution known for academic excellence and strong values.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section style="background-color: var(--bg-white);">
        <div class="container">
            <div class="section-title">
                <h3>Mission & Vision</h3>
                <p>What drives us every day</p>
            </div>
            <div class="grid-2">
                <div class="card">
                    <div class="icon">🎯</div>
                    <h4>Our Mission</h4>
                    <p><p>Our mission is to provide a safe and supportive learning environment where students grow academically, build good values, and gain the confidence to succeed. We believe learning should be simple, enjoyable, and useful in everyday life.</p></p>
                </div>
                <div class="card">
                    <div class="icon">🌟</div>
                    <h4>Our Vision</h4>
                    <p>Our vision is to help every student become a confident, responsible, and kind individual. We aim to inspire a love for learning and prepare students to achieve their goals while making a positive difference in society.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Faculty Information -->
    <section>
        <div class="container">
            <div class="section-title">
                <h3>Our Faculty</h3>
                <p>Dedicated educators guiding our students</p>
            </div>
            <div class="grid-2">
                <div class="about-text">
                    <h3>Experienced & Caring Teachers</h3>
                    <p>Our faculty consists of well-qualified, trained, and passionate educators who are committed to bringing out the best in every student. Teachers regularly attend workshops and training programs to stay updated with the latest teaching methods.</p>
                    <p>Beyond academics, our staff also mentors students in sports, arts, and extracurricular activities, helping them discover and develop talents beyond the classroom.</p>
                    <p>Every teacher at Khan School maintains an open-door policy, encouraging students and parents to discuss progress, concerns, and ideas at any time.</p>
                </div>
                <div class="card">
                    <h4>Faculty Highlights</h4>
                    <p>✔ Postgraduate and B.Ed qualified teachers</p>
                    <p>✔ Subject specialists for Science, Maths, English, and Languages</p>
                    <p>✔ Dedicated counselors for student well-being</p>
                    <p>✔ Sports coaches and activity instructors</p>
                    <p>✔ Regular parent-teacher meetings</p>
                </div>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>
