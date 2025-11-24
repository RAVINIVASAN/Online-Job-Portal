<?php include("head.html")
?>
<head>
    <meta charset="UTF-8">
    <title>Job Salary Explorer - India</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .header {
            background-color: #002f6c;
            color: white;
            text-align: center;
            padding: 2em 1em;
        }

        .header h1 {
            margin: 0;
            font-size: 1.8em;
        }

        .header p {
            margin: 0.5em 0 1.5em;
        }

        .search-bar {
            display: flex;
            justify-content: center;
            gap: 0.5em;
            margin-top: 1em;
            flex-wrap: wrap;
        }

        .search-bar input {
            padding: 0.5em;
            font-size: 1em;
            width: 200px;
        }

        .search-bar button {
            padding: 0.5em 1em;
            font-size: 1em;
            background-color: #cce0ff;
            border: none;
            cursor: pointer;
        }

        .job-browser {
            padding: 2em;
        }

        .job-browser h2 {
            margin-bottom: 1em;
        }

        .job-browser select {
            margin-bottom: 2em;
            padding: 0.5em;
            font-size: 1em;
        }

        .job-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1em;
        }

        .job-card {
            background-color: white;
            padding: 1em;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .job-card h3 {
            margin: 0 0 0.5em;
        }

        .salary {
            color: #003580;
            font-weight: bold;
        }

        .job-card a {
            color: #003580;
            text-decoration: underline;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <header class="header">
        <h1>Discover your earning potential</h1>
        <p>Explore high-paying careers, salaries and job openings by industry and location.</p>
        <div class="search-bar">
            <input type="text" placeholder="Job title">
            <input type="text" placeholder="India">
            <button>Search</button>
        </div>
    </header>

    <main>
        <section class="job-browser">
            <h2>Browse top-paying jobs by industry</h2>
            <label for="industry">Choose an industry</label>
            <select id="industry">
                <option>All Industries</option>
            </select>

            <div class="job-grid">
                <div class="job-card"><h3>Software Engineer</h3><p class="salary">₹8,21,184/year</p><a href="#">Job openings</a></div>
                <div class="job-card"><h3>Business Analyst</h3><p class="salary">₹8,34,854/year</p><a href="#">Job openings</a></div>
                <div class="job-card"><h3>Registered Nurse</h3><p class="salary">₹2,11,180/year</p><a href="#">Job openings</a></div>
                <div class="job-card"><h3>Nursing Assistant</h3><p class="salary">₹2,38,544/year</p><a href="#">Job openings</a></div>
                <div class="job-card"><h3>Sales Executive</h3><p class="salary">₹2,43,187/year</p><a href="#">Job openings</a></div>
                <div class="job-card"><h3>Human Resources Specialist</h3><p class="salary">₹2,69,486/year</p><a href="#">Job openings</a></div>
                <div class="job-card"><h3>Customer Service Representative</h3><p class="salary">₹2,48,193/year</p><a href="#">Job openings</a></div>
                <div class="job-card"><h3>Assistant Store Manager</h3><p class="salary">₹3,24,460/year</p><a href="#">Job openings</a></div>
                <div class="job-card"><h3>Elementary School Teacher</h3><p class="salary">₹2,49,724/year</p><a href="#">Job openings</a></div>
                <div class="job-card"><h3>Accountant</h3><p class="salary">₹2,48,677/year</p><a href="#">Job openings</a></div>
                <div class="job-card"><h3>Customer Care Specialist</h3><p class="salary">₹2,15,246/year</p><a href="#">Job openings</a></div>
                <div class="job-card"><h3>Office Assistant</h3><p class="salary">₹1,98,612/year</p><a href="#">Job openings</a></div>
                <div class="job-card"><h3>Back Office Executive</h3><p class="salary">₹4,61,475/year</p><a href="#">Job openings</a></div>
                <div class="job-card"><h3>Data Entry Clerk</h3><p class="salary">₹2,72,776/year</p><a href="#">Job openings</a></div>
                <div class="job-card"><h3>Graphic Designer</h3><p class="salary">₹2,51,306/year</p><a href="#">Job openings</a></div>
                <div class="job-card"><h3>Front Desk Manager</h3><p class="salary">₹2,64,548/year</p><a href="#">Job openings</a></div>
            </div>
        </section>
    </main>
</body>

<?php include("footer.html")
?>