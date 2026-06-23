<?php
$pageTitle = "Parent & Student Reviews | Khan School";





$pageDescription = "Read reviews and testimonials from parents and students about the quality education and learning experience at Khan School.";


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
      "name":"Reviews",
      "item":"https://khanschool.kesug.com/khan-school-reviews.php"
    }
  ]
}
</script>';
include 'header.php';

?>

<!-- Page Banner -->
<div class="page-banner">
    <h2>Reviews &amp; Testimonials</h2>
    <p>Hear what our school family has to say about their experience at Khan School</p>
</div>

<!-- Rating Summary -->
<section style="background-color: var(--bg-white);">
    <div class="container">
        <div class="rating-summary">
            <div class="rating-big">
                <span class="rating-score">4.8</span>
                <div class="rating-stars">★★★★★</div>
                <p>Overall Rating</p>
                <span class="rating-count">Based on 200+ reviews</span>
            </div>
            <div class="rating-bars">
                <div class="rating-bar-row">
                    <span>5 ★</span>
                    <div class="bar-track"><div class="bar-fill" style="width:82%"></div></div>
                    <span>82%</span>
                </div>
                <div class="rating-bar-row">
                    <span>4 ★</span>
                    <div class="bar-track"><div class="bar-fill" style="width:12%"></div></div>
                    <span>12%</span>
                </div>
                <div class="rating-bar-row">
                    <span>3 ★</span>
                    <div class="bar-track"><div class="bar-fill" style="width:4%"></div></div>
                    <span>4%</span>
                </div>
                <div class="rating-bar-row">
                    <span>2 ★</span>
                    <div class="bar-track"><div class="bar-fill" style="width:1%"></div></div>
                    <span>1%</span>
                </div>
                <div class="rating-bar-row">
                    <span>1 ★</span>
                    <div class="bar-track"><div class="bar-fill" style="width:1%"></div></div>
                    <span>1%</span>
                </div>
            </div>
            <div class="rating-categories">
                <div class="rating-cat">
                    <span class="cat-label">Teaching Quality</span>
                    <span class="cat-stars">★★★★★</span>
                    <span class="cat-score">4.9</span>
                </div>
                <div class="rating-cat">
                    <span class="cat-label">Infrastructure</span>
                    <span class="cat-stars">★★★★★</span>
                    <span class="cat-score">4.8</span>
                </div>
                <div class="rating-cat">
                    <span class="cat-label">Safety &amp; Security</span>
                    <span class="cat-stars">★★★★★</span>
                    <span class="cat-score">4.9</span>
                </div>
                <div class="rating-cat">
                    <span class="cat-label">Sports &amp; Activities</span>
                    <span class="cat-stars">★★★★☆</span>
                    <span class="cat-score">4.7</span>
                </div>
                <div class="rating-cat">
                    <span class="cat-label">Value for Money</span>
                    <span class="cat-stars">★★★★★</span>
                    <span class="cat-score">4.8</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Reviews -->
