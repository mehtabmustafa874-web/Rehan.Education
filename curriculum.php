<?php include 'header.php'; ?>
<style>
.section { padding: 60px 20px; text-align: center; animation: fadeIn 1.2s ease-in-out;}
.curriculum-card {
    display:inline-block;
    width: 280px;
    margin:20px;
    padding:20px;
    border-radius:20px;
    border:3px solid #ffc107;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    background:white;
    animation: float 6s ease-in-out infinite;
    transition: transform 0.4s ease;
}
.curriculum-card:hover { transform: translateY(-10px) rotate(1deg);}
@keyframes fadeIn{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}
@keyframes float{0%,100%{transform:translateY(0);}50%{transform:translateY(-10px);}}
</style>

<div class="section">
<h1>Curriculum Overview</h1>
<p>Our curriculum integrates digital skills, AI tools, and online teaching methodologies to prepare students for the future economy.</p>

<div>
    <div class="curriculum-card"><h3>AI Tools & Automation</h3><p>Hands-on learning with AI tools and automation techniques.</p></div>
    <div class="curriculum-card"><h3>Digital Marketing & Branding</h3><p>Learn online branding and marketing strategies.</p></div>
    <div class="curriculum-card"><h3>Freelancing & Entrepreneurship</h3><p>Build your own digital business and freelance skills.</p></div>
    <div class="curriculum-card"><h3>Online Course Creation</h3><p>Create engaging online courses and content.</p></div>
</div>
</div>

<?php include 'footer.php'; ?>
