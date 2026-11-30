<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HireHub - Jobs, hiring and recruiting in one place</title>
    <meta name="description" content="HireHub is a student-built job portal demo: job seekers apply, employers hire, recruiters place candidates and admins keep it running.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="assets/landing/landing.css">
</head>
<body>
    <header class="nav" id="top">
        <div class="wrap nav-inner">
            <a href="#top" class="brand" aria-label="HireHub home">
                <span class="brand-mark" aria-hidden="true"></span>
                <span class="brand-name">hirehub</span>
            </a>
            <nav class="nav-links" aria-label="Sections">
                <a href="#roles">Who it's for</a>
                <a href="#how">How it works</a>
                <a href="#tour">Tour</a>
                <a href="#demo">Demo logins</a>
            </nav>
            <div class="nav-cta">
                <a href="auth/login-view.php" class="link-quiet">Sign in</a>
                <a href="auth/signup-view.php" class="btn btn-dark">Get started</a>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="wrap hero-inner">
                <div class="hero-copy">
                    <p class="kicker"><span class="kicker-dot"></span>Job seekers, employers, recruiters, admins</p>
                    <h1>Hiring, without the <em>guesswork.</em></h1>
                    <p class="hero-lead">
                        Seekers find a job and always know where their application stands. Employers and recruiters
                        run every applicant through one clear pipeline. One sign-in, four dashboards.
                    </p>
                    <div class="hero-actions">
                        <a href="auth/signup-view.php" class="btn btn-dark btn-lg">Create a free account</a>
                        <a href="#demo" class="btn btn-line btn-lg">Try a demo login</a>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="frame">
                        <img src="assets/landing/seeker.webp" width="1440" height="900"
                             alt="HireHub job search page with filters and job cards">
                    </div>
                    <div class="sticker">
                        <span class="sticker-dot"></span>
                        <div>
                            <strong>You're shortlisted</strong>
                            <small>Backend Developer &middot; Nexus Soft</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="roles">
            <div class="wrap">
                <div class="section-head">
                    <h2>One platform, <em>four</em> ways in.</h2>
                    <p>Use the one sign-in, or go straight to a role's own portal.</p>
                </div>
                <div class="roles">
                    <article class="role role-seeker">
                        <span class="role-num">01</span>
                        <h3>Job seekers</h3>
                        <ul>
                            <li>Search and filter jobs live</li>
                            <li>Apply with a PDF résumé, track every application</li>
                            <li>Alerts when a matching job is posted</li>
                        </ul>
                        <a href="prachi/View/login_view.php" class="role-link">Seeker portal <span aria-hidden="true">&rarr;</span></a>
                    </article>
                    <article class="role role-employer">
                        <span class="role-num">02</span>
                        <h3>Employers</h3>
                        <ul>
                            <li>Post, edit, close and repost jobs</li>
                            <li>Move applicants from submitted to hired</li>
                            <li>Company and per-job analytics</li>
                        </ul>
                        <a href="durjoy/view/login-view.php" class="role-link">Employer portal <span aria-hidden="true">&rarr;</span></a>
                    </article>
                    <article class="role role-recruiter">
                        <span class="role-num">03</span>
                        <h3>Recruiters</h3>
                        <ul>
                            <li>Manage client companies and their jobs</li>
                            <li>Search candidates by skill and experience</li>
                            <li>One pipeline across every client</li>
                        </ul>
                        <a href="durjoy/view/recruiter/recruiter-login-view.php" class="role-link">Recruiter portal <span aria-hidden="true">&rarr;</span></a>
                    </article>
                    <article class="role role-admin">
                        <span class="role-num">04</span>
                        <h3>Admins</h3>
                        <ul>
                            <li>Approve, suspend and reactivate users</li>
                            <li>Resolve complaints and moderate jobs</li>
                            <li>Monthly reports with CSV export</li>
                        </ul>
                        <a href="progga/view/login-view.php" class="role-link">Admin portal <span aria-hidden="true">&rarr;</span></a>
                    </article>
                </div>
            </div>
        </section>

        <section class="section section-line" id="how">
            <div class="wrap how">
                <h2>From job post to hire, <em>in three steps.</em></h2>
                <ol class="steps">
                    <li>
                        <span class="step-num">1</span>
                        <h3>Sign up once</h3>
                        <p>Pick an account type. Employers and recruiters add company or agency details, then an admin approves them.</p>
                    </li>
                    <li>
                        <span class="step-num">2</span>
                        <h3>Post or apply</h3>
                        <p>Jobs go live in minutes. Seekers filter by category, location, type and salary, then apply with one click.</p>
                    </li>
                    <li>
                        <span class="step-num">3</span>
                        <h3>Track to hired</h3>
                        <p>Submitted, reviewed, shortlisted, interview, hired. Both sides see the same status and can message each other.</p>
                    </li>
                </ol>
            </div>
        </section>

        <section class="section" id="tour">
            <div class="wrap">
                <div class="section-head">
                    <h2>Take a look <em>inside.</em></h2>
                </div>
                <div class="tabs" role="tablist" aria-label="Dashboard screenshots">
                    <button role="tab" aria-selected="true" data-shot="seeker" data-alt="Job seeker job search page">Job seeker</button>
                    <button role="tab" aria-selected="false" data-shot="employer" data-alt="Employer dashboard with job and applicant stats">Employer</button>
                    <button role="tab" aria-selected="false" data-shot="recruiter" data-alt="Recruiter dashboard with clients and placements">Recruiter</button>
                    <button role="tab" aria-selected="false" data-shot="admin" data-alt="Admin dashboard with platform overview">Admin</button>
                </div>
                <div class="frame frame-lg">
                    <img id="tour-shot" src="assets/landing/seeker.webp" width="1440" height="900"
                         alt="Job seeker job search page" loading="lazy">
                </div>
            </div>
        </section>

        <section class="section dark" id="demo">
            <div class="wrap demo">
                <div class="demo-copy">
                    <h2>Look around with a <em>demo account.</em></h2>
                    <p>Every company, job and person in these accounts is made up, so click anything you like.</p>
                    <a href="auth/login-view.php" class="btn btn-lime btn-lg">Open sign in</a>
                </div>
                <dl class="demo-list">
                    <div>
                        <dt>Job seeker</dt>
                        <dd><code>prachi@gmail.com</code><code>Prachi12@</code></dd>
                    </div>
                    <div>
                        <dt>Employer</dt>
                        <dd><code>durjoy@gmail.com</code><code>Durjoy12@</code></dd>
                    </div>
                    <div>
                        <dt>Recruiter</dt>
                        <dd><code>durjoy.recruiter@gmail.com</code><code>Durjoy12@</code></dd>
                    </div>
                    <div>
                        <dt>Admin</dt>
                        <dd><code>progga@gmail.com</code><code>Progga12@</code></dd>
                    </div>
                </dl>
            </div>
        </section>

        <section class="section">
            <div class="wrap">
                <div class="cta">
                    <h2>Ready when <em>you are.</em></h2>
                    <p>Make an account in under a minute, or sign in with a demo login.</p>
                    <div class="hero-actions">
                        <a href="auth/signup-view.php" class="btn btn-light btn-lg">Get started</a>
                        <a href="auth/login-view.php" class="btn btn-line-light btn-lg">Sign in</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="wrap footer-inner">
            <div>
                <a href="#top" class="brand">
                    <span class="brand-mark" aria-hidden="true"></span>
                    <span class="brand-name">hirehub</span>
                </a>
                <p class="note">
                    A university team project by Durjoy Saha, Protiti Sahajee Prachi and Progga Fariba Haq,
                    built with PHP and MySQL. This is a demo, not a real job board: please don't enter real
                    personal details or passwords you use elsewhere.
                </p>
            </div>
            <a href="https://github.com/DURJOYSAHA21/Job-Portal-Live-Demo" class="btn btn-line" rel="noopener">View source on GitHub</a>
        </div>
    </footer>

    <script>
        // Screenshot tabs in the tour section.
        document.querySelectorAll('.tabs [role="tab"]').forEach(function (tab) {
            tab.addEventListener('click', function () {
                document.querySelectorAll('.tabs [role="tab"]').forEach(function (t) {
                    t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
                });
                var img = document.getElementById('tour-shot');
                img.src = 'assets/landing/' + tab.dataset.shot + '.webp';
                img.alt = tab.dataset.alt;
            });
        });
    </script>
</body>
</html>
