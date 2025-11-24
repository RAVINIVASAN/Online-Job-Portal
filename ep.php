<?php include("head.html")
?>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Testimonial and CTA</title>
  <style>
    body {
  margin: 0;
  font-family: Arial, sans-serif;
}

.testimonial-section {
  display: flex;
  flex-wrap: wrap;
  background-color: #0b2e63;
  color: #fff;
}

.testimonial-text {
  flex: 1;
  padding: 40px;
  box-sizing: border-box;
}

.quote-mark {
  font-size: 40px;
  color: #00eaff;
  margin: 0 0 10px;
}

.quote {
  font-size: 20px;
  font-weight: bold;
  margin-bottom: 20px;
}

.author {
  font-size: 18px;
  margin-top: 20px;
}

.testimonial-image {
  flex: 1;
  position: relative;
  min-width: 300px;
}

.testimonial-image img {
  width: 100%;
  height: auto;
  display: block;
}

.caption {
  font-size: 12px;
  color: #ccc;
  text-align: center;
  margin-top: 5px;
  padding-bottom: 10px;
}

.cta-section {
  text-align: center;
  background-color: #fdfdfd;
  padding: 60px 20px;
}

.cta-section h2 {
  font-size: 28px;
  margin-bottom: 20px;
}

.cta-button {
  background-color: #1a4bd7;
  color: white;
  border: none;
  padding: 12px 24px;
  font-size: 16px;
  border-radius: 6px;
  cursor: pointer;
}

.cta-button:hover {
  background-color: #153ba6;
}

.data-note {
  font-size: 12px;
  margin-top: 10px;
  color: #666;
}

  </style>
</head>
<body>

  <!-- Testimonial Section -->
  <section class="testimonial-section">
    <div class="testimonial-text">
      <p class="quote-mark">“</p>
      <p class="quote">
        We have found Indeed very helpful in finding the right candidate for our organization... it saves time and energy of both the candidates as well as the recruiter."
      </p>
      <p class="author"></p>
    </div>
    <div class="testimonial-image">
      <img src="ep.jpg" alt="Woman on laptop"/>
      <p class="caption">Actual customer testimonial. Photo is illustrative only.</p>
    </div>
  </section>

  <!-- Call to Action Section -->
  <section class="cta-section">
    <h2>Get started in minutes!</h2>
    <button class="cta-button"><a href="home.php">Start posting</a></button>
    <p class="data-note">1. Codebind data (worldwide)</p>
  </section>

</body>
<?php include("footer.html")
?>
