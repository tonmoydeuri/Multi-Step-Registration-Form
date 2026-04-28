const steps = Array.from(document.querySelectorAll(".form-step"));
const nextBtns = document.querySelectorAll(".next-btn");
const prevBtns = document.querySelectorAll(".prev-btn");
const progressBar = document.getElementById("progressBar");

nextBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
        const currentStep = document.querySelector(".form-step.active");
        const inputs = currentStep.querySelectorAll("input, select");
        
        let isValid = true;
        inputs.forEach(input => {
            if (!input.checkValidity()) {
                input.reportValidity();
                isValid = false;
            }
        });

        // Specific validation: Check if passwords match on the last step
        const pass = currentStep.querySelector('input[name="password"]');
        const confirmPass = currentStep.querySelector('input[name="confirm_password"]');
        if (pass && confirmPass && pass.value !== confirmPass.value) {
            confirmPass.setCustomValidity("Passwords do not match");
            confirmPass.reportValidity();
            isValid = false;
        } else if (confirmPass) {
            confirmPass.setCustomValidity("");
        }

        if (isValid) {
            changeStep(1);
        }
    });
});

prevBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
        changeStep(-1);
    });
});

function changeStep(direction) {
    const activeStep = document.querySelector(".form-step.active");
    let index = steps.indexOf(activeStep);
    
    steps[index].classList.remove("active");
    index += direction;
    steps[index].classList.add("active");

    // Update Progress Bar: (Current Step Number / Total Steps) * 100
    const progress = ((index + 1) / steps.length) * 100;
    progressBar.style.width = `${progress}%`;
}