<section>
    <div class="container">
        <div class="section-title">
            <h3>What Parents Are Saying</h3>
            <p>Genuine experiences from the Khan School community</p>
        </div>

        <!-- Featured / Hero Review -->
        <div class="review-featured">
            <div class="review-quote-icon">❝</div>
            <p class="review-featured-text">"Khan School has been a blessing for our family. My daughter joined in Class 1 and is now in Class 9. Over these eight years, we have seen her grow not just academically but as a confident, kind, and curious human being. The teachers truly care about each child, and that makes all the difference."</p>
            <div class="review-featured-author">
                <div class="review-avatar" style="background: var(--primary);">SM</div>
                <div>
                    <strong>Sunita Mehta</strong>
                    <span>Parent — Class 9, English Medium</span>
                </div>
                <div class="review-stars">★★★★★</div>
            </div>
        </div>

        <!-- Review Grid -->
        <div class="grid-3" style="margin-top: 40px;">

            <div class="review-card">
                <div class="review-header">
                    <div class="review-avatar" style="background:#1e3a8a;">RA</div>
                    <div>
                        <strong>Rafiq Ansari</strong>
                        <span class="review-role">Parent — Class 7, Gujarati Medium</span>
                    </div>
                </div>
                <div class="review-stars">★★★★★</div>
                <p class="review-text">"Gujarati Medium mein itni acchi shiksha milegi, yeh humne nahi socha tha. Yahan ke teachers bahut dedicated hain aur bacchon ko personally samajhte hain. Humare beta ne class 5 se yahan padhna shuru kiya aur ab uski progress dekhke dil khush ho jata hai."</p>
                <span class="review-tag">📖 Gujarati Medium</span>
            </div>

            <div class="review-card">
                <div class="review-header">
                    <div class="review-avatar" style="background:#0f6b3a;">PD</div>
                    <div>
                        <strong>Priya Desai</strong>
                        <span class="review-role">Parent — Class 4 &amp; Class 6</span>
                    </div>
                </div>
                <div class="review-stars">★★★★★</div>
                <p class="review-text">"Both my children study here and I couldn't be happier. The school maintains excellent safety standards — I always feel at peace knowing they are here. The Annual Function this year was absolutely stunning. My son's drama performance left the entire audience speechless!"</p>
                <span class="review-tag">🎭 Annual Function</span>
            </div>

            <div class="review-card">
                <div class="review-header">
                    <div class="review-avatar" style="background:#7c3aed;">AK</div>
                    <div>
                        <strong>Arjun Kapoor</strong>
                        <span class="review-role">Parent — Class 11, Science Stream</span>
                    </div>
                </div>
                <div class="review-stars">★★★★★</div>
                <p class="review-text">"My son struggled in his previous school but after joining Khan School in Class 9, the teachers identified his learning gaps and gave him personalized attention. He scored 91% in Class 10 boards! The science lab facilities are excellent and the teachers make concepts very clear."</p>
                <span class="review-tag">🔬 Science Lab</span>
            </div>

            <div class="review-card">
                <div class="review-header">
                    <div class="review-avatar" style="background:#b45309;">FK</div>
                    <div>
                        <strong>Fatima Khan</strong>
                        <span class="review-role">Parent — Class 2 &amp; Nursery</span>
                    </div>
                </div>
                <div class="review-stars">★★★★★</div>
                <p class="review-text">"From Nursery level, the teachers here are so gentle and nurturing. My younger one was very shy but within two months she started coming home and talking about her friends and teachers with so much excitement. The school truly creates a home-like atmosphere for little ones."</p>
                <span class="review-tag">🌱 Nursery Program</span>
            </div>

            <div class="review-card">
                <div class="review-header">
                    <div class="review-avatar" style="background:#0e7490;">VR</div>
                    <div>
                        <strong>Vikram Rathod</strong>
                        <span class="review-role">Parent — Class 8, Sports Focus</span>
                    </div>
                </div>
                <div class="review-stars">★★★★★</div>
                <p class="review-text">"My son is passionate about cricket and Khan School has been amazing in supporting his talent. The sports coaching is top quality and the Karate instructor is a certified black belt who is also incredibly patient with the kids. He won the district-level under-14 karate championship!"</p>
                <span class="review-tag">🥋 Karate &amp; Sports</span>
            </div>

            <div class="review-card">
                <div class="review-header">
                    <div class="review-avatar" style="background:#be185d;">NS</div>
                    <div>
                        <strong>Nandini Shah</strong>
                        <span class="review-role">Parent — Class 5, Hindi Medium</span>
                    </div>
                </div>
                <div class="review-stars">★★★★★</div>
                <p class="review-text">"Hindi Medium mein padhane ka decision sahi raha. Yahan ke teachers sirf syllabus nahin padhate — woh values bhi sikhate hain. Yoga aur PT sessions ki wajah se mere bete ka focus aur discipline bahut improve hua hai. School ki fees bhi reasonable hai."</p>
                <span class="review-tag">🧘 Yoga &amp; PT</span>
            </div>

            <div class="review-card">
                <div class="review-header">
                    <div class="review-avatar" style="background:#065f46;">MP</div>
                    <div>
                        <strong>Meera Patel</strong>
                        <span class="review-role">Parent — Class 12 Graduate (Alumni)</span>
                    </div>
                </div>
                <div class="review-stars">★★★★★</div>
                <p class="review-text">"My daughter completed her entire schooling from Nursery to Class 12 at Khan School. She is now in her second year of engineering. I give a lot of credit to this school for building her problem-solving mindset, confidence, and work ethic. We are forever grateful to the entire Khan School family."</p>
                <span class="review-tag">🎓 Nursery to Class 12</span>
            </div>

            <div class="review-card">
                <div class="review-header">
                    <div class="review-avatar" style="background:#92400e;">ZB</div>
                    <div>
                        <strong>Zaid Baig</strong>
                        <span class="review-role">Parent — Class 3, Computer Lab</span>
                    </div>
                </div>
                <div class="review-stars">★★★★☆</div>
                <p class="review-text">"The computer lab is very impressive for a school — 40+ computers, all working, all with internet. My son is learning basic coding at Class 3 level which I think is great preparation for the future. The only reason I didn't give 5 stars is that I'd love to see even more after-school tech activities added."</p>
                <span class="review-tag">💻 Computer Lab</span>
            </div>

            <div class="review-card">
                <div class="review-header">
                    <div class="review-avatar" style="background:#1e3a8a;">HJ</div>
                    <div>
                        <strong>Hetal Joshi</strong>
                        <span class="review-role">Parent — Class 10, Commerce Stream</span>
                    </div>
                </div>
                <div class="review-stars">★★★★★</div>
                <p class="review-text">"The commerce teachers at Khan School are outstanding. They don't just teach from textbooks — they use real business examples, case studies, and projects that make learning relevant and interesting. My daughter topped the school in Commerce in Class 10 and is very excited for Class 11."</p>
                <span class="review-tag">📊 Commerce Stream</span>
            </div>

        </div>
    </div>
