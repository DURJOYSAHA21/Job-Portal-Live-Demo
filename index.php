<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HireHub - Jobs, hiring and recruiting in one place</title>
    <meta name="description" content="HireHub is a student-built job portal demo: job seekers apply, employers hire, recruiters place candidates and admins keep it running.">
    <link rel="stylesheet" href="assets/landing/landing.css">
</head>
<body>
    <header class="nav" id="top">
        <div class="wrap nav-inner">
            <a href="#top" class="brand" aria-label="HireHub home">
                <span class="brand-mark">H</span>
                <span class="brand-name">HireHub</span>
            </a>
            <nav class="nav-links" aria-label="Sections">
                <a href="#roles">Who it's for</a>
                <a href="#how">How it works</a>
                <a href="#tour">Tour</a>
                <a href="#demo">Demo logins</a>
            </nav>
            <div class="nav-cta">
                <a href="auth/login-view.php" class="btn btn-ghost">Sign in</a>
                <a href="auth/signup-view.php" class="btn btn-primary">Get started</a>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="wrap hero-inner">
                <div class="hero-copy">
                    <span class="pill">Four roles &middot; one platform</span>
                    <h1>Hiring that works for <span class="grad">everyone</span> in the room.</h1>
                    <p class="hero-lead">
                        Job seekers find and apply. Employers post jobs and move applicants through a clear pipeline.
                        Recruiters place candidates for their clients. Admins keep it all fair. One sign-in takes each of them
                        to the right dashboard.
                    </p>
                    <div class="hero-actions">
                        <a href="auth/signup-view.php" class="btn btn-primary btn-lg">Create a free account</a>
                        <a href="#demo" class="btn btn-ghost btn-lg">Try a demo login</a>
                    </div>
                    <ul class="hero-stats">
                        <li><strong>4</strong> role dashboards</li>
                        <li><strong>6</strong> hiring stages</li>
                        <li><strong>1</strong> login for all</li>
                    </ul>
                </div>
                <div class="hero-shot">
                    <div class="browser">
                        <div class="browser-bar"><span></span><span></span><span></span></div>
                        <img src="assets/landing/seeker.webp" width="1440" height="900"
                             alt="HireHub job search page with filters and job cards">
                    </div>
                    <div class="float-card">
                        <span class="dot"></span>
                        <div>
                            <strong>Application shortlisted</strong>
                            <small>Backend Developer (PHP) &middot; Nexus Soft</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="roles">
            <div class="wrap">
                <div class="section-head">
                    <span class="eyebrow">Who it's for</span>
                    <h2>A dashboard built for each side of hiring</h2>
                    <p>Use the one sign-in above, or jump straight into a role's own portal.</p>
                </div>
                <div class="roles">
                    <article class="role">
                        <div class="role-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                        </div>
                        <h3>Job seekers</h3>
                        <ul>
                            <li>Search and filter jobs live</li>
                            <li>Apply with a PDF résumé, track every application</li>
                            <li>Job alerts when a matching role is posted</li>
                        </ul>
                        <a href="prachi/View/login_view.php" class="role-link">Seeker portal <span aria-hidden="true">&rarr;</span></a>
                    </article>
                    <article class="role">
                        <div class="role-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/></svg>
                        </div>
                        <h3>Employers</h3>
                        <ul>
                            <li>Post, edit, close and repost jobs</li>
                            <li>Move applicants from submitted to hired</li>
                            <li>Company and per-job analytics</li>
                        </ul>
                        <a href="durjoy/view/login-view.php" class="role-link">Employer portal <span aria-hidden="true">&rarr;</span></a>
                    </article>
                    <article class="role">
                        <div class="role-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6 6 0 0 1 3.5 6"/></svg>
                        </div>
                        <h3>Recruiters</h3>
                        <ul>
                            <li>Manage client companies and their jobs</li>
                            <li>Search candidates by skill and experience</li>
                            <li>One pipeline across every client</li>
                        </ul>
                        <a href="durjoy/view/recruiter/recruiter-login-view.php" class="role-link">Recruiter portal <span aria-hidden="true">&rarr;</span></a>
                    </article>
                    <article class="role">
                        <div class="role-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                        </div>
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

        <section class="section section-alt" id="how">
            <div class="wrap">
                <div class="section-head">
                    <span class="eyebrow">How it works</span>
                    <h2>From job post to hire in three steps</h2>
                </div>
                <ol class="steps">
                    <li>
                        <span class="step-num">1</span>
                        <h3>Sign up once</h3>
                        <p>Pick your account type. Employers and recruiters add company or agency details and an admin approves them.</p>
                    </li>
                    <li>
                        <span class="step-num">2</span>
                        <h3>Post or apply</h3>
                        <p>Employers and recruiters publish jobs. Seekers filter by category, location, type and salary, then apply in a click.</p>
                    </li>
                    <li>
                        <span class="step-num">3</span>
                        <h3>Track to hired</h3>
                        <p>Every application moves through <em>submitted &rarr; reviewed &rarr; shortlisted &rarr; interview &rarr; hired</em>, with messages on both sides.</p>
                    </li>
                </ol>
            </div>
        </section>

        <section class="section" id="tour">
            <div class="wrap">
                <div class="section-head">
                    <span class="eyebrow">Take the tour</span>
                    <h2>See each dashboard</h2>
                </div>
                <div class="tabs" role="tablist" aria-label="Dashboard screenshots">
                    <button role="tab" aria-selected="true" data-shot="seeker" data-alt="Job seeker job search page">Job seeker</button>
                    <button role="tab" aria-selected="false" data-shot="employer" data-alt="Employer dashboard with job and applicant stats">Employer</button>
                    <button role="tab" aria-selected="false" data-shot="recruiter" data-alt="Recruiter dashboard with clients and placements">Recruiter</button>
                    <button role="tab" aria-selected="false" data-shot="admin" data-alt="Admin dashboard with platform overview">Admin</button>
                </div>
                <div class="browser browser-lg">
                    <div class="browser-bar"><span></span><span></span><span></span></div>
                    <img id="tour-shot" src="assets/landing/seeker.webp" width="1440" height="900"
                         alt="Job seeker job search page" loading="lazy">
                </div>
            </div>
        </section>

        <section class="section section-alt" id="demo">
            <div class="wrap demo">
                <div class="demo-copy">
                    <span class="eyebrow">Try it now</span>
                    <h2>Log in with a demo account</h2>
                    <p>These accounts are filled with fictional companies, jobs and people, so you can click through every role without signing up.</p>
                    <a href="auth/login-view.php" class="btn btn-primary btn-lg">Open sign in</a>
                </div>
                <div class="demo-table" role="table" aria-label="Demo accounts">
                    <div class="demo-row demo-row-head" role="row">
                        <span role="columnheader">Role</span><span role="columnheader">Email</span><span role="columnheader">Password</span>
                    </div>
                    <div class="demo-row" role="row">
                        <span role="cell">Job seeker</span><code role="cell">prachi@gmail.com</code><code role="cell">Prachi12@</code>
                    </div>
                    <div class="demo-row" role="row">
                        <span role="cell">Employer</span><code role="cell">durjoy@gmail.com</code><code role="cell">Durjoy12@</code>
                    </div>
                    <div class="demo-row" role="row">
                        <span role="cell">Recruiter</span><code role="cell">durjoy.recruiter@gmail.com</code><code role="cell">Durjoy12@</code>
                    </div>
                    <div class="demo-row" role="row">
                        <span role="cell">Admin</span><code role="cell">progga@gmail.com</code><code role="cell">Progga12@</code>
                    </div>
                </div>
            </div>
        </section>

        <section class="section cta">
            <div class="wrap cta-inner">
                <h2>Ready to look around?</h2>
                <p>Create an account in under a minute, or sign in with a demo login above.</p>
                <div class="hero-actions">
                    <a href="auth/signup-view.php" class="btn btn-primary btn-lg">Get started</a>
                    <a href="auth/login-view.php" class="btn btn-ghost btn-lg">Sign in</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="wrap footer-inner">
            <div>
                <a href="#top" class="brand">
                    <span class="brand-mark">H</span>
                    <span class="brand-name">HireHub</span>
                </a>
                <p class="note">
                    A university team project by Durjoy Saha, Protiti Sahajee Prachi and Progga Fariba Haq,
                    built with PHP and MySQL. This is a demo, not a real job board: please don't enter real
                    personal details or passwords you use elsewhere.
                </p>
            </div>
            <a href="https://github.com/DURJOYSAHA21/Job-Portal-Live-Demo" class="btn btn-ghost" rel="noopener">View source on GitHub</a>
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
