// ==========================================
// PHATCHARAPORN POMSAP PORTFOLIO
// JavaScript
// ==========================================


// ================================
// Mobile Menu
// ================================

const menu = document.querySelector(".menu");
const links = document.querySelector(".links");

if (menu && links) {
    menu.addEventListener("click", () => {

        const isOpen = links.classList.toggle("open");

        menu.setAttribute(
            "aria-expanded",
            isOpen
        );

    });
}


// ================================
// ปิดเมนูเมื่อกดลิงก์
// ================================

const navLinks =
    document.querySelectorAll(".links a");

navLinks.forEach((link) => {

    link.addEventListener("click", () => {

        links?.classList.remove("open");

        menu?.setAttribute(
            "aria-expanded",
            "false"
        );

    });

});


// ================================
// Scroll Reveal Animation
// ================================

const revealElements =
    document.querySelectorAll(".reveal");

const revealObserver =
    new IntersectionObserver(
        (entries) => {

            entries.forEach((entry) => {

                if (entry.isIntersecting) {

                    entry.target.classList.add(
                        "visible"
                    );

                    revealObserver.unobserve(
                        entry.target
                    );

                }

            });

        },
        {
            threshold: 0.12
        }
    );

revealElements.forEach((element) => {

    revealObserver.observe(element);

});


// ================================
// Active Navigation
// ================================

const sections =
    document.querySelectorAll("section[id]");

function updateActiveNavigation() {

    let currentSection = "home";

    sections.forEach((section) => {

        const sectionTop =
            section.getBoundingClientRect().top;

        if (sectionTop <= 150) {

            currentSection =
                section.getAttribute("id");

        }

    });

    navLinks.forEach((link) => {

        const target =
            link.getAttribute("href");

        link.classList.toggle(
            "active",
            target === `#${currentSection}`
        );

    });

}

window.addEventListener(
    "scroll",
    updateActiveNavigation,
    {
        passive: true
    }
);

updateActiveNavigation();


// ================================
// Smooth Scroll
// ================================

navLinks.forEach((link) => {

    link.addEventListener(
        "click",
        (event) => {

            const targetId =
                link.getAttribute("href");

            if (!targetId ||
                !targetId.startsWith("#")) {
                return;
            }

            const target =
                document.querySelector(targetId);

            if (target) {

                event.preventDefault();

                target.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });

            }

        }
    );

});


// ================================
// Work Card Animation
// ================================

const workCards =
    document.querySelectorAll(".card");

workCards.forEach((card) => {

    card.addEventListener(
        "mouseenter",
        () => {

            card.style.transform =
                "translateY(-6px)";

        }
    );

    card.addEventListener(
        "mouseleave",
        () => {

            card.style.transform =
                "translateY(0)";

        }
    );

});


// ================================
// Cursor Light Effect
// ================================

const cursorLight =
    document.querySelector(".cursor-light");

if (
    cursorLight &&
    window.matchMedia("(pointer: fine)").matches
) {

    window.addEventListener(
        "pointermove",
        (event) => {

            cursorLight.style.left =
                `${event.clientX}px`;

            cursorLight.style.top =
                `${event.clientY}px`;

        }
    );

} else if (cursorLight) {

    cursorLight.remove();

}


// ================================
// Prevent Broken Instagram Link
// ================================

const instagramLink =
    document.querySelector(
        'a[href*="instagram.com"]'
    );

if (instagramLink) {

    instagramLink.addEventListener(
        "click",
        () => {

            console.log(
                "Opening Instagram: phatchx"
            );

        }
    );

}