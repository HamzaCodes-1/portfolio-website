<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Hamza Ahmad Samir — Resume</title>
  <meta name="description" content="Personal resume website for Hamza Ahmad Samir.">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <!-- Top navigation -->
  <header class="site-header">
    <div class="container header-inner">
      <a class="brand" href="#home">Hamza Samir</a>
      <button id="nav-toggle" aria-label="Toggle navigation">☰</button>
      <nav id="nav">
        <a href="#home" class="nav-link">Home</a>
        <a href="#about" class="nav-link">About</a>
        <a href="#projects" class="nav-link">Projects</a>
        <a href="#contact" class="nav-link">Contact</a>
      </nav>
    </div>
  </header>

  <!-- Home / photo -->
  <main>
    <section id="home" class="hero">
      <div class="container hero-inner">
        <div class="hero-text">
          <h1>Hi, I'm <span class="accent">Hamza Ahmad Samir</span></h1>
          <p class="lead">Web developer & computer science student — building clean, responsive web experiences.</p>
          <p class="cta-row">
            <a class="btn" href="#projects">View Projects</a>
            <a class="btn btn-outline" href="https://github.com/HamzaCodes-1" target="_blank" rel="noopener">GitHub</a>
          </p>
        </div>
         <div class="hero-photo">
          <img src="image.png" alt="">
        </div>
    </section>

    <!-- About -->
    <section id="about" class="section">
      <div class="container">
        <h2>About</h2>
        <div class="grid about-grid">
          <div>
            <h3>Education</h3>
            <p>B.Sc. in Computer Science — Egypt Japan University Of Science & Technology, expected graduation: 2028.</p>

            <h3>Skills</h3>
            <ul class="skill-list">
              <li>HTML5 & CSS3 (responsive layouts)</li>
              <li>JavaScript (DOM, fetch, ES6+)</li>
              <li>Version control: Git & GitHub</li>
            </ul>
          </div>

          <div>
            <h3>Career Objective</h3>
            <p>To become a skilled cybersecurity penetration tester by building a strong foundation in networking, web technologies, and security analysis, while continuously improving through hands-on labs, real-world projects, and structured learning paths.</p>

            <h3>Contact</h3>
            <p>Email: <a href="mailto:hamza.ahmad.samir@gmail.com">Hamza.ahmad.samir@gmail.com</a></p>
            <p>LinkedIn: <a href="https://www.linkedin.com/in/hamza-ahmad-40a6283a0/" target="_blank" rel="noopener">Link</a></p>
          </div>
        </div>
      </div>
    </section>

    <!-- Projects -->
    <section id="projects" class="section bg-light">
      <div class="container">
        <h2>Projects</h2>
        <p class="muted">Interactive showcases with demo links and short descriptions.</p>

        <div class="grid projects-grid" id="projects-list">
          <!-- Project cards: duplicate/replace these -->
          <article class="card">
            <h3>Project One</h3>
            <p class="muted">Test test test.</p>
            <p class="card-tags">HTML • CSS • JavaScript</p>
            <p class="card-actions">
              <a class="btn btn-sm btn-outline" href="https://github.com/salwa107/Courier-Delivery-Software-Engineering-project" target="_blank">Source</a>
              </p>
          </article>

          <article class="card">
            <h3>Project Two</h3>
            <p class="muted">Short description of project two — coursework or personal project.</p>
            <p class="card-tags">React • Node.js</p>
            <p class="card-actions">
              <a class="btn btn-sm btn-outline" href="https://github.com/HamzaCodes-1/portfolio-website" target="_blank" rel="noopener">Source</a>
            </p>
          </article>

          <!-- Add more project cards as needed -->
        </div>
      </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="section">
      <div class="container">
        <h2>Contact</h2>
        <div class="grid contact-grid">
          <div>
            <p>If you'd like to reach out about opportunities, projects, or collaborations, send a message:</p>

            <form id="contact-form" action="api/contact.php" method="post" novalidate>

              <label for="name">Name</label>
              <input id="name" name="name" type="text" required minlength="2">

              <label for="email">Email</label>
              <input id="email" name="email" type="email" required>

              <label for="message">Message</label>
              <textarea id="message" name="message" rows="6" required minlength="10"></textarea>

              <div class="form-row">
                <button class="btn" type="submit">Send Message</button>
                <button class="btn btn-outline" type="reset">Reset</button>
              </div>

              <p id="form-feedback" role="status" aria-live="polite"></p>
            </form>
          </div>

          <aside class="aside-card">
            <h3>Other ways to connect</h3>
            <ul class="contact-list">
              <li>Email: <a href="mailto:Hamza.320240142@ejust.edu.eg">Hamza.320240142@ejust.edu.eg</a></li>
              <li>LinkedIn: <a href="https://www.linkedin.com/in/hamza-ahmad-40a6283a0/" target="_blank" rel="noopener">linkedin.com/in/Hamza Ahmad</a></li>
              <li>GitHub: <a href="https://github.com/HamzaCodes-1" target="_blank" rel="noopener">github.com/HamzaCodes-1</a></li>
            </ul>
            <p class="muted small"></p>
          </aside>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="site-footer">
      <div class="container">
        <p>© <span id="year"></span> Hamza Ahmad Samir — Built with HTML, CSS & JavaScript.</p>
      </div>
    </footer>
  </main>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
