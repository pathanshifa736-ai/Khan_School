<?php
$pageTitle = "Contact Khan School | Get in Touch";



$pageDescription = "contact Khan School, school address Surat, school phone number";


include 'header.php';

$contactSubmitted = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars($_POST['name'] ?? '');
    $email   = htmlspecialchars($_POST['email'] ?? '');
    $subject = htmlspecialchars($_POST['subject'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');

    if ($name && $email && $subject && $message) {
        $contactSubmitted = true;
        // In a real project, send this data via email using PHP's mail()
        // function or save it to a database.
    }
}
?>

    <!-- Page Banner -->
    <div class="page-banner">
      <h1>Contact Us</h1>
<p>Feel free to contact us for admissions, school details, or campus visit.</p>
    </div>

    <!-- Contact Info + Form -->
    <section>
        <div class="container">
            <div class="grid-2" style="align-items: start;">

                <!-- Contact Information -->
                <div class="contact-info">
                    <div class="card">
                        <h4>📍 Our Address</h4>
                        <p>Khan School<br>Near Sunrise Road, Vesu,<br>Surat, Gujarat - 395007, India</p>
                    </div>
                    <div class="card">
                        <h4>📞 Phone Numbers</h4>
                        <p>Office: +91 98765 43210<br>Admissions: +91 91234 56789</p>
                    </div>
                    <div class="card">
                        <h4>✉️ Email Address</h4>
                        <p>General Enquiries: info@khanschool.edu.in<br>Admissions: admissions@khanschool.edu.in</p>
                    </div>
                    <div class="card">
                        <h4>🕒 Office Hours</h4>
                        <p>Monday to Saturday: 8:00 AM - 4:00 PM<br>Sunday: Closed</p>
                    </div>
                </div>

                <!-- Contact Form -->
                <div>
                    <?php if ($contactSubmitted): ?>
                        <div class="form-success">
                            ✅ Thank you, <?php echo $name; ?>! Your message has been received. We will get back to you soon.
                        </div>
                    <?php endif; ?>

                    <div class="form-box">
                        <form action="contact.php" method="POST">
                            <div class="form-group">
                                <label for="name">Your Name</label>
                                <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Your Email</label>
                                <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                            </div>
                            <div class="form-group">
                                <label for="subject">Subject</label>
                                <input type="text" id="subject" name="subject" placeholder="Subject of your message" required>
                            </div>
                            <div class="form-group">
                                <label for="message">Message</label>
                                <textarea id="message" name="message" rows="5" placeholder="Write your message here..." required></textarea>
                            </div>
                            <button type="submit" class="btn" style="border:none; cursor:pointer;">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map -->
    <section style="background-color: var(--bg-white); padding-top: 0;">
        <div class="container">
            <div class="section-title">
                <h3>Find Us on the Map</h3>
                <p>Visit our campus anytime during office hours</p>
            </div>
            <div class="map-wrapper">
                <iframe
                    src="https://maps.google.com/maps?q=Surat,Gujarat,India&t=&z=13&ie=UTF8&iwloc=&output=embed"
                    allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>
