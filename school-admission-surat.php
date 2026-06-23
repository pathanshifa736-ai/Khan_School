<?php
$pageTitle = "Admissions Open | Khan School Surat";


$pageDescription = "Apply for admission at Khan School for Nursery to Class 12. Get complete admission details, eligibility, and enrollment process.";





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
      "name":"Admissions",
      "item":"https://khanschool.kesug.com/school-admission-surat.php"
    }
  ]
}
</script>';
include 'header.php';

// Simple form handling (demo only - does not store data permanently)
$formSubmitted = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentName = htmlspecialchars($_POST['student_name'] ?? '');
    $parentName  = htmlspecialchars($_POST['parent_name'] ?? '');
    $grade       = htmlspecialchars($_POST['grade'] ?? '');
    $email       = htmlspecialchars($_POST['email'] ?? '');
    $phone       = htmlspecialchars($_POST['phone'] ?? '');

    if ($studentName && $parentName && $grade && $email && $phone) {
        $formSubmitted = true;
        // In a real project, you would save this data to a database
        // or send it via email using PHP's mail() function.
    }
}
?>

    <!-- Page Banner -->
    <div class="page-banner">
        <h1>Admissions at Khan School</h1>
       <p>Start your child’s journey with quality education and a bright future.</p>
    </div>

    <!-- Admission Process -->
    <section>
        <div class="container">
            <div class="section-title">
                <h3>School Admission Process</h3>
                <p>Simple steps to enroll your child</p>
            </div>
            <div class="grid-3">
                <div class="card">
                    <div class="icon">1️⃣</div>
                    <h4>Enquiry & Campus Visit</h4>
                    <p>Visit the school office or fill out the online enquiry form to learn more about our programs and facilities.</p>
                </div>
                <div class="card">
                    <div class="icon">2️⃣</div>
                    <h4>Application Form</h4>
                    <p>Submit the completed application form along with the required documents to the admissions office.</p>
                </div>
                <div class="card">
                    <div class="icon">3️⃣</div>
                    <h4>Assessment / Interaction</h4>
                    <p>Depending on the grade, students may have a basic interaction or assessment to understand their learning level.</p>
                </div>
                <div class="card">
                    <div class="icon">4️⃣</div>
                    <h4>Document Verification</h4>
                    <p>Original documents such as birth certificate, previous report card, and transfer certificate are verified.</p>
                </div>
                <div class="card">
                    <div class="icon">5️⃣</div>
                    <h4>Fee Payment</h4>
                    <p>Pay the admission and term fees as per the fee structure to confirm the seat for your child.</p>
                </div>
                <div class="card">
                    <div class="icon">6️⃣</div>
                    <h4>Confirmation</h4>
                    <p>Receive confirmation of admission along with class allotment, uniform details, and the school calendar.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Eligibility Criteria -->
    <section style="background-color: var(--bg-white);">
        <div class="container">
            <div class="section-title">
                <h3>Eligibility Criteria</h3>
                <p>Age requirements for each grade level</p>
            </div>
            <div class="table-wrapper">
                <table>
                    <tr>
                        <th>Grade</th>
                        <th>Minimum Age (as on 1st June)</th>
                        <th>Required Documents</th>
                    </tr>
                    <tr>
                        <td>Nursery</td>
                        <td>3 years</td>
                        <td>Birth Certificate, Address Proof</td>
                    </tr>
                    <tr>
                        <td>LKG</td>
                        <td>4 years</td>
                        <td>Birth Certificate, Address Proof</td>
                    </tr>
                    <tr>
                        <td>UKG</td>
                        <td>5 years</td>
                        <td>Birth Certificate, Previous School Report</td>
                    </tr>
                    <tr>
                        <td>Grade 1</td>
                        <td>6 years</td>
                        <td>Birth Certificate, Report Card, Transfer Certificate</td>
                    </tr>
                    <tr>
                        <td>Grade 2 - 8</td>
                        <td>As applicable</td>
                        <td>Report Card, Transfer Certificate, Address Proof</td>
                    </tr>
                    <tr>
                        <td>Grade 9 - 11</td>
                        <td>As applicable</td>
                        <td>Report Card, Transfer Certificate, Migration Certificate (if any)</td>
                    </tr>
                </table>
            </div>
        </div>
    </section>

    <!-- Fee Structure -->
    <section>
        <div class="container">
            <div class="section-title">
                <h3>Fee Structure</h3>
                <p>Annual fee details (approximate, per academic year)</p>
            </div>
            <div class="table-wrapper">
                <table>
                    <tr>
                        <th>Grade Level</th>
                        <th>Admission Fee (One-time)</th>
                        <th>Annual Tuition Fee</th>
                        <th>Transport Fee (Optional)</th>
                    </tr>
                    <tr>
                        <td>Nursery - UKG</td>
                        <td>₹ 5,000</td>
                        <td>₹ 35,000</td>
                        <td>₹ 8,000</td>
                    </tr>
                    <tr>
                        <td>Grade 1 - 5</td>
                        <td>₹ 6,000</td>
                        <td>₹ 42,000</td>
                        <td>₹ 9,000</td>
                    </tr>
                    <tr>
                        <td>Grade 6 - 8</td>
                        <td>₹ 7,000</td>
                        <td>₹ 48,000</td>
                        <td>₹ 9,500</td>
                    </tr>
                    <tr>
                        <td>Grade 9 - 10</td>
                        <td>₹ 8,000</td>
                        <td>₹ 55,000</td>
                        <td>₹ 10,000</td>
                    </tr>
                    <tr>
                        <td>Grade 11 - 12</td>
                        <td>₹ 9,000</td>
                        <td>₹ 60,000</td>
                        <td>₹ 10,000</td>
                    </tr>
                </table>
            </div>
            <p style="text-align:center; color: var(--text-muted); margin-top:14px;">
                * Fees are indicative and may change as per the latest fee circular issued by the school administration.
            </p>
        </div>
    </section>

    <!-- Application Form -->
    <section style="background-color: var(--bg-white);">
        <div class="container">
            <div class="section-title">
                <h3>Online Application Form</h3>
                <p>Fill in the details below to apply for admission</p>
            </div>

            <?php if ($formSubmitted): ?>
                <div class="form-success">
                    ✅ Thank you, <?php echo $studentName; ?>! Your application has been received successfully. Our admissions team will contact you shortly.
                </div>
            <?php endif; ?>

            <div class="form-box">
                <form action="admissions.php" method="POST">
                    <div class="grid-2">
                        <div class="form-group">
                            <label for="student_name">Student Full Name</label>
                            <input type="text" id="student_name" name="student_name" placeholder="Enter student's full name" required>
                        </div>
                        <div class="form-group">
                            <label for="parent_name">Parent / Guardian Name</label>
                            <input type="text" id="parent_name" name="parent_name" placeholder="Enter parent's full name" required>
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label for="grade">Applying for Grade</label>
                            <select id="grade" name="grade" required>
                                <option value="">-- Select Grade --</option>
                                <option value="Nursery">Nursery</option>
                                <option value="LKG">LKG</option>
                                <option value="UKG">UKG</option>
                                <option value="Grade 1">Grade 1</option>
                                <option value="Grade 2">Grade 2</option>
                                <option value="Grade 3">Grade 3</option>
                                <option value="Grade 4">Grade 4</option>
                                <option value="Grade 5">Grade 5</option>
                                <option value="Grade 6">Grade 6</option>
                                <option value="Grade 7">Grade 7</option>
                                <option value="Grade 8">Grade 8</option>
                                <option value="Grade 9">Grade 9</option>
                                <option value="Grade 10">Grade 10</option>
                                <option value="Grade 11">Grade 11</option>
                                <option value="Grade 12">Grade 12</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" placeholder="Enter contact number" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Additional Message (Optional)</label>
                        <textarea id="message" name="message" rows="4" placeholder="Any additional information you would like to share"></textarea>
                    </div>
                    <button type="submit" class="btn" style="border:none; cursor:pointer;">Submit Application</button>
                </form>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>
