@php
    $resolveMediaUrl = function (?string $path, string $fallback = ''): string {
        if (empty($path)) {
            return $fallback;
        }
        if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }
        if (\Illuminate\Support\Str::startsWith($path, 'storage/')) {
            return asset($path);
        }
        return asset(ltrim($path, '/'));
    };

    $profileName = $profile->name ?? 'Habiburrasyid Assabily';
    $shortName = $profile->short_name ?? 'Rasyid';
    $roleHeadline = $profile->role_headline ?? 'Web Designer | UI/UX Designer | Frontend Developer';
    $heroDescription = $profile->hero_description ?? 'Student at SMK Telkom Sidoarjo majoring in SIJA. Passionate about creating modern, simple, and interactive web experiences. Experienced in UI/UX Design, Frontend Development, and website design.';
    $aboutParagraph1 = $profile->about_paragraph_1 ?? 'I am Habiburrasyid Assabily, a student at SMK Telkom Sidoarjo majoring in Network Information Systems and Applications (SIJA). I have a strong interest in UI/UX Design, front-end development, and website design.';
    $aboutParagraph2 = $profile->about_paragraph_2 ?? 'Experienced in using Figma, HTML, CSS, Laravel, and JavaScript to create modern, simple, and interactive interfaces. I\'m passionate about learning new technologies and collaborating with others to build amazing digital solutions.';
    $avatarUrl = $resolveMediaUrl($profile->avatar_path ?? null, asset('images/rased2.jpg'));
    $cvUrl = $profile->cv_url ?? 'https://drive.google.com/file/d/1gEKdUd6xns-bKwBJ8bQHXclnRBHSVLAD/view?usp=drive_link';
    $email = $profile->email ?? 'habiburrasyid.assabily@gmail.com';
    $whatsapp = $profile->whatsapp ?? '+62 8573 9439026';
    $whatsappUrl = $profile->whatsapp_url ?? 'https://wa.me/6285739439026';
    $location = $profile->location ?? 'Sidoarjo, Indonesia';
    $githubUrl = $profile->github_url ?? 'https://github.com/habiburrasyid';
    $instagramUrl = $profile->instagram_url ?? 'https://www.instagram.com/rasyedd_/';
    $linkedinUrl = $profile->linkedin_url ?? 'https://www.linkedin.com/in/habiburrasyid-assabily-059b672b8/';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - {{ $profileName }}</title>
    <link rel="stylesheet" href="{{ asset('portfolio.css') }}">