</section>

<!-- Alumni Section -->
<section style="background-color: var(--bg-white);">
    <div class="container">
        <div class="section-title">
            <h3>Alumni Speak</h3>
            <p>Our former students look back on their Khan School journey</p>
        </div>
        <div class="grid-3">
            <div class="alumni-card">
                <div class="alumni-icon">👨‍⚕️</div>
                <h4>Dr. Imran Sheikh</h4>
                <span class="alumni-batch">Class of 2010 · MBBS, Surat Medical College</span>
                <p>"Khan School gave me the discipline and curiosity to pursue medicine. My biology teacher Mr. Pandey spent extra hours helping me with practicals and concepts. I owe my career start to the foundation built here."</p>
            </div>
            <div class="alumni-card">
                <div class="alumni-icon">👩‍💻</div>
                <h4>Riya Trivedi</h4>
                <span class="alumni-batch">Class of 2016 · Software Engineer, Bengaluru</span>
                <p>"The computer lab was where my love for programming started. By Class 8, I was already writing basic programs. Khan School's tech-forward approach was ahead of its time and it set me on the path to becoming a software engineer."</p>
            </div>
            <div class="alumni-card">
                <div class="alumni-icon">🏆</div>
                <h4>Karim Shaikh</h4>
                <span class="alumni-batch">Class of 2019 · State-Level Athlete</span>
                <p>"My sports career began on the Khan School playground. Coach Verma recognized my potential in Class 5 and trained me rigorously. I went on to represent Gujarat in athletics. The school's sports program is truly world-class."</p>
            </div>
        </div>
    </div>
</section>

<!-- Submit Review CTA -->
<section>
    <div class="container">
        <div class="review-submit-box">
            <div style="font-size:2.5rem; margin-bottom:14px;">✍️</div>
            <h3>Share Your Experience</h3>
            <p>Are you a parent or former student of Khan School? We'd love to hear your story and feedback.</p>
            <div class="submit-options">
                <div class="submit-opt">
                    <span class="submit-icon">📧</span>
                    <div>
                        <strong>Send us a review by email</strong>
                        <span>info@khanschool.edu.in</span>
                    </div>
                </div>
                <div class="submit-opt">
                    <span class="submit-icon">📞</span>
                    <div>
                        <strong>Call us during office hours</strong>
                        <span>+91 98765 43210 · Mon–Sat 8AM–4PM</span>
                    </div>
                </div>
                <div class="submit-opt">
                    <span class="submit-icon">📍</span>
                    <div>
                        <strong>Visit us in person</strong>
                        <span>Sunrise Road, Surat, Gujarat</span>
                    </div>
                </div>
            </div>
            <a href="contact-khan-school-surat.php" class="btn" style="margin-top:24px; display:inline-block;">Get in Touch</a>
        </div>
    </div>
</section>

<style>
/* Rating Summary */
.rating-summary {
    display: grid;
    grid-template-columns: auto 1fr auto;
    gap: 40px;
    align-items: center;
    background: var(--bg-white);
    padding: 36px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--border-color);
}
.rating-big {
    text-align: center;
}
.rating-score {
    font-size: 4rem;
    font-weight: 900;
    color: var(--primary);
    display: block;
    line-height: 1;
}
.rating-big .rating-stars {
    font-size: 1.4rem;
    color: var(--accent);
    margin: 6px 0;
}
.rating-big p {
    font-weight: 600;
    color: var(--text-dark);
    font-size: 0.95rem;
}
.rating-count {
    font-size: 0.82rem;
    color: var(--text-muted);
}
/* Bar chart */
.rating-bar-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 10px;
    font-size: 0.9rem;
    color: var(--text-muted);
}
.bar-track {
    flex: 1;
    height: 10px;
    background: var(--bg-light);
    border-radius: 10px;
    overflow: hidden;
}
.bar-fill {
    height: 100%;
    background: var(--accent);
    border-radius: 10px;
}
/* Category ratings */
.rating-categories { display: flex; flex-direction: column; gap: 10px; }
.rating-cat {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.9rem;
}
.cat-label { min-width: 130px; color: var(--text-dark); font-weight: 600; }
.cat-stars { color: var(--accent); font-size: 0.95rem; }
.cat-score { color: var(--primary); font-weight: 700; }

