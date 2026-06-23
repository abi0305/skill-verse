<?php
$message_status = "";
$message_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = strip_tags(trim($_POST["message"]));

    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message_status = "Please fill out all fields correctly so I can get back to you.";
        $message_class = "error";
    } else {
        // Here you would process the message (e.g., mail or save to db).
        // For demonstration, we display a beautiful success toast.
        $message_status = "Hi $name, your message has been received! I will contact you shortly.";
        $message_class = "success";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abinaya R | Full Stack Developer Portfolio</title>
    <!-- CSS Stylesheet -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Background glowing shapes -->
    <div class="glow-bg">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <!-- Sticky Navigation Bar -->
    <nav>
        <div class="nav-container">
            <a href="#" class="logo">Abinaya R</a>
            <ul class="nav-links" id="navLinks">
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <span class="hero-subtitle">Welcome to my space</span>
            <h1 class="hero-title">Hi, I'm <span>Abinaya R</span><br>a <span id="typing-text">Full Stack Developer</span></h1>
            <p class="hero-desc">
                A passionate fresher web developer based in India. I love designing elegant, user-centric interfaces and building fast, robust backend applications.
            </p>
            <div class="hero-buttons">
                <a href="#projects" class="btn btn-primary">View Projects</a>
                <a href="#contact" class="btn btn-secondary">Let's Connect</a>
            </div>
            <div class="hero-socials">
                <a href="https://linkedin.com/in/yourprofile" target="_blank" class="social-icon" aria-label="LinkedIn">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.779-1.75-1.75s.784-1.75 1.75-1.75 1.75.779 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                    </svg>
                </a>
                <a href="https://github.com" target="_blank" class="social-icon" aria-label="GitHub">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                    </svg>
                </a>
            </div>
        </div>
        <div class="hero-image-wrapper">
            <div class="hero-image-glow"></div>
            <img src="developer_avatar.png" alt="Abinaya R Avatar" class="hero-image">
        </div>
    </section>

    <!-- About Section -->
    <section id="about">
        <div class="section-header">
            <h2>About Me</h2>
            <p>A peek into my journey and professional approach.</p>
        </div>
        <div class="about-container">
            <div class="about-text">
                <p>
                    I am an enthusiastic Full Stack Developer starting my professional career path. I recently graduated and have focused extensively on building solid foundations in both frontend interfaces and server-side operations.
                </p>
                <p>
                    My experience revolves around developing clean responsive layouts using modern frontend and backend tool, coupled with backend database integrations using PHP. I enjoy solving algorithmic challenges and constantly adapt to cutting-edge tools in the industry like React.
                </p>
            </div>
            <div class="about-stats">
                <div class="stat-card">
                    <span class="stat-num">2+</span>
                    <span class="stat-label">Projects Built</span>
                </div>
                <div class="stat-card">
                    <span class="stat-num">100%</span>
                    <span class="stat-label">Self Driven</span>
                </div>
                <div class="stat-card">
                    <span class="stat-num">A+</span>
                    <span class="stat-label">Adaptability</span>
                </div>
                <div class="stat-card">
                    <span class="stat-num">24/7</span>
                    <span class="stat-label">Tech Enthusiast</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills">
        <div class="section-header">
            <h2>Technical Toolkit</h2>
            <p>Technologies I work with daily to bring applications to life.</p>
        </div>
        <div class="skills-grid">
            <!-- HTML5 -->
            <div class="skill-card" style="--hover-color: #f97316; --glow-color: rgba(249, 115, 22, 0.3);">
                <div class="skill-icon">
                    <svg width="40" height="40" fill="#f97316" viewBox="0 0 24 24">
                        <path d="M1.5 0h21l-1.91 21.563L11.977 24l-8.564-2.438L1.5 0zm7.031 9.75l-.232-2.625h9.437l-.234-2.625H5.859l.7 7.875h7.796l-.313 3.515-2.063.563-2.063-.563-.125-1.422H7.234l.235 2.656 4.508 1.25 4.531-1.25.61-6.875H8.531z"/>
                    </svg>
                </div>
                <h3>HTML5</h3>
                <span class="skill-level">95%</span>
                <div class="skill-bar-container">
                    <div class="skill-bar" style="width: 95%; background: #f97316;"></div>
                </div>
            </div>

            <!-- CSS3 -->
            <div class="skill-card" style="--hover-color: #3b82f6; --glow-color: rgba(59, 130, 246, 0.3);">
                <div class="skill-icon">
                    <svg width="40" height="40" fill="#3b82f6" viewBox="0 0 24 24">
                        <path d="M1.5 0h21l-1.91 21.563L11.977 24l-8.564-2.438L1.5 0zm5.49 11.25l.235 2.625 4.752 1.312 4.743-1.312.313-3.516H7.922l-.233-2.625h10.428l.232-2.625H4.828l.7 7.875h11.29l-.426 4.812-4.415 1.219-4.406-1.219-.281-3.156H4.8l.42 4.688 6.757 1.875 6.78-1.875.923-10.313H6.99z"/>
                    </svg>
                </div>
                <h3>CSS3</h3>
                <span class="skill-level">90%</span>
                <div class="skill-bar-container">
                    <div class="skill-bar" style="width: 90%; background: #3b82f6;"></div>
                </div>
            </div>

            <!-- JavaScript -->
            <div class="skill-card" style="--hover-color: #eab308; --glow-color: rgba(234, 179, 8, 0.3);">
                <div class="skill-icon">
                    <svg width="40" height="40" fill="#eab308" viewBox="0 0 24 24">
                        <path d="M3 3h18v18H3V3zm12.525 10.934c-.11-.53-.448-.962-.83-1.218-.396-.264-.997-.478-1.824-.627-.8-.146-1.127-.291-1.32-.423-.193-.131-.29-.319-.29-.56 0-.256.126-.452.378-.588.253-.136.634-.204 1.144-.204.512 0 .888.136 1.126.406.239.271.393.684.464 1.24h2.518c-.067-.988-.415-1.777-1.042-2.368-.628-.59-1.503-.886-2.628-.886-1.163 0-2.073.327-2.73.98-.658.653-.987 1.517-.987 2.593 0 1.057.299 1.839.897 2.348.599.509 1.579.864 2.94 1.066 1.02.15 1.62.339 1.798.567.18.228.269.52.269.878 0 .366-.153.649-.461.85-.307.201-.767.302-1.38.302-.676 0-1.189-.172-1.537-.517-.348-.346-.554-.863-.618-1.554h-2.55c.08 1.206.511 2.154 1.291 2.846.781.691 1.86 1.037 3.238 1.037 1.22 0 2.215-.347 2.983-1.04.767-.694 1.15-1.627 1.15-2.798 0-.96-.289-1.688-.868-2.185zm-7.669 1.206h-2.3c-.02.433.09.805.328 1.115.239.311.606.467 1.103.467.458 0 .825-.138 1.103-.414.278-.276.438-.632.482-1.068h2.3c-.086 1.082-.533 1.942-1.34 2.583-.807.64-1.84.96-3.1.96-1.292 0-2.32-.401-3.08-1.204-.76-.803-1.141-1.921-1.141-3.356 0-1.422.385-2.529 1.156-3.322.771-.793 1.821-1.19 3.15-1.19 1.206 0 2.164.384 2.873 1.152.71.768 1.065 1.802 1.065 3.104v.704z"/>
                    </svg>
                </div>
                <h3>JavaScript</h3>
                <span class="skill-level">85%</span>
                <div class="skill-bar-container">
                    <div class="skill-bar" style="width: 85%; background: #eab308;"></div>
                </div>
            </div>

            <!-- PHP -->
            <div class="skill-card" style="--hover-color: #6366f1; --glow-color: rgba(99, 102, 241, 0.3);">
                <div class="skill-icon">
                    <svg width="40" height="40" fill="#6366f1" viewBox="0 0 24 24">
                        <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm6.924 9.172c-.104-.492-.321-.861-.652-1.107-.33-.245-.765-.368-1.305-.368H12.63c.094-.652.29-1.282.589-1.888.298-.606.666-1.077 1.105-1.413l1.839 3.513c.088-.041.16-.099.215-.172.054-.074.081-.161.081-.26 0-.104-.035-.198-.105-.281l-1.986-3.8c-.524.373-.974.908-1.352 1.603-.378.696-.653 1.458-.826 2.287H8.729c-.062-.486-.217-.852-.464-1.096-.247-.245-.595-.368-1.045-.368H4.636l.995 1.9c.094-.652.29-1.282.589-1.888.299-.606.667-1.077 1.105-1.413l1.839 3.513c.088-.041.16-.099.215-.172.054-.074.081-.161.081-.26 0-.104-.035-.198-.105-.281l-1.986-3.8c-.524.373-.974.908-1.352 1.603-.378.696-.653 1.458-.826 2.287H2.82c-.062-.486-.217-.852-.464-1.096-.247-.245-.595-.368-1.045-.368H0v2.6h1.311c.216 0 .385.05.508.15.123.1.2.254.23.463L3.294 17h2.383l-1.127-6.2h3.06c.094.652.29 1.282.589 1.888.299.606.667 1.077 1.105 1.413l1.839-3.513c-.088.041-.16.099-.215.172-.054.074-.081.161-.081.26 0 .104.035.198.105.281l1.986 3.8c.524-.373.974-.908 1.352-1.603.378-.696.653-1.458.826-2.287h3.468c.062.486.217.852.464 1.096.247.245.595.368 1.045.368H24v-2.6h-1.311c-.216 0-.385-.05-.508-.15-.123-.1-.2-.254-.23-.463l-1.245-6.845h-2.383l1.127 6.2h-2.326v-.001z"/>
                    </svg>
                </div>
                <h3>PHP</h3>
                <span class="skill-level">80%</span>
                <div class="skill-bar-container">
                    <div class="skill-bar" style="width: 80%; background: #6366f1;"></div>
                </div>
            </div>

            <!-- React -->
            <div class="skill-card" style="--hover-color: #06b6d4; --glow-color: rgba(6, 182, 212, 0.3);">
                <div class="skill-icon">
                    <svg width="40" height="40" fill="#06b6d4" viewBox="0 0 24 24">
                        <path d="M24 10.935c0 3.017-4.148 5.753-10.147 6.843l2.84 4.919c.307.532.125 1.212-.407 1.52-.53.307-1.21.125-1.518-.407l-3.08-5.335-3.08 5.335c-.308.532-.988.714-1.518.407-.532-.308-.714-.988-.407-1.52l2.84-4.919C3.473 16.63 0 13.882 0 10.935c0-3.017 4.148-5.753 10.147-6.843L7.307.828c-.307-.532-.125-1.212.407-1.52.53-.307 1.21-.125 1.518.407l3.08 5.335 3.08-5.335c.308-.532.988-.714 1.518-.407.532.308.714.988.407 1.52l-2.84 4.919C20.527 5.24 24 7.988 24 10.935zm-12 2.065c1.14 0 2.065-.925 2.065-2.065 0-1.14-.925-2.065-2.065-2.065-1.14 0-2.065.925-2.065 2.065 0 1.14.925 2.065 2.065 2.065z"/>
                    </svg>
                </div>
                <h3>React</h3>
                <span class="skill-level">65% (Learning)</span>
                <div class="skill-bar-container">
                    <div class="skill-bar" style="width: 65%; background: #06b6d4;"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects">
        <div class="section-header">
            <h2>Featured Projects</h2>
            <p>Selected work exhibiting frontend interfaces and complete logical architectures.</p>
        </div>
        <div class="projects-grid">
            <!-- Project 1 -->
            <div class="project-card">
                <div class="project-img-container">
                    <div class="project-glow-art" style="--primary: #8b5cf6;"></div>
                    <div class="project-card-icon">🏫</div>
                </div>
                <div class="project-info">
                    <div class="project-tags">
                        <span class="project-tag">PHP</span>
                        <span class="project-tag">MySQL</span>
                        <span class="project-tag">HTML5/CSS3</span>
                    </div>
                    <h3>College Web Portal</h3>
                    <p>
                        A comprehensive management system for administration and academic activities. Handles database operations to track student enrollment records, attendance statuses, and library availability logs dynamically.
                    </p>
                    <a href="index.php" class="project-link">
                        Explore Project 
                        <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            <!-- Project 2 -->
            <div class="project-card">
                <div class="project-img-container">
                    <div class="project-glow-art" style="--primary: #06b6d4;"></div>
                    <div class="project-card-icon">⛽</div>
                </div>
                <div class="project-info">
                    <div class="project-tags">
                        <span class="project-tag">JavaScript</span>
                        <span class="project-tag">PHP</span>
                        <span class="project-tag">APIs</span>
                    </div>
                    <h3>Petrol Bunk Identifier</h3>
                    <p>
                        An interactive geolocation system designed to identify and locate petrol pumps based on coordinates. Provides distances, fuel status details, and real-time navigation parameters.
                    </p>
                    <a href="#" class="project-link">
                        Explore Project 
                        <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact">
        <div class="section-header">
            <h2>Get In Touch</h2>
            <p>Have an exciting opportunity or project? Reach out and let's collaborate.</p>
        </div>
        <div class="contact-container">
            <div class="contact-info">
                <h3>Let's discuss something great!</h3>
                <p>
                    I'm currently looking for developer opportunities. If you're looking for a determined, highly adaptive fresher developer to add to your web engineering team, I'd love to chat.
                </p>
                <div class="contact-details">
                    <!-- Email -->
                    <div class="contact-item">
                        <div class="contact-item-icon">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M0 3v18h24v-18h-24zm6.623 7.929l-4.623 3.812v-8.104l4.623 4.292zm.947.879l4.43 4.114 4.428-4.113 5.369 5.419h-19.596l5.369-5.42zm4.43 2.112l-4.479-4.159-4.743-4.4h18.444l-4.743 4.4-4.479 4.159zm5.378-2.991l4.622-4.291v8.102l-4.622-3.811z"/>
                            </svg>
                        </div>
                        <div class="contact-item-details">
                            <span class="contact-item-label">Email Me</span>
                            <span class="contact-item-value">abi822025@gmail.com</span>
                        </div>
                    </div>
                    <!-- Phone -->
                    <div class="contact-item">
                        <div class="contact-item-icon">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20 22.622l-3.276-3.276c-.08-.08-.19-.12-.3-.12h-2.375c-.246 0-.465-.144-.56-.372l-1.638-3.931c-.08-.19-.04-.41.1-.55l1.623-1.623c.31-.31.36-.78.13-1.15l-3.32-5.31c-.22-.35-.64-.53-1.04-.43l-3.32.83c-.31.08-.59.27-.78.53l-3.13 4.17c-.43.58-.51 1.34-.21 2l7.23 15.65c.34.74 1.05 1.23 1.86 1.28l4.98.31c.21.01.42-.04.6-.16l3.77-2.51c.4-.27.56-.78.37-1.23zm-10.45-8.49l-5.61-12.13 2.15-.54 2.87 4.59-1.09 1.09c-.2.2-.26.5-.15.75l1.83 4.39-2-2.12-.04.42c-.05.47-.28.9-.65 1.18l-1.95 1.5 4.64-1.13z"/>
                            </svg>
                        </div>
                        <div class="contact-item-details">
                            <span class="contact-item-label">Call Me</span>
                            <span class="contact-item-value">+91 8220258805</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-wrapper">
                <?php if (!empty($message_status)): ?>
                    <div class="toast-msg <?php echo $message_class; ?>">
                        <?php echo $message_status; ?>
                    </div>
                <?php endif; ?>
                
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . "#contact"); ?>" method="POST">
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="e.g. John Doe" required>
                    </div>
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="e.g. john@example.com" required>
                    </div>
                    <div class="form-group">
                        <label for="message" class="form-label">Message</label>
                        <textarea name="message" id="message" class="form-control" placeholder="Write your message here..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <a href="#" class="footer-logo">Abinaya R</a>
            <div class="footer-links">
                <a href="#about">About</a>
                <a href="#skills">Skills</a>
                <a href="#projects">Projects</a>
                <a href="#contact">Contact</a>
            </div>
            <p class="footer-copyright">&copy; 2026 Abinaya R. All rights reserved.</p>
        </div>
    </footer>

    <!-- Interactive Scripts -->
    <script>
        // Mobile Navigation Menu Toggle
        const navToggle = document.getElementById('navToggle');
        const navLinks = document.getElementById('navLinks');
        
        navToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            navToggle.classList.toggle('open');
        });

        // Close mobile menu on clicking any navigation link
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
            });
        });

        // Smooth Subtitle Typing Effect
        const typingElement = document.getElementById('typing-text');
        const roles = ["Web Developer", "Problem Solver", "Tech Enthusiast"];
        let roleIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        
        function typeEffect() {
            const currentRole = roles[roleIndex];
            if (isDeleting) {
                typingElement.textContent = currentRole.substring(0, charIndex - 1);
                charIndex--;
            } else {
                typingElement.textContent = currentRole.substring(0, charIndex + 1);
                charIndex++;
            }

            let typeSpeed = isDeleting ? 70 : 150;

            if (!isDeleting && charIndex === currentRole.length) {
                // Wait at the end of typing
                typeSpeed = 2000;
                isDeleting = true;
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                roleIndex = (roleIndex + 1) % roles.length;
                typeSpeed = 500;
            }

            setTimeout(typeEffect, typeSpeed);
        }

        document.addEventListener('DOMContentLoaded', () => {
            typeEffect();
        });
    </script>
</body>
</html>