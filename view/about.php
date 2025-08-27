<?php
include "header.php";
?>
<style>
/* about */
.hero {
    background: teal;
    padding: 50px;
    color: #222;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: left;
}
.hero-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    max-width: 1100px;
    width: 100%;
    gap: 20px;
    flex-wrap: wrap;
}
.hero-text {
    flex: 1;
    max-width: 600px;
}
.hero-text h2 {
    font-size: 28px;
    margin-bottom: 10px;
	color:white;
}
.hero-text p {
    font-size: 16px;
    line-height: 1.5;
	color:lightyellow;
}
.hero-image {
    flex: 1;
    text-align: right;
}
.hero-image img {
    max-width: 350px;
    width: 100%;
    border-radius: 10px;
}
@media (max-width: 768px) {
    .hero-content {
        flex-direction: column;
        text-align: center;
    }

    .hero-image {
        text-align: center;
    }
}
.container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 20px;
}
/* Card Styles */
.card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    margin: 20px auto;
    transition: transform 0.3s, box-shadow 0.3s;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
}
/* About Content */
.about-content {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}
.about-content img {
    width: 300px;
    border-radius: 10px;
}
.about-text {
    max-width: 700px;
}
.about-text h2,.about-text p,.about-text li{
	color:black;
}
.why-choose-us h2, .sustainability h2{
	color:white;
}
.why-choose-us {
    background: blue;
    padding: 30px;
    border-radius: 10px;
}
.why-container {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    justify-content: center;
}
.why-card {
    background: whitesmoke;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
    width: 150px;
    color: black;
}
.why-card h3 {
    margin-bottom: 10px;
}
/* Mission & Vision */
.mission-vision {
    background: white;
    padding: 30px;
    border-radius: 10px;
}
.mission-vision-container {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}
.mission-card, .vision-card {
    background: #ffcc00;
    padding: 20px;
    border-radius: 10px;
    color: black;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
    width: 300px;
}
/* Sustainability */
.sustainability {
    background: blue;
    padding: 30px;
    border-radius: 10px;
    color: black;
}
.sustainability ul {
    list-style: none;
    padding: 0;
}
.sustainability li {
    background: lightcyan;
    margin: 5px;
    padding: 10px;
    border-radius: 5px;
}
</style>

    <section class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h2>About AnShra</h2>
                <p>Welcome to AnShra, a creative space where design meets functionality.<br>
	<br>We are a passionate two-member team dedicated to transforming interior spaces into beautiful, personalized experiences. With a shared vision for innovation and aesthetics, we created this platform to connect clients with skilled interior designers who understand the art of turning ideas into inspiring realities.</p>
                <br><p>Our platform offers a seamless way for users to explore, connect, and collaborate with interior design professionals. Whether you're looking to redesign your home, office, or commercial space, we aim to make the process simple, transparent, and enjoyable. </div>
            <div class="hero-image">
                <img src="logo.png" alt="ShopZone Store">
            </div>
        </div>
    </section>

    <div class="container">
        <section class="card about-content">
            <div class="about-text">
                <h2>Our Story</h2>
                <p>Every great design starts with a story—ours began with two friends, a shared dream, 
		and a deep love for spaces that inspire.</p>

                <p>We are the founders of [Your Platform Name], an interior design platform born from late-night
	 	brainstorming sessions, countless coffee-fueled hours, and a desire to bridge the gap between 
		creativity and connection.</p>

                <p>Our journey began as college classmates (and later teammates on real-world projects), where we
		 discovered our complementary strengths—one of us with a keen eye for aesthetics and detail, the other
		 with a passion for technology and building user-centric solutions. What started as a small side project
		 soon evolved into a full-fledged platform aimed at reimagining how people approach interior design.</p>
		
		<br><p>We noticed a gap: people wanted beautifully designed spaces but didn’t know where to start or whom 
		to trust. Designers, on the other hand, had talent but limited platforms to showcase their work or 
		connect with the right clients. So, we built [Your Platform Name] to bring both worlds together.</p>

		<br><p>Our platform is designed to:
		Help users explore design ideas and connect with verified, talented interior designers</p>

		<li>Provide designers a professional space to showcase their portfolio and grow their business</li>

		<li>Offer a smooth, transparent, and collaborative process for turning dreams into designed reality</li>

		<li>This isn’t just a platform—it’s a community. A place where creativity is nurtured, relationships</li>


            </div> 
            <img src="about.png">
        </section>

        <section class="why-choose-us">
            <h2>Why Choose AnShra?</h2>
            <div class="why-container">
                <div class="why-card">
                    <h3>🛠 Built with Heart, Not Just Code</h3>
                    <p>every detail of this platform is handcrafted with passion</p>
                </div>
                <div class="why-card">
                    <h3>🎨 Design Meets Technology</h3>
                    <p> beautifully curated experiences powered by seamless functionality.</p>
                </div>
                <div class="why-card">
                    <h3>🤝 A Platform That Puts People First</h3>
                    <p>platform is user-focused, intuitive, and built for real collaboration.</p>
                </div>
                <div class="why-card">
                    <h3>💡 Creative Inspiration at Your Fingertips</h3>
                    <p>Explore a growing library of design ideas, trends.</p>
                </div>
                <div class="why-card">
                    <h3>🔍 Verified Designers You Can Trust</h3>
                    <p> verify every designer who joins our platform.</p>
                </div>
            </div>
        </section>

        <section class="mission-vision">
            <h2>Our Mission & Vision</h2>
            <div class="mission-vision-container">
                <div class="mission-card">
                    <h3>🎯 Our Mission</h3>
                    <p>To bridge the gap between creative interior designers and people seeking beautiful, 
			functional spaces.</p>
                </div>
                <div class="vision-card">
                    <h3>🌍 Our Vision</h3>
                    <p>We envision a future where anyone, anywhere, can bring their dream space to life with
			 the right guidance, tools, and connections.</p>
                </div>
            </div>
        </section>

        <section class="card sustainability">
            <h2>Sustainability & Social Responsibility</h2>
            <ul>
                <li>🌱We promote eco-friendly design practices that minimize environmental impact.</li>
                <li>🛒 Our platform supports designers using locally sourced and ethically made materials.</li>
                <li>🌎 We aim to make interior design accessible by partnering with community-driven initiatives.</li>
                <li>💙 we’re committed to growing with purpose, integrity, and awareness.</li>
            </ul>
        </section>

    </div>

    <footer>
        <div class="footer-container">
            <div class="footer-section about">
                <h2>About Us</h2>
                <p>Welcome to AnShra, a creative space where design meets functionality.