/* Featured Review */
.review-featured {
    background: linear-gradient(135deg, var(--primary) 0%, #3b5bdb 100%);
    color: #fff;
    border-radius: 14px;
    padding: 40px;
    position: relative;
    margin-bottom: 10px;
}
.review-quote-icon {
    font-size: 5rem;
    color: var(--accent);
    line-height: 1;
    font-family: Georgia, serif;
    position: absolute;
    top: 16px;
    left: 26px;
    opacity: 0.5;
}
.review-featured-text {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #e6eaf5;
    margin-bottom: 24px;
    padding-top: 20px;
}
.review-featured-author {
    display: flex;
    align-items: center;
    gap: 14px;
}
.review-featured-author strong { display: block; color: #fff; }
.review-featured-author span { font-size: 0.88rem; color: #b0bce8; }
.review-featured .review-stars { font-size: 1.2rem; color: var(--accent); margin-left: auto; }

/* Review Cards */
.review-card {
    background: var(--bg-white);
    border-radius: var(--radius);
    border: 1px solid var(--border-color);
    padding: 24px;
    box-shadow: var(--shadow);
    transition: transform 0.2s, box-shadow 0.2s;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.review-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 24px rgba(30,58,138,0.13);
}
.review-header {
    display: flex;
    align-items: center;
    gap: 12px;
}
.review-header strong { display: block; font-size: 0.97rem; color: var(--text-dark); }
.review-role { font-size: 0.8rem; color: var(--text-muted); }
.review-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 700;
    font-size: 0.95rem;
    flex-shrink: 0;
}
.review-stars { font-size: 1rem; color: var(--accent); }
.review-text {
    font-size: 0.9rem;
    color: var(--text-muted);
    line-height: 1.7;
    flex: 1;
}
.review-tag {
    font-size: 0.78rem;
    background: var(--bg-light);
    border: 1px solid var(--border-color);
    border-radius: 50px;
    padding: 4px 12px;
    color: var(--primary);
    font-weight: 600;
    display: inline-block;
    width: fit-content;
}

/* Alumni Cards */
.alumni-card {
    background: var(--bg-white);
    border-radius: var(--radius);
    border: 1px solid var(--border-color);
    padding: 28px 22px;
    box-shadow: var(--shadow);
    text-align: center;
    transition: transform 0.2s;
}
.alumni-card:hover { transform: translateY(-4px); }
.alumni-icon { font-size: 2.5rem; margin-bottom: 12px; }
.alumni-card h4 { color: var(--primary); margin-bottom: 4px; }
.alumni-batch {
    font-size: 0.8rem;
    color: var(--accent);
    font-weight: 600;
    display: block;
    margin-bottom: 12px;
}
.alumni-card p { font-size: 0.9rem; color: var(--text-muted); line-height: 1.7; }

/* Submit Review Box */
.review-submit-box {
    background: var(--bg-white);
    border-radius: var(--radius);
    border: 2px solid var(--border-color);
    padding: 46px 36px;
    text-align: center;
    box-shadow: var(--shadow);
}
.review-submit-box h3 { font-size: 1.6rem; color: var(--primary); margin-bottom: 10px; }
.review-submit-box p { color: var(--text-muted); margin-bottom: 28px; }
.submit-options {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 24px;
    margin-top: 10px;
}
.submit-opt {
    display: flex;
    align-items: center;
    gap: 14px;
    background: var(--bg-light);
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 16px 22px;
    text-align: left;
    min-width: 220px;
}
.submit-icon { font-size: 1.8rem; }
.submit-opt strong { display: block; color: var(--text-dark); font-size: 0.9rem; }
.submit-opt span { font-size: 0.82rem; color: var(--text-muted); }

@media (max-width: 850px) {
    .rating-summary { grid-template-columns: 1fr; text-align: center; }
    .cat-label { min-width: 100px; }
    .review-featured-author { flex-wrap: wrap; }
    .review-featured .review-stars { margin-left: 0; }
}
</style>

<?php include 'footer.php'; ?>