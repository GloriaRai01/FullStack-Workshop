<?php
require_once 'session_config.php';
require_once 'functions.php';
require_once 'connect.php';

$search = trim($_GET['search'] ?? '');

$searchTerm = '%' . $search . '%';

// AI Section
$stmt = $pdo->prepare("
    SELECT
        course_id AS id,
        course_title AS title,
        course_image AS image,
        image_alt AS alt,
        rating,
        rating_count,
        'Learning Plan' AS category
    FROM wp_ai_courses
    WHERE category_id = 1
    AND course_title LIKE :search
    ORDER BY course_id ASC
");

$stmt->execute([
    'search' => $searchTerm
]);

$AI_section = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Google Section
$stmt = $pdo->prepare("
    SELECT
        c.course_title AS title,
        c.course_image AS image,
        c.image_alt AS alt,
        c.rating,
        c.rating_count,
        c.badge,
        c.difficulty_level AS level,
        c.duration_weeks AS length,
        p.provider_name AS company,
        p.provider_logo AS company_logo,
        p.logo_alt AS company_logo_alt
    FROM wp_google_courses c
    INNER JOIN wp_providers p
        ON c.provider_id = p.provider_id
    WHERE c.course_title LIKE :search
    ORDER BY c.id ASC
");

$stmt->execute([
    'search' => $searchTerm
]);

$Google_section = $stmt->fetchAll(PDO::FETCH_ASSOC);


// TRENDING SECTION
$stmt = $pdo->prepare("
    SELECT
        c.course_title AS title,
        c.course_image AS image,
        c.image_alt AS alt,
        c.rating,
        c.rating_count,
        c.badge,
        c.difficulty_level AS level,
        c.duration_weeks AS length,
        c.trending_category,
        p.provider_name AS company,
        p.provider_logo AS company_logo,
        p.logo_alt AS company_logo_alt
    FROM wp_trending_courses c
    INNER JOIN wp_providers p
        ON c.provider_id = p.provider_id
    WHERE c.course_title LIKE :search
    ORDER BY c.id ASC
");

$stmt->execute([
    'search' => $searchTerm
]);

$trendingCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);

$Most_Popular = [];
$Hot_New_Releases = [];
$In_Demand_AI_Skills = [];

foreach ($trendingCourses as $course) {

    if ($course['trending_category'] === 'Most Popular') {
        $Most_Popular[] = $course;

    } elseif ($course['trending_category'] === 'Hot New Releases') {
        $Hot_New_Releases[] = $course;

    } elseif ($course['trending_category'] === 'In-Demand AI Skills') {
        $In_Demand_AI_Skills[] = $course;
    }
}

$Trending_groups = [
    "Most Popular" => $Most_Popular,
    "Hot New Releases" => $Hot_New_Releases,
    "In-Demand AI Skills" => $In_Demand_AI_Skills
];

$Trending_section = array_merge(
    $Most_Popular,
    $Hot_New_Releases,
    $In_Demand_AI_Skills
);


$featuredCourses = array_merge(
    $AI_section,
    $Google_section,
    $Trending_section
);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Coursera</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://kit.fontawesome.com/8acce1427f.js"
    crossorigin="anonymous"></script>
</head>
<body>
	<header>
		<nav>
			<div class="nav-left">
				<figure>
				<a href="" ><img src="media/logo.png" class="logo" alt="logo"></a>
			</figure>
				<ul class="nav-links">
						<li><a href="#Trending">Explore</a></li>
						<li><a href="#discount-offers">Offers</a></li>
						<li><a href="#Resources">Resources</a></li>
						<li><a href="admin.php">Admin</a></li>
				</ul>

				<form class="search-bar" method="GET" action="index.php">

    <input
        type="search"
        name="search"
        placeholder="What do you want to learn?"
        id="text-bar"
        value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
    >

    <button type="submit">
        <i class="fa-solid fa-magnifying-glass"></i>
    </button>

</form>
			</div>

			<div class="nav-icons">

    <?php if (isset($_SESSION['user_id'])): ?>

        <span>
            Welcome,
            <?= htmlspecialchars($_SESSION['username']) ?>
        </span>

        <a href="logout.php">Logout</a>

    <?php else: ?>

        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
        <a href="login-admin.php">Admin</a>

    <?php endif; ?>

</div>

		</nav>
	</header>

	<?php if ($search !== ''): ?>

    <p class="search-message">

        <?php if (
            empty($AI_section) &&
            empty($Google_section) &&
            empty($trendingCourses)
        ): ?>

            No courses found matching
            "<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>".

        <?php else: ?>

            Search results for:
            "<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"

        <?php endif; ?>

    </p>

<?php endif; ?>

		<div class="greeting">
    <h3>
        Welcome,
        <?= htmlspecialchars($_SESSION['username'] ?? 'Guest') ?>
    </h3>
</div>

	<main>	
	
	<section id="AI">
	    <article class="intro-text">
	        <h3>Introducting AI Series</h3>
	        <p>Build the AI skills your changing role demands.</p>
	        <a href="">Find your AI series</a>
	    </article>

	    <div class="AI-courses">

	        <?php if (empty($AI_section)): ?>

	            <p>No records found.</p>

	        <?php else: ?>

	            <?php foreach ($AI_section as $AI): ?>

	                <a href="course.php">
	                    <div class="card1 searchable-course">

	                        <img
	                            src="<?= htmlspecialchars($AI['image'], ENT_QUOTES, 'UTF-8') ?>"
	                            alt="<?= htmlspecialchars($AI['alt'], ENT_QUOTES, 'UTF-8') ?>"
	                        >

	                        <h4 class="heading">
	                            <?= htmlspecialchars($AI['title'], ENT_QUOTES, 'UTF-8') ?>
	                        </h4>

	                        <p class="description">
	                            <i class="fa-solid fa-star"></i>
	                            <?= htmlspecialchars((string)$AI['rating'], ENT_QUOTES, 'UTF-8') ?>
	                            .
	                            <?= htmlspecialchars($AI['category'], ENT_QUOTES, 'UTF-8') ?>
	                        </p>

	                    </div>
	                </a>

	            <?php endforeach; ?>

	        <?php endif; ?>

	    </div>
	</section>

	
<section id="Google">
    <h2 class="section-heading">Google AI Essentials Overview</h2>

    <div class="Google-courses">

        <?php if (empty($Google_section)): ?>

            <p>No records found.</p>

        <?php else: ?>

            <?php foreach ($Google_section as $google): ?>

                <div class="card2 searchable-course">

                    <img
                        src="<?= htmlspecialchars($google['image'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($google['alt'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <article>

                        <div class="provider1">

                            <img
                                src="<?= htmlspecialchars($google['company_logo'], ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($google['company_logo_alt'], ENT_QUOTES, 'UTF-8') ?>"
                                class="company-logo"
                            >

                            <h6>
                                <?= htmlspecialchars($google['company'], ENT_QUOTES, 'UTF-8') ?>
                            </h6>

                        </div>

                        <h4 class="heading">
                            <?= htmlspecialchars($google['title'], ENT_QUOTES, 'UTF-8') ?>
                        </h4>

                        <p class="description">
                            <?= htmlspecialchars($google['level'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <h5 class="purple-category">
                            <?= htmlspecialchars($google['badge'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </h5>

                    </article>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>
</section>


	
<section id="Trending">

    <h2 class="section-heading">Trending</h2>

    <div class="blue-squares">

        <?php foreach ($Trending_groups as $groupTitle => $courses): ?>

            <div class="blue-square">

                <h2 class="heading2">
                    <?= htmlspecialchars($groupTitle, ENT_QUOTES, 'UTF-8') ?>:
                </h2>

                <div class="cards">

                    <?php if (empty($courses)): ?>

                        <p>No records found.</p>

                    <?php else: ?>

                        <?php foreach ($courses as $course): ?>

                            <div class="card3 searchable-course">

                                <img
                                    src="<?= htmlspecialchars($course['image'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($course['alt'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                >

                                <article>

                                    <div class="provider2">

                                        <img
                                            src="<?= htmlspecialchars($course['company_logo'], ENT_QUOTES, 'UTF-8') ?>"
                                            class="small-logo"
                                            alt="<?= htmlspecialchars($course['company_logo_alt'], ENT_QUOTES, 'UTF-8') ?>"
                                        >

                                        <h6>
                                            <?= htmlspecialchars($course['company'], ENT_QUOTES, 'UTF-8') ?>
                                        </h6>

                                    </div>

                                    <h4 class="heading">
                                        <?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?>
                                    </h4>

                                    <p class="description">
                                        <?= htmlspecialchars($course['trending_category'], ENT_QUOTES, 'UTF-8') ?>

                                        <i class="fa-solid fa-star"></i>

                                        <?= htmlspecialchars((string)($course['rating'] ?? 'N/A'), ENT_QUOTES, 'UTF-8') ?>
                                    </p>

                                </article>

                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</section>


		<div id="Resources">
			<h2 class="section-heading">Additional Resources</h2>
			<video autoplay muted loop playsinline controls>
				 <source src="media/Coursera.mp4" type="video/mp4">
				  <source src="media/Coursera.ogg" type="video/ogg">
				  Your browser does not support HTML video.
			</video>
			<div class="podcast">
				<article>
					<h3>Listen & Discover</h3>
					<p>Listen to engaging conversations, inspiring stories and fresh perspectives from industry experts.</p>
					<a href="https://open.spotify.com/" class="blue-filled-btn">Explore more Podcasts</a>
				</article>
				<div class="audio">
					<div class="provider3">
					<img src="media/E1.png" alt="Podcast-thumbnail">
					<article>
					<h6>Founders: Can a European AI firm take on Google Translate?</h6>
					<p>BBC</p>
					</article>
					</div>
					<audio controls>
						<source src="media/podcast.mp3" type="audio/mpeg">
							Your browser does not support HTML audio.
					</audio>
				</div>
			</div>
		</div>

		<section id="discount-offers">
			<h2 class="section-heading"> Special Offers </h2>
			<div class="offers">
			<div id="offer1" class="offer">
				<article>
					<h3>coursera Plus</h3>
					<p>Give yourself skills that last,now 40% off</p>
					<div class="actionBtn">
					<button  class="white-filled-btn" type="submit">Save now<i class="fa-solid fa-angle-right"></i></button>
				</div>
				</article>
				<img src="media/D1.png" alt="coursera-offer-1">
			</div>
			<div id="offer2" class="offer">
				<article>
					<h3 id="thick">coursera </h3> <h3 id="thin"> for teams</h3>
					<p>Gift your team new skills</p>
					<div class="actionBtn">
					<button class="outline-btn" type="submit">Save 40% now <i class="fa-solid fa-angle-right"></i></button>
				</div>
				</article>
				<img src="media/D2.png" alt="coursera-offer-2">
			</div>
			</div>
		</section>

		</main>

	<footer>
		<p>© 2026 Coursera Inc. All rights reserved.</p>
		<ul class="social-links">
				<li><a href="https://www.facebook.com/"><i class="fa-brands fa-square-facebook"></i></a></li>
				<li><a href="https://www.linkedin.com/login/"><i class="fa-brands fa-linkedin"></i></a></li>
				<li><a href="https://x.com/?lang=en"><i class="fa-brands fa-square-x-twitter"></i></a></li>
				<li><a href="https://www.youtube.com/"><i class="fa-brands fa-square-youtube"></i></a></li>
				<li><a href="https://www.instagram.com/?hl=en"><i class="fa-brands fa-square-instagram"></i></a></li>
			</ul>
	</footer>


</body>
</html>

	<!-- 	
<section id="beginner-courses">

    <h2 class="section-heading">Beginner Courses</h2>

    <div class="cards">

        <?php if (count($beginnerCourses) > 0): ?>

            <?php foreach ($beginnerCourses as $course): ?>

                <div class="card3">

                    <img src="media/C11.png"
                         alt="<?= e($course['title']) ?>">

                    <article>

                        <h4 class="heading">
                            <?= e($course['title']) ?>
                        </h4>

                        <p class="description">
                            <?= e($course['category']) ?>
                        </p>

                        <p>
                            Level: <?= e($course['level']) ?>
                        </p>

                        <p>
                            Length: <?= e($course['length']) ?>
                        </p>

                    </article>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No records found</p>

        <?php endif; ?>

    </div>

</section>



<section id="course-glance">

    <h2 class="section-heading">Course at a Glance</h2>

    <?php if (count($courseSummaries) > 0): ?>

        <ul>

            <?php foreach ($courseSummaries as $summary): ?>

                <li>
                    <?= e($summary['title']) ?>
                    (<?= e($summary['length']) ?>)
                </li>

            <?php endforeach; ?>

        </ul>

    <?php else: ?>

        <p>No records found</p>

    <?php endif; ?>

</section>


		
<section id="total-study-time">

    <h2 class="section-heading">Total Study Time</h2>

    <p>
        Total study time: <?= e($totalWeeks) ?> weeks
    </p>

</section>

--->

	