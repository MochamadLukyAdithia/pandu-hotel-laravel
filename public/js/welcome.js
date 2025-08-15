document.addEventListener("DOMContentLoaded", () => {
    const featureCards = document.querySelectorAll(".feature-card");
    const roomCards = document.querySelectorAll(".room-card");

    const observerOptions = {
        root: null,
        rootMargin: "0px",
        threshold: 0.1,
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const card = entry.target;
                const delay = card.dataset.animationDelay;
                card.style.animationDelay = delay;
                card.classList.remove("animate-hidden");
                card.classList.add("animate-slide-in");
                observer.unobserve(card);
            }
        });
    }, observerOptions);

    featureCards.forEach((card) => {
        card.classList.add("animate-hidden");
        observer.observe(card);
    });

    roomCards.forEach((card) => {
        card.classList.add("animate-hidden");
        observer.observe(card);
    });
});

function showDropdown(type) {
    const dropdown = document.getElementById(`${type}-dropdown`);
    const arrow = document.getElementById(`${type}-arrow`);
    dropdown.classList.add("dropdown-active");
    arrow.style.transform = "rotate(180deg)";
}

function hideDropdown(type) {
    const dropdown = document.getElementById(`${type}-dropdown`);
    const arrow = document.getElementById(`${type}-arrow`);
    dropdown.classList.remove("dropdown-active");
    arrow.style.transform = "rotate(0deg)";
}

function handleScrollAnimations() {
    const elements = document.querySelectorAll(
        ".animate-slide-up, .animate-scale-in, .animate-slide-left"
    );
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = "running";
                }
            });
        },
        {
            threshold: 0.1,
        }
    );

    elements.forEach((el) => {
        observer.observe(el);
    });
}
document.addEventListener("DOMContentLoaded", () => {
    const featureCards = document.querySelectorAll(".feature-card");

    const observerOptions = {
        root: null,
        rootMargin: "0px",
        threshold: 0.1,
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const card = entry.target;
                const delay = card.dataset.animationDelay;
                card.style.animationDelay = delay;
                card.classList.remove("animate-hidden");
                card.classList.add("animate-slide-in");
                observer.unobserve(card);
            }
        });
    }, observerOptions);

    featureCards.forEach((card) => {
        card.classList.add("animate-hidden");
        observer.observe(card);
    });
});

function animateCounters() {
    const counters = document.querySelectorAll(".stats-counter");
    counters.forEach((counter) => {
        const target = parseInt(counter.textContent.replace(/[^\d]/g, ""));
        const increment = target / 200;
        let current = 0;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                counter.textContent = counter.textContent.replace(
                    /\d+/,
                    target
                );
                clearInterval(timer);
            } else {
                counter.textContent = counter.textContent.replace(
                    /\d+/,
                    Math.floor(current)
                );
            }
        }, 10);
    });
}

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: "smooth",
    });
}

function handleParallax() {
    const parallaxElements = document.querySelectorAll(".parallax");
    window.addEventListener("scroll", () => {
        const scrolled = window.pageYOffset;
        parallaxElements.forEach((element) => {
            const rate = scrolled * -0.5;
            element.style.transform = `translateY(${rate}px)`;
        });
    });
}

document.addEventListener("DOMContentLoaded", function () {
    handleScrollAnimations();
    handleParallax();

    const statsSection = document
        .querySelector(".stats-counter")
        .closest("section");
    const statsObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounters();
                    statsObserver.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.3,
        }
    );

    if (statsSection) {
        statsObserver.observe(statsSection);
    }
});

document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute("href"));
        if (target) {
            target.scrollIntoView({
                behavior: "smooth",
            });
        }
    });
});
document.addEventListener("contextmenu", (e) => e.preventDefault());
document.addEventListener("keydown", (e) => {
    if (
        (e.ctrlKey && e.key === "s") ||
        (e.ctrlKey && e.key === "u") ||
        e.key === "F12"
    ) {
        e.preventDefault();
    }
});
