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
	<!-- PHP Section -->
	<?php
	require_once 'functions.php';
	  $AI_section = [
	    [
		    "title" => "AI Engineering: Building and Deploying AI Applications",
		    "rating" => 4.6,
		    "rating_count" => 35000,
		    "image" => "media/A1.png",
		    "alt" => "AI Engineering course thumbnail",
		    "category" => "Learning Plan",
		    "level" => "Beginner",
		    "length" => 4
		],
	    [
	        "title" => "AI for Project Management",
	        "rating" => 4.7,
	        "rating_count" => 4400,
	        "image" => "media/A2.png",
	        "alt" => "AI Project Management course thumbnail",
	        "category" => "Learning Plan",
	        "level" => "Intermediate",
	        "length" => 6
	    ],
	    [
	        "title" => "AI for Data Analytics",
	        "rating" => 4.7,
	        "rating_count" => 1700,
	        "image" => "media/A3.png",
	        "alt" => "AI Data Analytics course thumbnail",
	        "category" => "Learning Plan",
	        "level" => "Advanced",
	        "length" => 8
	    ],
	    [
	        "title" => "AI for Software Development",
	        "rating" => 4.7,
	        "rating_count" => 7000,
	        "image" => "media/A4.png",
	        "alt" => "AI Software Development course thumbnail",
	        "category" => "Learning Plan",
	        "level" => "Beginner",
	        "length" => 5
	    ]
	];

	$Google_section = [
	    [
	        "title" => "Google AI Essentials",
	        "company" => "Google",
	        "company_logo" => "https://img.icons8.com/?size=100&id=17949&format=png&color=000000",
	        "company_logo_alt" => "Google logo",
	        "image" => "media/B1.png",
	        "alt" => "Google AI Essentials course thumbnail",
	        "category" => "Specialization",
	        "badge" => "Top AI Program",
	        "rating" => null,
	        "rating_count" => null,
	        "level" => "Intermediate",
	        "length" => 7
	    ],
	    [
	        "title" => "Google AI for Finance Professionals",
	        "company" => "Google Cloud",
	        "company_logo" => "https://img.icons8.com/?size=100&id=WHRLQdbEXQ16&format=png&color=000000",
	        "company_logo_alt" => "Google Cloud logo",
	        "image" => "media/B2.png",
	        "alt" => "Google AI for Finance Professionals course thumbnail",
	        "category" => "Course",
	        "badge" => "New",
	        "rating" => null,
	        "rating_count" => null,
	        "level" => "Beginner",
	        "length" => 3
	    ],
	    [
	        "title" => "Create Generative AI Apps on Google Cloud",
	        "company" => "Google Cloud",
	        "company_logo" => "https://img.icons8.com/?size=100&id=WHRLQdbEXQ16&format=png&color=000000",
	        "company_logo_alt" => "Google Cloud logo",
	        "image" => "media/B3.png",
	        "alt" => "Create Generative AI Apps on Google Cloud course thumbnail",
	        "category" => "Course",
	        "badge" => "Top AI Program",
	        "rating" => null,
	        "rating_count" => null,
	        "level" => "Advanced",
	        "length" => 10
	    ],
	    [
	        "title" => "AI Agents with Vertex AI Reasoning Engine and Agent Builder",
	        "company" => "Google Cloud",
	        "company_logo" => "https://img.icons8.com/?size=100&id=WHRLQdbEXQ16&format=png&color=000000",
	        "company_logo_alt" => "Google Cloud logo",
	        "image" => "media/B4.png",
	        "alt" => "AI Agents with Vertex AI Reasoning Engine and Agent Builder course thumbnail",
	        "category" => "Specialization",
	        "badge" => "Hot New Release",
	        "rating" => null,
	        "rating_count" => null,
	        "level" => "Intermediate",
	        "length" => 5
	    ]
	];

		$Trending_groups = [
	    $Most_Popular = [
	        [
	            "title" => "Google Data Analytics",
	            "company" => "Google",
	            "company_logo" => "https://img.icons8.com/?size=100&id=17949&format=png&color=000000",
	            "company_logo_alt" => "Google logo",
	            "image" => "media/C11.png",
	            "alt" => "Google Data Analytics course thumbnail",
	            "category" => "Professional Certificate",
	            "rating" => 4.8,
	            "rating_count" => null,
	            "level" => "Beginner",
	            "length" => 6
	        ],
	        [
	            "title" => "Foundations: Data, Data, Everywhere",
	            "company" => "Google",
	            "company_logo" => "https://img.icons8.com/?size=100&id=17949&format=png&color=000000",
	            "company_logo_alt" => "Google logo",
	            "image" => "media/C12.png",
	            "alt" => "Foundations Data Everywhere course thumbnail",
	            "category" => "Course",
	            "rating" => 4.8,
	            "rating_count" => null,
	            "level" => "Advanced",
	            "length" => 9
	        ],
	        [
	            "title" => "Python for Everybody",
	            "company" => "NYU",
	            "company_logo" => "https://img.icons8.com/?size=100&id=Ya8ajw9B6HpT&format=png&color=000000",
	            "company_logo_alt" => "NYU logo",
	            "image" => "media/C13.png",
	            "alt" => "Python for Everybody course thumbnail",
	            "category" => "Specialization",
	            "rating" => 4.8,
	            "rating_count" => null,
	            "level" => "Beginner",
	            "length" => 4
	        ]
	    ],

	    $Hot_New_Releases = [
	        [
	            "title" => "Google AI for Healthcare Professionals",
	            "company" => "Google",
	            "company_logo" => "https://img.icons8.com/?size=100&id=17949&format=png&color=000000",
	            "company_logo_alt" => "Google logo",
	            "image" => "media/C21.png",
	            "alt" => "Google AI for Healthcare Professionals course thumbnail",
	            "category" => "Specialization",
	            "rating" => 4.7,
	            "rating_count" => null,
	            "level" => "Intermediate",
	            "length" => 8
	        ],
	        [
	            "title" => "IBM Enterprise AI Transformation and Consulting",
	            "company" => "IBM",
	            "company_logo" => "https://img.icons8.com/?size=100&id=31754&format=png&color=000000",
	            "company_logo_alt" => "IBM logo",
	            "image" => "media/C22.png",
	            "alt" => "IBM Enterprise AI Transformation and Consulting course thumbnail",
	            "category" => "Professional Certificate",
	            "rating" => 3.3,
	            "rating_count" => null,
	            "level" => "Advanced",
	            "length" => 6
	        ],
	        [
	            "title" => "Microsoft Excel for Beginners",
	            "company" => "Microsoft",
	            "company_logo" => "https://img.icons8.com/?size=100&id=22989&format=png&color=000000",
	            "company_logo_alt" => "Microsoft logo",
	            "image" => "media/C23.png",
	            "alt" => "Microsoft Excel for Beginners course thumbnail",
	            "category" => "Professional Certificate",
	            "rating" => 4.7,
	            "rating_count" => null,
	            "level" => "Beginner",
	            "length" => 5
	        ]
	    ],

	    $In_Demand_AI_Skills = [
	        [
	            "title" => "Generative AI for Growth Marketing",
	            "company" => "IBM",
	            "company_logo" => "https://img.icons8.com/?size=100&id=31754&format=png&color=000000",
	            "company_logo_alt" => "IBM logo",
	            "image" => "media/C31.png",
	            "alt" => "Generative AI for Growth Marketing course thumbnail",
	            "category" => "Specialization",
	            "rating" => 4.7,
	            "rating_count" => null,
	            "level" => "Intermediate",
	            "length" => 4
	        ],
	        [
	            "title" => "Generative AI Strategic Leader",
	            "company" => "Vanderbilt University",
	            "company_logo" => "https://img.icons8.com/?size=100&id=13210&format=png&color=000000",
	            "company_logo_alt" => "Vanderbilt University logo",
	            "image" => "media/C32.png",
	            "alt" => "Generative AI Strategic Leader course thumbnail",
	            "category" => "Specialization",
	            "rating" => 4.8,
	            "rating_count" => null,
	            "level" => "Beginner",
	            "length" => 7
	        ],
	        [
	            "title" => "Google Cloud AI Agents: From Foundations to Enterprise Scale",
	            "company" => "Google Cloud",
	            "company_logo" => "https://img.icons8.com/?size=100&id=WHRLQdbEXQ16&format=png&color=000000",
	            "company_logo_alt" => "Google Cloud logo",
	            "image" => "media/C33.png",
	            "alt" => "Google Cloud AI Agents course thumbnail",
	            "category" => "Professional Certificate",
	            "rating" => 4.7,
	            "rating_count" => null,
	            "level" => "Intermediate",
	            "length" => 3
	        ]
	    ]
	];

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
		
	$beginnerCourses = array_filter(
	    $featuredCourses,
	    fn($course) => $course["level"] === "Beginner"
	);

	$courseSummaries = array_map(
	    fn($course) => $course["title"] . " (" . $course["length"] . ")",
	    $featuredCourses
	);

	
	$totalWeeks = array_reduce(
	    $featuredCourses,
	    fn($total, $course) => $total + (int) $course["length"],
	    0
	);

	  ?>

	<header>
		<nav>
    <div class="nav-left">
        <figure>
            <a href="">
                <img src="media/logo.png" class="logo" alt="logo">
            </a>
        </figure>

        <ul class="nav-links">
            <li><a href="#Trending">Explore</a></li>
            <li><a href="#discount-offers">Offers</a></li>
            <li><a href="#Resources">Resources</a></li>
        </ul>
    </div>

    <div class="nav-icons">
    	<form class="search-bar">
        <input type="search"
               placeholder="What do you want to learn?"
               id="text-bar">

        <button type="submit" aria-label="Search">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
    </form>
        <a href="">
            <i class="fa-regular fa-circle-user"></i>
        </a>
    </div>
