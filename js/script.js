/* =============================================
   JavaScript - Portfolio Interactivity
   Covers: DOM manipulation, Event listeners,
           Form validation, Typewriter effect
   ============================================= */

// ===== Wait for DOM to fully load =====
document.addEventListener('DOMContentLoaded', function() {

    // -----------------------------------------------
    // 1. MOBILE NAVIGATION TOGGLE (Button Click Event)
    // Uses: getElementById, classList.toggle
    // -----------------------------------------------
    const hamburger = document.getElementById('hamburger-btn');
    const mainNav = document.getElementById('main-nav');

    if (hamburger && mainNav) {
        hamburger.addEventListener('click', function() {
            // Toggle 'active' class on both hamburger and nav
            hamburger.classList.toggle('active');
            mainNav.classList.toggle('active');
        });
    }

    // -----------------------------------------------
    // 2. HEADER SCROLL EFFECT
    // Uses: querySelector, addEventListener
    // -----------------------------------------------
    const header = document.querySelector('.site-header');

    window.addEventListener('scroll', function() {
        // Add 'scrolled' class when page is scrolled more than 50px
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

    // -----------------------------------------------
    // 3. TYPEWRITER EFFECT (DOM Manipulation)
    // Uses: getElementById, textContent
    // -----------------------------------------------
    const typewriterElement = document.getElementById('typewriter');

    if (typewriterElement) {
        // Array of roles to type out
        const roles = [
            'Web Developer',
            'Frontend Designer',
            'PHP Developer',
            'Student & Learner'
        ];
        let roleIndex = 0;    // Which role we're currently typing
        let charIndex = 0;    // Which character we're on
        let isDeleting = false; // Are we deleting or typing?
        let typingSpeed = 100;  // Milliseconds between each character

        function typeWriter() {
            const currentRole = roles[roleIndex];

            if (isDeleting) {
                // Remove one character at a time
                typewriterElement.textContent = currentRole.substring(0, charIndex - 1);
                charIndex--;
                typingSpeed = 50; // Delete faster
            } else {
                // Add one character at a time
                typewriterElement.textContent = currentRole.substring(0, charIndex + 1);
                charIndex++;
                typingSpeed = 100;
            }

            // If finished typing the word
            if (!isDeleting && charIndex === currentRole.length) {
                typingSpeed = 2000; // Pause at end of word
                isDeleting = true;
            }
            // If finished deleting the word
            else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                roleIndex = (roleIndex + 1) % roles.length; // Move to next role
                typingSpeed = 500; // Pause before typing next word
            }

            // Call this function again after a delay
            setTimeout(typeWriter, typingSpeed);
        }

        // Start the typewriter effect
        typeWriter();
    }

    // -----------------------------------------------
    // 4. SKILL BAR ANIMATION (Intersection Observer)
    // Uses: querySelectorAll, dataset, style
    // -----------------------------------------------
    const skillBars = document.querySelectorAll('.skill-progress');

    if (skillBars.length > 0) {
        // Create an Intersection Observer to watch when elements come into view
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    // When skill bar is visible, animate its width
                    const bar = entry.target;
                    const targetWidth = bar.getAttribute('data-width');
                    bar.style.width = targetWidth;
                    observer.unobserve(bar); // Stop observing once animated
                }
            });
        }, { threshold: 0.5 }); // Trigger when 50% visible

        // Observe each skill bar
        skillBars.forEach(function(bar) {
            observer.observe(bar);
        });
    }

    // -----------------------------------------------
    // 5. PROJECT FILTER (Click Event + DOM Manipulation)
    // Uses: querySelectorAll, addEventListener, dataset
    // -----------------------------------------------
    const filterButtons = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card[data-category]');

    filterButtons.forEach(function(btn) {
        btn.addEventListener('click', function() {
            // Remove 'active' from all buttons
            filterButtons.forEach(function(b) { b.classList.remove('active'); });
            // Add 'active' to clicked button
            btn.classList.add('active');

            const filter = btn.getAttribute('data-filter');

            // Show/hide projects based on filter
            projectCards.forEach(function(card) {
                if (filter === 'all' || card.getAttribute('data-category') === filter) {
                    card.style.display = 'block';
                    card.style.animation = 'fadeUp 0.5s forwards';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // -----------------------------------------------
    // 6. CONTACT FORM VALIDATION (Form Events)
    // Uses: getElementById, addEventListener, preventDefault
    // Validates: email format, password length
    // -----------------------------------------------
    const contactForm = document.getElementById('contact-form');

    if (contactForm) {
        contactForm.addEventListener('submit', function(event) {
            // Prevent the form from submitting immediately
            event.preventDefault();

            // Get form field values using getElementById
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            const message = document.getElementById('message');
            const agree = document.getElementById('agree');

            // Get error message elements
            const nameError = document.getElementById('name-error');
            const emailError = document.getElementById('email-error');
            const passwordError = document.getElementById('password-error');
            const messageError = document.getElementById('message-error');
            const agreeError = document.getElementById('agree-error');
            const formStatus = document.getElementById('form-status');

            let isValid = true; // Track if form is valid

            // Reset all error messages
            nameError.textContent = '';
            emailError.textContent = '';
            passwordError.textContent = '';
            messageError.textContent = '';
            agreeError.textContent = '';
            formStatus.className = 'form-status';
            formStatus.style.display = 'none';

            // Remove previous validation classes
            [name, email, password, message].forEach(function(field) {
                field.classList.remove('error', 'success');
            });

            // ----- Validate Name -----
            if (name.value.trim() === '') {
                nameError.textContent = 'Please enter your name';
                name.classList.add('error');
                isValid = false;
            } else if (name.value.trim().length < 2) {
                nameError.textContent = 'Name must be at least 2 characters';
                name.classList.add('error');
                isValid = false;
            } else {
                name.classList.add('success');
            }

            // ----- Validate Email -----
            // Using a regular expression (regex) to check email format
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email.value.trim() === '') {
                emailError.textContent = 'Please enter your email';
                email.classList.add('error');
                isValid = false;
            } else if (!emailRegex.test(email.value)) {
                emailError.textContent = 'Please enter a valid email (e.g., name@example.com)';
                email.classList.add('error');
                isValid = false;
            } else {
                email.classList.add('success');
            }

            // ----- Validate Password (minimum 8 characters) -----
            if (password.value === '') {
                passwordError.textContent = 'Please enter a password';
                password.classList.add('error');
                isValid = false;
            } else if (password.value.length < 8) {
                passwordError.textContent = 'Password must be at least 8 characters long';
                password.classList.add('error');
                isValid = false;
            } else {
                password.classList.add('success');
            }

            // ----- Validate Message -----
            if (message.value.trim() === '') {
                messageError.textContent = 'Please enter a message';
                message.classList.add('error');
                isValid = false;
            } else {
                message.classList.add('success');
            }

            // ----- Validate Checkbox -----
            if (!agree.checked) {
                agreeError.textContent = 'You must agree to be contacted';
                isValid = false;
            }

            // ----- If all validations pass -----
            if (isValid) {
                formStatus.textContent = '✅ Form validated successfully! Submitting...';
                formStatus.className = 'form-status success';
                formStatus.style.display = 'block';

                // In a real scenario, the form would submit to PHP.
                // For GitHub Pages (static hosting), we show a success message.
                // Uncomment below line to actually submit to PHP on XAMPP:
                // contactForm.submit();

                // For demo: show success and reset after 3 seconds
                setTimeout(function() {
                    // contactForm.submit(); // Uncomment for PHP submission
                    formStatus.textContent = '✅ Message sent successfully!';
                }, 1500);
            } else {
                formStatus.textContent = '❌ Please fix the errors above and try again.';
                formStatus.className = 'form-status error';
                formStatus.style.display = 'block';
            }
        });

        // Real-time validation feedback on input fields
        const fields = ['name', 'email', 'password', 'message'];
        fields.forEach(function(fieldId) {
            const field = document.getElementById(fieldId);
            if (field) {
                field.addEventListener('input', function() {
                    field.classList.remove('error');
                    const errorEl = document.getElementById(fieldId + '-error');
                    if (errorEl) errorEl.textContent = '';
                });
            }
        });
    }

    // -----------------------------------------------
    // 7. SMOOTH SCROLL FOR ANCHOR LINKS
    // -----------------------------------------------
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

}); // End DOMContentLoaded
