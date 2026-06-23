<?php
$pageTitle = "Frequently Asked Questions | Khan School";






$pageDescription = "Find answers to common questions about admissions, academics, facilities, fees, and school activities at Khan School.";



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
      "name":"FAQs",
      "item":"https://khanschool.kesug.com/khan-school-faqs.php"
    }
  ]
}
</script>';
//faq schema
$faqSchema = '
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What classes does Khan School offer?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Khan School offers education from Nursery to Class 12 in English, Hindi, and Gujarati mediums."
      }
    },
    {
      "@type": "Question",
      "name": "Does Khan School provide sports facilities?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, Khan School provides sports activities along with PT, Karate, Yoga, and a playground for students."
      }
    },
    {
      "@type": "Question",
      "name": "How can I apply for admission?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "You can contact the school or visit the admissions page on the official website to begin the admission process."
      }
    }
  ]
}
</script>';

include 'header.php';

?>

<!-- Page Banner -->
<div class="page-banner">
    <h2>Frequently Asked Questions</h2>
    <p>Answers to the most common questions from parents and students</p>
</div>

<!-- FAQ Categories -->
<section>
    <div class="container">

        <!-- Category Tabs -->
        <div class="faq-tabs">
            <button class="faq-tab active" onclick="showCategory('admissions')">📝 Admissions</button>
            <button class="faq-tab" onclick="showCategory('academics')">📚 Academics</button>
            <button class="faq-tab" onclick="showCategory('fees')">💰 Fees &amp; Finance</button>
            <button class="faq-tab" onclick="showCategory('facilities')">🏫 Facilities</button>
            <button class="faq-tab" onclick="showCategory('general')">ℹ️ General</button>
        </div>

        <!-- Admissions FAQs -->
        <div class="faq-category active" id="faq-admissions">
            <h3 class="faq-cat-title">📝 Admissions</h3>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Which classes are open for admission?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>Khan School accepts admissions from Nursery (age 3+) all the way through Class 12. Seats are available across all three mediums — English, Hindi, and Gujarati — subject to availability. We recommend applying early as seats fill up quickly, especially for primary classes.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>When does the admission process start?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>Admissions for the new academic year (June–July) typically open in January. However, mid-year admissions are also considered based on seat availability. Check our Admissions page or contact the school office for current-year dates.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>What documents are required for admission?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>The following documents are generally required:</p>
                    <ul class="faq-list">
                        <li>Birth certificate of the student</li>
                        <li>Aadhaar card of student and parent/guardian</li>
                        <li>Previous class marksheet / Transfer Certificate (TC)</li>
                        <li>2 recent passport-size photographs</li>
                        <li>Address proof (electricity bill, ration card, etc.)</li>
                        <li>Caste/category certificate (if applicable)</li>
                    </ul>
                    <p>Additional documents may be required for Class 11–12 depending on stream selection.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Is there an entrance test for admission?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>For Nursery to Class 3, admission is based on an informal interaction session with the child and parents — no written test. For Class 4 and above, a basic written assessment in Mathematics and Language may be conducted to place the student appropriately. This is not an elimination test but a placement tool.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Can I apply online for admission?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>Yes. You can begin your application online through our Admissions page or by calling our admission helpline at +91 98765 43210. The final admission process, including document verification and fee payment, is completed in person at the school office.</p>
                </div>
            </div>
        </div>

        <!-- Academics FAQs -->
        <div class="faq-category" id="faq-academics">
            <h3 class="faq-cat-title">📚 Academics</h3>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Which board does Khan School follow?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>Khan School follows the CBSE (Central Board of Secondary Education) curriculum for our English and Hindi Medium streams. The Gujarati Medium stream follows the Gujarat Secondary and Higher Secondary Education Board (GSEB) curriculum.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>What streams are available in Class 11 and 12?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>We offer the following streams for Class 11 and 12:</p>
                    <ul class="faq-list">
                        <li><strong>Science Stream:</strong> Physics, Chemistry, Biology / Mathematics</li>
                        <li><strong>Commerce Stream:</strong> Accountancy, Business Studies, Economics</li>
                        <li><strong>Arts/Humanities Stream:</strong> History, Geography, Political Science, Psychology</li>
                    </ul>
                    <p>Stream selection is guided by Class 10 board results and student/parent counseling sessions.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>How does the school handle weak or struggling students?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>We believe no child should be left behind. Our school offers remedial classes after school hours, one-on-one teacher support sessions, and regular parent-teacher meetings to monitor progress. Students who need extra help are identified early through periodic assessments and are given personalized attention.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Are there extra-curricular activities alongside studies?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>Absolutely. Khan School has a rich extra-curricular program including sports (cricket, football, kabaddi, etc.), karate, yoga, PT, science exhibitions, cultural events, and an Annual Function. All students are encouraged to participate and discover talents beyond academics.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>What is the medium of teaching in each stream?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>English Medium classes are taught primarily in English, with bilingual support where necessary. Hindi Medium classes use Hindi as the primary language of instruction. Gujarati Medium classes are conducted in Gujarati. All three mediums have qualified, medium-specific teachers to ensure students learn in their comfort language.</p>
                </div>
            </div>
        </div>

        <!-- Fees FAQs -->
        <div class="faq-category" id="faq-fees">
            <h3 class="faq-cat-title">💰 Fees &amp; Finance</h3>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>What is the fee structure at Khan School?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>Fees vary by class and medium. A detailed, class-wise fee structure is provided to all applicants during the admission process. You can also request the fee chart from our school office or via email at info@khanschool.edu.in. Fees are competitive and transparent with no hidden charges.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Are fees collected annually or quarterly?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>Fees are collected in quarterly installments for the convenience of families. Annual payment with a discount is also available. The payment schedule is communicated clearly at the start of each academic year, and reminders are sent before due dates.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Is there a scholarship or fee concession available?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>Yes. Khan School offers merit-based scholarships for students who achieve outstanding results in Class 10 Board examinations. Fee concessions are also available for siblings enrolled in the school and for children from economically weaker sections (EWS) as per RTE norms. Please contact the office for more details.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Are there separate fees for labs, sports, or activities?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>Basic access to the computer lab, science lab, playground, yoga, and PT sessions is included in the standard fee. Specialized coaching programs such as competitive karate training or advanced sports coaching may have a nominal additional fee, which is clearly communicated upfront.</p>
                </div>
            </div>
        </div>

        <!-- Facilities FAQs -->
        <div class="faq-category" id="faq-facilities">
            <h3 class="faq-cat-title">🏫 Facilities</h3>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Does the school have a transport facility?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>Yes. Khan School operates a fleet of school buses covering all major areas in and around Surat. Buses are GPS-tracked, driven by trained drivers, and accompanied by a female attendant for student safety. Routes and timings are available from the school office.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Is the school campus safe and secure?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>Absolutely. The campus is equipped with CCTV cameras at all entry and exit points, classrooms, labs, and corridors. Trained security guards are stationed at the school gate. Only authorized persons are permitted entry, and a digital visitor management system is used to log all visitors.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>What facilities are available in the Science Lab?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>The Science Lab is equipped for Physics, Chemistry, and Biology practicals. It includes microscopes, dissection equipment, chemical reagents (stored safely), electrical circuit boards, measurement instruments, and specimen models. The lab is supervised by qualified lab assistants during all practical sessions.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Do you have a library?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>Yes, Khan School has a well-stocked library with over 5,000 books including textbooks, reference books, fiction, encyclopedias, magazines, and newspapers in English, Hindi, and Gujarati. Students have dedicated library periods as part of their timetable. Library cards are issued to all enrolled students.</p>
                </div>
            </div>
        </div>

        <!-- General FAQs -->
        <div class="faq-category" id="faq-general">
            <h3 class="faq-cat-title">ℹ️ General</h3>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>What are the school timings?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>School runs Monday to Saturday. Timings are as follows:</p>
                    <ul class="faq-list">
                        <li><strong>Nursery to Class 2:</strong> 8:00 AM – 12:30 PM</li>
                        <li><strong>Class 3 to Class 7:</strong> 8:00 AM – 2:00 PM</li>
                        <li><strong>Class 8 to Class 12:</strong> 7:45 AM – 2:30 PM</li>
                    </ul>
                    <p>The school office is open from 8:00 AM to 4:00 PM on all working days.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>How can parents track their child's progress?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>Parents receive regular report cards after each term examination. Parent-Teacher Meetings (PTMs) are held twice a year where parents can discuss their child's academic and personal progress directly with teachers. An online student portal is also available for viewing attendance, marks, and notices in real time.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Is mid-year admission possible?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>Mid-year admissions are considered on a case-by-case basis depending on seat availability in the respective class and medium. Transfer students from other schools can apply with their Transfer Certificate (TC) and latest marksheet. Please contact the admissions office to check current vacancy status.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Where is Khan School located?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>Khan School is located at Sunrise Road, Surat, Gujarat, India. We are conveniently accessible from multiple areas of the city via our school bus routes or private transport. For directions and a map, please visit our Contact Us page.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>How do I contact the school for more queries?</span>
                    <span class="faq-icon">＋</span>
                </div>
                <div class="faq-answer">
                    <p>You can reach us via:</p>
                    <ul class="faq-list">
                        <li>📞 Phone: +91 98765 43210</li>
                        <li>✉️ Email: info@khanschool.edu.in</li>
                        <li>📍 Visit: Sunrise Road, Surat, Gujarat, India</li>
                        <li>⏰ Office Hours: Mon–Sat, 8:00 AM – 4:00 PM</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Still have questions CTA -->
        <div class="faq-cta">
            <div class="icon" style="font-size:2.2rem; margin-bottom:12px;">💬</div>
            <h3>Still have questions?</h3>
            <p>Our admissions team is happy to help. Reach out to us and we will get back to you within 24 hours.</p>
            <a href="contact-khan-school-surat.php" class="btn" style="margin-top:18px; display:inline-block;">Contact Us</a>
        </div>

    </div>
