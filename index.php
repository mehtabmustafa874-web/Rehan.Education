<?php include 'header.php'; ?>
<style>
/* Homepage specific CSS + global enhancements */

body {
    font-family: 'Segoe UI', sans-serif;
    background: #f9fbff;
    color: #002b5c;
}

.section {
    padding: 60px 20px;
    text-align: center;
    animation: fadeIn 1.2s ease-in-out;
}

h1, h2 {
    animation: fadeInDown 1s ease forwards;
}

@keyframes fadeInDown {
    from {opacity:0; transform: translateY(-20px);}
    to {opacity:1; transform: translateY(0);}
}

.card, .feature-card {
    background: white;
    border-radius: 20px;
    padding: 25px;
    margin: 25px;
    display: inline-block;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    transition: transform 0.4s ease, box-shadow 0.4s ease;
    position: relative;
    animation: float 6s ease-in-out infinite;
}

.feature-card:hover {
    transform: translateY(-10px) rotate(-1deg);
    box-shadow: 0 15px 35px rgba(0,0,0,0.25);
}

.btn {
    background: #004aad;
    color: white;
    padding: 12px 30px;
    border-radius: 10px;
    text-decoration: none;
    display: inline-block;
    font-weight: bold;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.btn:hover {
    background: #ffc107;
    color: #002b5c;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
}

@keyframes fadeIn {
    from {opacity:0; transform: translateY(20px);}
    to {opacity:1; transform: translateY(0);}
}

@keyframes float {
    0%,100% {transform: translateY(0);}
    50% {transform: translateY(-10px);}
}

.feature-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}

.feature-card {
    width: 250px;
    border: 3px solid #ffc107;
    text-align: center;
    margin: 20px;
}
@media(max-width:768px){
    .feature-container{flex-direction:column;}
    .feature-card{width:90%; margin:auto 0;}
}
</style>

<div class="section">
    <h1>Digital Mastery for a Connected World</h1>
    <p>Empowering teens to unleash their digital potential, master AI tools, and achieve financial independence.</p>
    <a href="contact.php" class="btn">Join Now</a>
</div>

<div class="section">
    <h2>Unique Features</h2>
    <div class="feature-container">
        <div class="feature-card">
            <h3>AI-Enabled Education</h3>
            <p>Learn AI tools and applications for the digital era.</p>
        </div>
        <div class="feature-card">
            <h3>Digital Skills Acquisition</h3>
            <p>Master online skills, freelancing, and entrepreneurship.</p>
        </div>
        <div class="feature-card">
            <h3>Online Teaching Proficiency</h3>
            <p>Become confident in online teaching and course creation.</p>
        </div>
    </div>
</div>

<div class="section" style="background: linear-gradient(90deg,#004aad,#ffc107);color:white;">
    <h2>Contact Information</h2>
    <p>Call/WhatsApp: +44 7418 359852</p>
    <p>Follow us on Facebook | Instagram | Twitter/X</p>
</div>

<?php include 'footer.php'; ?>