We are a passionate team dedicated to transforming interior spaces into beautiful, personalized experiences. <br>With a shared vision for innovation and aesthetics, we created this platform to connect clients with skilled interior designers who understand the art of turning ideas into inspiring realities. </div>
    
            <div class="footer-section categories">
                <h2>Offerings</h2>
                <ul>
                    <li><a href="#">Modular Interiors</a></li>
                    <li><a href="#">Full Home Interiors</a></li>
                    <li><a href="#">Luxury Interiors</a></li>
                    <li><a href="#">Wardrobe Ideas</a></li>
                    <li><a href="#">Home Decore</a></li>
                    <li><a href="#">Garden Essentials</a></li>
                </ul>
            </div>
    
            <div class="footer-section links">
                <h2>Quick Links</h2>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Products</a></li>
                    <li><a href="#">Terms and Conditions</a></li>
                    <li><a href="#">About Us</a></li>
 		    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">FAQs</a></li>
                </ul>
            </div>
    
            <div class="footer-section contact">
                <h2>Contact Us</h2>
                <p><i class="fas fa-map-marker-alt"></i> 123 New Market, Varanasi, India</p>
                <p><i class="fas fa-phone"></i> +1 234 567 890</p>
                <p><i class="fas fa-envelope"></i> support@shopzone.com</p>
            </div>
    
            <div class="footer-section newsletter">
                <h2>Newsletter</h2>
                <p>Get the latest offers & updates.</p>
                <form>
                    <input type="email" placeholder="Your email" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>
    
        <div class="footer-bottom">
            <p>&copy; 2025 Anshra. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    

</body>
</html>