</head>
<body>
    <!-- Loading Screen -->
    <div class="loading-screen" id="loadingScreen">
        <div class="loading-background">
            <div class="loading-blob blob-1"></div>
            <div class="loading-blob blob-2"></div>
            <div class="loading-blob blob-3"></div>
        </div>

        <div class="loading-particles" id="loadingParticles"></div>

        <div class="loading-content">
            <div class="loading-text-container">
                <h1 class="loading-text">
                    <span class="glitch" id="loadingGlitchText" data-text=""></span>
                </h1>
            </div>

            <div class="rotating-symbol">
                <svg viewBox="0 0 100 100" width="60" height="60">
                    <circle cx="50" cy="50" r="45" fill="none" stroke="url(#loadingGradient)" stroke-width="3" opacity="0.5"/>
                    <circle cx="50" cy="50" r="35" fill="none" stroke="url(#loadingGradient)" stroke-width="2" opacity="0.3"/>
                    <circle cx="50" cy="50" r="25" fill="none" stroke="url(#loadingGradient)" stroke-width="1.5" opacity="0.2"/>
                    <defs>
                        <linearGradient id="loadingGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#9333ea"/>
                            <stop offset="50%" stop-color="#7c3aed"/>
                            <stop offset="100%" stop-color="#06b6d4"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>

            <div class="progress-bar-container">
                <div class="progress-bar" id="loadingProgressBar"></div>
            </div>

            <p class="progress-text" id="loadingProgressText">0%</p>
        </div>

        <div class="loading-dots">
            <span class="dot"></span>
            <span class="dot"></span>
            <span class="dot"></span>
        </div>
    </div>

    <div class="App">
        <div class="content-wrapper">
            <div class="particles"></div>

            <!-- Navbar -->
            <nav class="navbar">
                <div class="nav-container">
                    <div class="nav-logo" id="secretLogoTrigger" style="cursor: pointer;">
                        <span class="logo-text">&lt;</span>
                        <span class="logo-name">{{ $shortName }}</span>
                        <span class="logo-text">&gt;</span>
                    </div>

                    <div class="nav-menu" id="navMenu">
                        <a href="#home" class="nav-link">Home</a>
                        <a href="#about" class="nav-link">About</a>
                        <a href="#projects" class="nav-link">Projects</a>
                        <a href="#experience" class="nav-link">Experience</a>
                        <a href="#skills" class="nav-link">Skills</a>
                        <a href="#contact" class="nav-link">Contact</a>
                    </div>

                    <div class="hamburger" id="hamburgerBtn">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </nav>

            <!-- Hero -->
            <section id="home" class="hero">
                <div class="hero-content">
                    <div class="hero-text">
                        <div class="greeting">
                            <span class="wave">👋</span>
                            <span>Welcome to my portfolio!</span>
                        </div>

                        <h1 class="hero-title">
                            Hi, I'm <span class="name">{{ $profileName }}</span>
                        </h1>

                        <p class="hero-subtitle">
                            {{ $roleHeadline }}
                        </p>

                        <p class="hero-description">
                            {{ $heroDescription }}
                        </p>

                        <div class="hero-buttons">
                            <a href="#projects" class="btn btn-primary">
                                View My Work
                                <span class="btn-icon">→</span>
                            </a>
                            <a href="{{ $cvUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                                Open CV
                            </a>
                        </div>

                        <div class="hero-social">
                            <p class="social-label">Follow me on:</p>
                            <div class="social-icons">
                                <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer" class="social-icon github" title="GitHub">
                                    <svg viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.001 12.001 0 0024 12c0-6.63-5.37-12-12-12z"/>
                                    </svg>
                                </a>
                                <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" class="social-icon instagram" title="Instagram">
                                    <svg viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0m0 21.6c-5.297 0-9.6-4.303-9.6-9.6s4.303-9.6 9.6-9.6 9.6 4.303 9.6 9.6-4.303 9.6-9.6 9.6M12 4c-4.418 0-8 3.582-8 8s3.582 8 8 8 8-3.582 8-8-3.582-8-8-8m0 13.2c-2.862 0-5.2-2.338-5.2-5.2s2.338-5.2 5.2-5.2 5.2 2.338 5.2 5.2-2.338 5.2-5.2 5.2M14 6c0 .55-.45 1-1 1s-1-.45-1-1 .45-1 1-1 1 .45 1 1z"/>
                                    </svg>
                                </a>
                                <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" class="social-icon linkedin" title="LinkedIn">
                                    <svg viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 0C5.37 0 0 5.37 0 12s5.37 12 12 12 12-5.37 12-12S18.63 0 12 0zm-2 16h-2V9h2v7zm-1-8c-.66 0-1.2-.55-1.2-1.2s.54-1.2 1.2-1.2c.66 0 1.2.55 1.2 1.2S9.66 8 9 8zm8 8h-1.99v-3.5c0-.83-.3-1.4-1.04-1.4-.57 0-.9.38-1.05.75-.05.13-.07.3-.07.48V16h-2V9h2v1c.3-.46.83-1.12 2.04-1.12 1.49 0 2.61.99 2.61 3.1V16z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="hero-visual">
                        <div class="code-box">
                            <div class="code-header">
                                <span class="code-dot red"></span>
                                <span class="code-dot yellow"></span>
                                <span class="code-dot green"></span>
                            </div>
                            <div class="code-content">
                                <pre><code>const aboutMe = {
  name: '{{ $shortName }}',
  role: 'UI/UX Designer',
  location: '{{ $location }}',
  skills: ['Figma', 'Laravel', 'HTML', 'CSS']
}</code></pre>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="floating-elements">
                    <div class="float-1"></div>
                    <div class="float-2"></div>
                    <div class="float-3"></div>
                </div>

                <div class="scroll-indicator">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M12 5v14M5 12l7 7 7-7" strokeWidth="2" strokeLinecap="round"/>
                    </svg>
                </div>
            </section>

            <!-- About -->
            <section id="about" class="about">
                <div class="about-container">
                    <h2 class="section-title">About Me</h2>

                    <div class="about-content">
                        <div class="about-text">
                            <p>{{ $aboutParagraph1 }}</p>
                            <p>{{ $aboutParagraph2 }}</p>

                            <!-- STATISTIK OTOMATIS DARI DATABASE -->
                            <div class="about-stats">
                                <div class="stat">
                                    <h3 class="stat-counter" data-target="{{ $totalProjects }}">{{ $totalProjects }}+</h3>
                                    <p>Projects Completed</p>
                                </div>
                                <div class="stat">
                                    <h3 class="stat-counter" data-target="{{ $totalExperiences }}">{{ $totalExperiences }}+</h3>
                                    <p>Experiences</p>
                                </div>
                                <div class="stat">
                                    <h3 class="stat-counter" data-target="{{ $totalSkills }}">{{ $totalSkills }}+</h3>
                                    <p>Skills</p>
                                </div>
                            </div>
                        </div>

                        <div class="about-image">
                            <div class="image-wrapper">
                                <img src="{{ $avatarUrl }}" alt="Profile">
                                <div class="image-border"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Projects -->
            <section id="projects" class="projects">
                <div class="projects-container">
                    <h2 class="section-title">Featured Projects</h2>

                    <div class="projects-grid">
                        @foreach ($projects as $index => $project)
                            @php
                                $projectLink = $project->project_url ?: '#';
                                $tags = is_array($project->tags) ? $project->tags : [];
                            @endphp
                            <div class="project-card" style="animation-delay: {{ $index * 0.1 }}s;">
                                <div class="project-image">
                                    <img src="{{ $resolveMediaUrl($project->image_path, asset('images/project-1.jpg')) }}" alt="{{ $project->title }}">
                                    <div class="overlay">
                                        <a href="{{ $projectLink }}" class="project-link" @if($projectLink !== '#') target="_blank" rel="noopener noreferrer" @endif>View Project</a>
                                    </div>
                                </div>
                                <div class="project-content">
                                    <h3>{{ $project->title }}</h3>
                                    <p>{{ $project->description }}</p>
                                    <div class="tech-stack">
                                        @foreach ($tags as $tag)
                                            <span class="tech-tag">{{ $tag }}</span>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="project-decoration"></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- Experience -->
            <section id="experience" class="experience">
                <div class="experience-container">
                    <h2 class="section-title">Experience &amp; Achievements</h2>

                    <p class="section-subtitle">
                        Perjalanan saya dalam berbagai pengalaman, prestasi, dan kesempatan belajar
                    </p>

                    <div class="experience-grid">
                        @foreach ($experiences as $index => $exp)
                            <div class="experience-card" style="animation-delay: {{ $index * 0.1 }}s;">
                                <div class="card-image-container">
                                    <img src="{{ $resolveMediaUrl($exp->image_path, 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&h=400&fit=crop') }}" alt="{{ $exp->title }}" class="card-image">
                                    <div class="image-overlay"></div>
                                    <div class="icon-badge" style="background: {{ $exp->gradient }};">
                                        <span>{{ $exp->icon }}</span>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <div class="content-header">
                                        <span class="category-badge" style="background: {{ $exp->gradient }};">{{ $exp->category }}</span>
                                        <span class="year-badge">{{ $exp->year }}</span>
                                    </div>
                                    <h3 class="exp-title">{{ $exp->title }}</h3>
                                    <div class="exp-meta">
                                        <span class="organization">📍 {{ $exp->organization }}</span>
                                    </div>
                                    <p class="exp-description">{{ $exp->description }}</p>
                                    <div class="card-footer">
                                        <div class="footer-line"></div>
                                    </div>
                                </div>
                                <div class="hover-overlay">
                                    <div class="overlay-content">
                                        <p class="overlay-text">View Details</p>
                                        <span class="overlay-arrow">→</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="experience-footer">
                        <p>Dan masih banyak momen berharga dan pengalaman menarik yang terus berkembang! 🚀</p>
                    </div>
                </div>
            </section>

            <!-- Skills -->
            <section id="skills" class="skills">
                <div class="skills-container">
                    <h2 class="section-title">Skills &amp; Technologies</h2>

                    <div class="skills-grid">
                        @foreach ($skillCategories as $catIndex => $category)
                            <div class="skill-category" style="animation-delay: {{ $catIndex * 0.1 }}s;">
                                <h3>{{ $category['category'] }}</h3>
                                <div class="skill-items">
                                    @foreach ($category['items'] as $itemIndex => $skill)
                                        <div class="skill-item">
                                            <div class="skill-header">
                                                <span class="skill-name">{{ $skill->name }}</span>
                                                <span class="skill-level">{{ $skill->level }}%</span>
                                            </div>
                                            <div class="skill-bar">
                                                <div class="skill-progress" style="--level: {{ $skill->level }}%; animation-delay: {{ $itemIndex * 0.1 }}s;"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="skills-footer">
                        <p>Jujur di level kemampuan saat ini dan terus bertahap mengasah yang masih perlu ditingkatkan.</p>
                    </div>
                </div>
            </section>

            <!-- Contact -->
            <section id="contact" class="contact">
                <div class="contact-container">
                    <h2 class="section-title">Get In Touch</h2>

                    <div class="contact-content">
                        <div class="contact-info">
                            <h3>Let's Work Together</h3>
                            <p>Interested in collaborating or have a project in mind? Feel free to reach out to me through any of these channels!</p>

                            <div class="contact-methods">
                                <div class="contact-method">
                                    <span class="icon">📧</span>
                                    <div>
                                        <h4>Email</h4>
                                        <p>{{ $email }}</p>
                                    </div>
                                </div>

                                <div class="contact-method">
                                    <span class="icon">📱</span>
                                    <div>
                                        <h4>WhatsApp</h4>
                                        <p>{{ $whatsapp }}</p>
                                    </div>
                                </div>

                                <div class="contact-method">
                                    <span class="icon">📍</span>
                                    <div>
                                        <h4>Location</h4>
                                        <p>{{ $location }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="social-links">
                                <a href="{{ $linkedinUrl }}" class="social-link" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                                <a href="{{ $githubUrl }}" class="social-link" target="_blank" rel="noopener noreferrer">GitHub</a>
                                <a href="{{ $instagramUrl }}" class="social-link" target="_blank" rel="noopener noreferrer">Instagram</a>
                                <a href="{{ $whatsappUrl }}" class="social-link" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                            </div>
                        </div>

                        <form class="contact-form" id="contactForm">
                            <div class="form-group">
                                <input type="text" name="name" id="contactName" placeholder="Your Name" required>
                            </div>

                            <div class="form-group">
                                <input type="email" name="email" id="contactEmail" placeholder="Your Email" required>
                            </div>

                            <div class="form-group">
                                <textarea name="message" id="contactMessage" placeholder="Your Message" rows="6" required></textarea>
                            </div>

                            <button type="submit" class="submit-btn">Send Message</button>
                        </form>
                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="footer">
                <div class="footer-content">
                    <div class="footer-section">
                        <h3>{{ $profileName }}</h3>
                        <p>{{ $roleHeadline }}</p>
                    </div>

                    <div class="footer-section">
                        <h4>Quick Links</h4>
                        <ul>
                            <li><a href="#home">Home</a></li>
                            <li><a href="#about">About</a></li>
                            <li><a href="#projects">Projects</a></li>
                            <li><a href="#experience">Experience</a></li>
                            <li><a href="#skills">Skills</a></li>
                            <li><a href="#contact">Contact</a></li>
                        </ul>
                    </div>

                    <div class="footer-section">
                        <h4>Connect</h4>
                        <div class="footer-social">
                            <a href="{{ $linkedinUrl }}" class="footer-social-link" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                            <a href="{{ $githubUrl }}" class="footer-social-link" target="_blank" rel="noopener noreferrer">GitHub</a>
                            <a href="{{ $instagramUrl }}" class="footer-social-link" target="_blank" rel="noopener noreferrer">Instagram</a>
                        </div>
                    </div>
                </div>

                <div class="footer-divider"></div>

                <div class="footer-bottom">
                    <p>&copy; {{ date('Y') }} {{ $profileName }}. All rights reserved.</p>
                    <p>Designed &amp; Built with ❤️ using Laravel &amp; Figma</p>
                </div>
            </footer>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const particlesContainer = document.querySelector('.particles');
            if (particlesContainer) {
                for (let i = 0; i < 50; i++) {
                    const particle = document.createElement('div');
                    particle.className = 'particle';
                    const size = Math.random() * 50 + 20 + 'px';
                    particle.style.width = size;
                    particle.style.height = size;
                    particle.style.left = Math.random() * 100 + '%';
                    particle.style.top = Math.random() * 100 + '%';
                    particle.style.animationDelay = Math.random() * 6 + 's';
                    particle.style.animationDuration = Math.random() * 10 + 8 + 's';
                    particlesContainer.appendChild(particle);
                }
            }

            const loadingParticlesContainer = document.getElementById('loadingParticles');
            if (loadingParticlesContainer) {
                for (let i = 0; i < 30; i++) {
                    const p = document.createElement('div');
                    p.className = 'loading-particle';
                    p.style.setProperty('--delay', (i * 0.1) + 's');
                    p.style.setProperty('--duration', (3 + (i % 2)) + 's');
                    p.style.left = Math.random() * 100 + '%';
                    loadingParticlesContainer.appendChild(p);
                }
            }

            const loadingScreen = document.getElementById('loadingScreen');
            const glitchTextEl = document.getElementById('loadingGlitchText');
            const progressBarEl = document.getElementById('loadingProgressBar');
            const progressTextEl = document.getElementById('loadingProgressText');

            const loadingTexts = [
                'Initializing Portfolio',
                'Loading Awesome Content',
                'Crafting Experience',
                'Building Magic',
                'Preparing Design',
                'Optimizing Performance',
                'Almost Ready...'
            ];

            let currentTextIndex = 0;
            let displayText = '';
            let isDeleting = false;
            let progress = 0;
            let finished = false;

            function updateGlitchText(text) {
                if (glitchTextEl) {
                    glitchTextEl.textContent = text;
                    glitchTextEl.setAttribute('data-text', text);
                }
            }

            function typeStep() {
                if (finished) return;
                const currentText = loadingTexts[currentTextIndex];

                if (!isDeleting && displayText !== currentText) {
                    displayText = currentText.slice(0, displayText.length + 1);
                    updateGlitchText(displayText);
                    setTimeout(typeStep, 100);
                } else if (isDeleting && displayText !== '') {
                    displayText = displayText.slice(0, -1);
                    updateGlitchText(displayText);
                    setTimeout(typeStep, 50);
                } else if (!isDeleting && displayText === currentText && currentTextIndex < loadingTexts.length - 1) {
                    setTimeout(function () {
                        isDeleting = true;
                        typeStep();
                    }, 1500);
                } else if (isDeleting && displayText === '') {
                    isDeleting = false;
                    currentTextIndex = (currentTextIndex + 1) % loadingTexts.length;
                    setTimeout(typeStep, 100);
                }
            }

            typeStep();

            const progressTimer = setInterval(function () {
                if (finished) {
                    clearInterval(progressTimer);
                    return;
                }
                if (progress < 90) {
                    progress = Math.min(90, progress + Math.random() * 20);
                    if (progressBarEl) progressBarEl.style.width = progress + '%';
                    if (progressTextEl) progressTextEl.textContent = Math.round(progress) + '%';
                }
            }, 300);

            setTimeout(function () {
                finished = true;
                clearInterval(progressTimer);
                if (progressBarEl) progressBarEl.style.width = '100%';
                if (progressTextEl) progressTextEl.textContent = '100%';

                setTimeout(function () {
                    if (loadingScreen) {
                        loadingScreen.classList.add('is-hidden');
                    }
                }, 500);
            }, 5000);

            const counters = document.querySelectorAll('.stat-counter');
            const animateCounter = function (el) {
                const target = parseInt(el.getAttribute('data-target'), 10) || 0;
                let current = 0;
                const step = Math.max(1, Math.ceil(target / 25));
                const timer = setInterval(function () {
                    current += step;
                    if (current >= target) {
                        el.textContent = target + '+';
                        clearInterval(timer);
                    } else {
                        el.textContent = current + '+';
                    }
                }, 40);
            };

            if ('IntersectionObserver' in window && counters.length > 0) {
                const observer = new IntersectionObserver(function (entries, obs) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            animateCounter(entry.target);
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.4 });

                counters.forEach(function (counter) {
                    observer.observe(counter);
                });
            }

            const hamburgerBtn = document.getElementById('hamburgerBtn');
            const navMenu = document.getElementById('navMenu');
            const navLinks = document.querySelectorAll('.nav-link');

            if (hamburgerBtn && navMenu) {
                hamburgerBtn.addEventListener('click', function () {
                    hamburgerBtn.classList.toggle('active');
                    navMenu.classList.toggle('active');
                });

                navLinks.forEach(function (link) {
                    link.addEventListener('click', function () {
                        hamburgerBtn.classList.remove('active');
                        navMenu.classList.remove('active');
                    });
                });
            }

            // Akses rahasia tersembunyi: klik logo 5x cepat atau tekan Ctrl + Shift + K
            const secretEntryUrl = @json(url('/' . trim(env('ADMIN_SECRET_PATH', 'kunci-rasyid-2026'), '/')));
            const secretLogoTrigger = document.getElementById('secretLogoTrigger');
            let logoTapCount = 0;
            let logoTapTimer = null;

            if (secretLogoTrigger) {
                secretLogoTrigger.addEventListener('click', function () {
                    logoTapCount += 1;
                    clearTimeout(logoTapTimer);
                    if (logoTapCount >= 5) {
                        logoTapCount = 0;
                        window.location.href = secretEntryUrl;
                        return;
                    }
                    logoTapTimer = setTimeout(function () {
                        logoTapCount = 0;
                    }, 1200);
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.ctrlKey && e.shiftKey && (e.key === 'K' || e.key === 'k')) {
                    e.preventDefault();
                    window.location.href = secretEntryUrl;
                }
            });

            const contactForm = document.getElementById('contactForm');
            if (contactForm) {
                contactForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const formData = {
                        name: document.getElementById('contactName').value,
                        email: document.getElementById('contactEmail').value,
                        message: document.getElementById('contactMessage').value
                    };
                    console.log('Form submitted:', formData);
                    contactForm.reset();
                    alert('Thank you for your message! I will get back to you soon.');
                });
            }
        });
    </script>
</body>
</html>