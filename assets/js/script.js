const form = document.getElementById("studentForm");

const panels = [
    ...document.querySelectorAll(".form-panel")
];

const steps = [
    ...document.querySelectorAll(".side-step")
];

const nextBtn = document.getElementById("nextBtn");
const prevBtn = document.getElementById("prevBtn");
const submitBtn = document.getElementById("submitBtn");

const progressBar = document.getElementById("progressBar");
const stepText = document.getElementById("stepText");
const progressPercent = document.getElementById("progressPercent");

let currentStep = 0;


// SHOW FORM STEP

function showStep(index) {

    currentStep = index;

    panels.forEach((panel, i) => {

        panel.classList.toggle(
            "active-panel",
            i === index
        );

    });

    steps.forEach((step, i) => {

        step.classList.toggle(
            "active",
            i === index
        );

        step.classList.toggle(
            "completed",
            i < index
        );

    });


    prevBtn.disabled = index === 0;

    nextBtn.hidden = index === panels.length - 1;

    submitBtn.hidden = index !== panels.length - 1;


    const percent = Math.round(
        ((index + 1) / panels.length) * 100
    );

    progressBar.style.width = percent + "%";

    stepText.textContent =
        `Step ${index + 1} of ${panels.length}`;

    progressPercent.textContent = percent + "%";

}


// VALIDATE CURRENT STEP

function validateCurrentPanel() {

    const fields = [
        ...panels[currentStep].querySelectorAll(
            "input, select, textarea"
        )
    ];

    for (const field of fields) {

        if (!field.checkValidity()) {

            field.reportValidity();

            field.focus();

            return false;

        }

    }


    // PASSWORD MATCHING

    if (currentStep === 5) {

        const password =
            document.getElementById("password");

        const confirm =
            document.getElementById("confirmPassword");

        if (password.value !== confirm.value) {

            confirm.setCustomValidity(
                "Passwords do not match."
            );

            confirm.reportValidity();

            return false;

        }

        confirm.setCustomValidity("");

    }

    return true;

}


// NEXT BUTTON

nextBtn.addEventListener("click", function () {

    if (validateCurrentPanel()) {

        if (currentStep < panels.length - 1) {

            showStep(currentStep + 1);

            document
                .getElementById("registration")
                .scrollIntoView({
                    behavior: "smooth"
                });

        }

    }

});


// PREVIOUS BUTTON

prevBtn.addEventListener("click", function () {

    if (currentStep > 0) {

        showStep(currentStep - 1);

        document
            .getElementById("registration")
            .scrollIntoView({
                behavior: "smooth"
            });

    }

});

// SIDEBAR NAVIGATION

steps.forEach((step, index) => {

    step.style.cursor = "pointer";

    step.addEventListener("click", function () {

        showStep(index);

        document
            .getElementById("registration")
            .scrollIntoView({
                behavior: "smooth"
            });

    });

});


// SAME ADDRESS CHECKBOX

const sameAddress =
    document.getElementById("sameAddress");

sameAddress.addEventListener("change", function () {

    if (this.checked) {

        form.elements.permanent_address.value =
            form.elements.current_address.value;

    }

});


form.elements.current_address.addEventListener(
    "input",
    function () {

        if (sameAddress.checked) {

            form.elements.permanent_address.value =
                this.value;

        }

    }
);


// PASSWORD CONFIRMATION

const password =
    document.getElementById("password");

const confirmPassword =
    document.getElementById("confirmPassword");

confirmPassword.addEventListener("input", function () {

    if (this.value !== password.value) {

        this.setCustomValidity(
            "Passwords do not match."
        );

    } else {

        this.setCustomValidity("");

    }

});


// FILE NAME DISPLAY

document.querySelectorAll(
    '.upload-box input[type="file"]'
).forEach(input => {

    input.addEventListener("change", function () {

        const label = this.closest(".upload-box");

        const small = label.querySelector("small");

        if (this.files.length > 0) {

            small.textContent =
                this.files[0].name;

        }

    });

});


// RESET FORM

form.addEventListener("reset", function () {

    setTimeout(function () {

        showStep(0);

        document
            .querySelectorAll(".upload-box small")
            .forEach((element, index) => {

                element.textContent =
                    index === 0
                    ? "PDF, JPG or PNG · Required"
                    : "PDF, JPG or PNG · Required";

            });

    }, 0);

});


// HAMBURGER MENU

const menuToggle = document.getElementById("menuToggle");
const navMenu = document.getElementById("navMenu");

if (menuToggle && navMenu) {

    menuToggle.addEventListener("click", function () {

        navMenu.classList.toggle("active");

        const isOpen = navMenu.classList.contains("active");

        menuToggle.textContent = isOpen ? "✕" : "☰";

        menuToggle.setAttribute("aria-expanded", isOpen);

        menuToggle.setAttribute(
            "aria-label",
            isOpen ? "Close navigation menu" : "Open navigation menu"
        );

    });

    navMenu.querySelectorAll("a").forEach(function (link) {

        link.addEventListener("click", function () {

            navMenu.classList.remove("active");
            menuToggle.textContent = "☰";
            menuToggle.setAttribute("aria-expanded", "false");
            menuToggle.setAttribute("aria-label", "Open navigation menu");

        });

    });

}



// INITIAL STEP

showStep(0);
console.log("Student Registration JS Loaded");
console.log("Sidebar Steps:", steps.length);
console.log("Form Panels:", panels.length);
