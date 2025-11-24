<?php include("head.html") ?>

<main>
    <div class="search-container">
        <input type="text" placeholder="Job title, keywords, or company">
        <input type="text" placeholder="City, state, zip code, or 'remote'">
        <button>Find Jobs</button>
    </div>
    <div class="post-resume">
        <div class="container">
            <div class="top-banner">
                <img src="welcome.jpg" />
            </div>
            <div class="content">
                <h1>Welcome!</h1>
                <p>Create an account or sign in to see your personalised job recommendations.</p>

                <a class="btn btn-primary" href="login.php" role="button">Get started</a>

                <div class="links">
                    <p><a href="#">Post your resume</a> It only takes a few seconds</p>
                    <p>Employers: <a href="#">Post a job</a></p>
                </div>
                <div class="trending">
                    <p>What's trending on Codebind <span class="arrow"></span></p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include("footer.html") ?>