</nav>
	</header>

		<div class="greeting">
			<h3>Welcome, Gloria</h3>
		</div>

	<main>
		<section id="AI">
			<article class="intro-text">
				<h3>Introducting AI Series</h3>
				<p> Build the AI skills your changing role demands.
				</p>
				<a href="">Find your AI series</a> 
			</article>
			<div class="AI-courses">
				<?php foreach ($AI_section as $AI): ?>
				<a href="course.php">
			        <div class="card1">
			            <img src= "<?= $AI["image"] ?>" alt="<?= $AI["alt"] ?>">

			            <h4 class="heading">
			                <?= $AI["title"] ?>
			            </h4>

			            <p class="description">
			                <i class="fa-solid fa-star"></i>
			                <?= $AI["rating"] ?> .
			                <?= $AI["category"] ?>
			            </p>
			        </div>
			    </a>
			    <?php endforeach; ?>
			</div>
		</section>

		<section id="Google">
			<h2 class="section-heading">Google AI Essentials Overview</h2>
			<div class="Google-courses">
				<?php foreach ($Google_section as $google): ?>
					<div class="card2">
					<img src="<?= $google["image"] ?>" alt="<?= $google["alt"] ?>">
					<article>
					<div class="provider1">
						<img src="<?= $google["company_logo"] ?>" alt="<?= $google["company_logo_alt"] ?>" class="company-logo">
						<h6><?= $google["company"] ?></h6>
						</div>
					<h4 class="heading"><?= $google["title"] ?>"</h4>
					<p class="description"><?= $google["category"] ?></p>
					<h5 class="purple-category"> <?= $google["badge"] ?></h5>
				</article>
				</div>
				<?php endforeach; ?>
			</div>
		</section>

		<section id="Trending">
		    <h2 class="section-heading">Trending</h2>

		    <div class="blue-squares">

		        <?php foreach ($Trending_groups as $groupTitle => $courses): ?>

		            <div class="blue-square">

		                <h2 class="heading2"><?= $groupTitle ?>:</h2>

		                <div class="cards">

		                    <?php foreach ($courses as $course): ?>

		                        <div class="card3">

		                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">

		                            <article>
		                                <div class="provider2">

		                                    <img src="<?= $course["company_logo"] ?>"
		                                         class="small-logo"
		                                         alt="<?= $course["company_logo_alt"] ?>">

		                                    <h6><?= $course["company"] ?></h6>

		                                </div>

		                                <h4 class="heading">
		                                    <?= $course["title"] ?>
		                                </h4>

		                                <p class="description">
		                                    <?= $course["category"] ?>
		                                    <i class="fa-solid fa-star"></i>
		                                    <?= $course["rating"] ?>
		                                </p>

		                            </article>

		                        </div>

		                    <?php endforeach; ?>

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






<!-- 

		<section id="beginner-courses">
		    <h2 class="section-heading">Beginner Courses</h2>

		    <div class="cards">
		        <?php foreach ($beginnerCourses as $course): ?>

		            <div class="card3">

		                <img src="<?= $course["image"] ?>"
		                     alt="<?= $course["alt"] ?>">

		                <article>
		                    <h4 class="heading">
		                        <?= $course["title"] ?>
		                    </h4>

		                    <p class="description">
		                        <?= $course["category"] ?>
		                    </p>

		                    <p>
		                        Level: <?= $course["level"] ?>
		                    </p>

		                    <p>
		                        Length: <?= $course["length"] ?>
		                    </p>
		                </article>

		            </div>

		        <?php endforeach; ?>
		    </div>
		</section>


		<section id="course-glance">
		    <h2 class="section-heading">Course at a Glance</h2>

		    <ul>
		        <?php foreach ($courseSummaries as $summary): ?>
		            <li><?= $summary ?></li>
		        <?php endforeach; ?>
		    </ul>
		</section>


		<section id="total-study-time">
		    <h2 class="section-heading">Total Study Time</h2>

		    <p>
		        Total study time: <?= $totalWeeks ?> weeks
		    </p>
		</section> -->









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