</section>

<style>
/* FAQ Tabs */
.faq-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 36px;
    justify-content: center;
}
.faq-tab {
    background: var(--bg-white);
    border: 2px solid var(--border-color);
    border-radius: 50px;
    padding: 10px 22px;
    font-size: 0.9rem;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    transition: all 0.2s ease;
    color: var(--text-dark);
}
.faq-tab:hover,
.faq-tab.active {
    background: var(--primary);
    color: #fff;
    border-color: var(--primary);
}

/* FAQ Category */
.faq-category { display: none; }
.faq-category.active { display: block; }

.faq-cat-title {
    font-size: 1.4rem;
    color: var(--primary);
    margin-bottom: 24px;
    padding-bottom: 10px;
    border-bottom: 3px solid var(--accent);
    display: inline-block;
}

/* FAQ Item */
.faq-item {
    background: var(--bg-white);
    border-radius: var(--radius);
    border: 1px solid var(--border-color);
    margin-bottom: 14px;
    box-shadow: var(--shadow);
    overflow: hidden;
}
.faq-question {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 22px;
    cursor: pointer;
    font-weight: 600;
    color: var(--text-dark);
    transition: background 0.2s;
    user-select: none;
}
.faq-question:hover {
    background: var(--bg-light);
}
.faq-question.open {
    background: var(--primary);
    color: #fff;
}
.faq-icon {
    font-size: 1.3rem;
    font-weight: 400;
    transition: transform 0.25s;
    flex-shrink: 0;
    margin-left: 14px;
}
.faq-question.open .faq-icon {
    transform: rotate(45deg);
    color: var(--accent);
}
.faq-answer {
    display: none;
    padding: 18px 22px;
    color: var(--text-muted);
    font-size: 0.95rem;
    border-top: 1px solid var(--border-color);
    line-height: 1.8;
}
.faq-answer p { margin-bottom: 10px; }
.faq-answer p:last-child { margin-bottom: 0; }
.faq-list {
    margin: 10px 0 10px 20px;
    color: var(--text-muted);
}
.faq-list li { margin-bottom: 6px; }

/* CTA Box */
.faq-cta {
    background: var(--bg-white);
    border: 2px solid var(--border-color);
    border-radius: var(--radius);
    padding: 40px 30px;
    text-align: center;
    margin-top: 40px;
    box-shadow: var(--shadow);
}
.faq-cta h3 {
    font-size: 1.5rem;
    color: var(--primary);
    margin-bottom: 10px;
}
.faq-cta p { color: var(--text-muted); }
</style>

<script>
function showCategory(cat) {
    document.querySelectorAll('.faq-category').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.faq-tab').forEach(el => el.classList.remove('active'));
    document.getElementById('faq-' + cat).classList.add('active');
    event.target.classList.add('active');
}
function toggleFaq(el) {
    const answer = el.nextElementSibling;
    const isOpen = el.classList.contains('open');
    // Close all in same category
    el.closest('.faq-category').querySelectorAll('.faq-question').forEach(q => {
        q.classList.remove('open');
        q.nextElementSibling.style.display = 'none';
    });
    if (!isOpen) {
        el.classList.add('open');
        answer.style.display = 'block';
    }
}
</script>

<?php include 'footer.php'; ?>