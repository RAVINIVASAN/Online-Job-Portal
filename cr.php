<?php include("head.html")
?>
<head>
  <meta charset="UTF-8">
  <title>Company Reviews</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">

  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f7f7f7;
      margin: 20px;
    }

    h1 {
      text-align: center;
      color: #333;
    }

    .company-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }

    .company-card {
      background: #fff;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .company-name {
      font-weight: bold;
      font-size: 18px;
      margin-bottom: 8px;
    }

    .stars {
      color: #a62682;
      font-size: 16px;
    }

    .reviews {
      color: #555;
      font-size: 14px;
      margin-bottom: 10px;
    }

    .links {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }

    .links a {
      text-decoration: none;
      color: #0073e6;
      font-size: 14px;
    }
    .company-card :hover{
      color:blue;
    }
    .company-grid:hover{
      color: #a62682;
    }
  </style>
</head>
<body>
  <h1>Popular Companies</h1>
  <div class="company-grid">
    <div class="company-card">
      <div class="company-name">eClerx</div>
      <div class="stars">★★★★☆</div>
      <div class="reviews">1,215 reviews</div>
      <div class="links"><a href="#">Salaries</a><a href="#">Questions</a><a href="https://eclerx.com/">Open jobs</a></div>
    </div>
    <div class="company-card">
      <div class="company-name">Sutherland</div>
      <div class="stars">★★★☆☆</div>
      <div class="reviews">8,657 reviews</div>
      <div class="links"><a href="#">Salaries</a><a href="#">Questions</a><a href="https://www.sutherlandglobal.com/">Open jobs</a></div>
    </div>
    <div class="company-card">
      <div class="company-name">IDFC FIRST Bank</div>
      <div class="stars">★★★☆☆</div>
      <div class="reviews">565 reviews</div>
      <div class="links"><a href="#">Salaries</a><a href="#">Questions</a><a href="https://www.idfcfirstbank.com/">Open jobs</a></div>
    </div>
    <div class="company-card">
      <div class="company-name">SBI Life Insurance</div>
      <div class="stars">★★★★☆</div>
      <div class="reviews">496 reviews</div>
      <div class="links"><a href="#">Salaries</a><a href="#">Questions</a><a href="https://www.sbilife.co.in/">Open jobs</a></div>
    </div>
    <div class="company-card">
      <div class="company-name">Mphasis</div>
      <div class="stars">★★★★☆</div>
      <div class="reviews">2,963 reviews</div>
      <div class="links"><a href="#">Salaries</a><a href="#">Questions</a><a href="https://www.mphasis.com/home.html">Open jobs</a></div>
    </div>
    <div class="company-card">
      <div class="company-name">Concentrix</div>
      <div class="stars">★★★☆☆</div>
      <div class="reviews">40,452 reviews</div>
      <div class="links"><a href="#">Salaries</a><a href="#">Questions</a><a href="https://www.concentrix.com/">Open jobs</a></div>
    </div><br>
    <div class="company-card">
      <div class="company-name">Amity University</div>
      <div class="stars">★★★★☆</div>
      <div class="reviews">257 reviews</div>
      <div class="links"><a href="#">Salaries</a><a href="#">Questions</a><a href="https://www.amity.edu/">Open jobs</a></div>
    </div>
    <div class="company-card">
      <div class="company-name">Wipro</div>
      <div class="stars">★★★☆☆</div>
      <div class="reviews">16,867 reviews</div>
      <div class="links"><a href="#">Salaries</a><a href="#">Questions</a><a href="https://www.wipro.com/">Open jobs</a></div>
    </div>
    <div class="company-card">
      <div class="company-name">Publicis Sapient</div>
      <div class="stars">★★★★☆</div>
      <div class="reviews">1,199 reviews</div>
      <div class="links"><a href="#">Salaries</a><a href="#">Questions</a><a href="https://www.publicissapient.com/">Open jobs</a></div>
    </div>
     <div class="company-card">
      <div class="company-name">CodeBind Technologies</div>
      <div class="stars">★★★★☆</div>
      <div class="reviews">1,642 reviews</div>
      <div class="links"><a href="#">Salaries</a><a href="#">Questions</a><a href="https://codebindtechnologies.com/">Open jobs</a></div>
    </div>
  </div>
</body>
<?php include("footer.html")
?>