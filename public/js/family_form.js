document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("familyForm");
    if (!form) return;

    const storeUrl = document.querySelector('meta[name="store-url"]')?.content;
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]',
    )?.content;

    // ================= AGE =================
    document
        .getElementById("birthdate")
        ?.addEventListener("change", function () {
            let dob = new Date(this.value);
            let age = new Date().getFullYear() - dob.getFullYear();

            if (age < 21) {
                document.getElementById("ageError").innerText =
                    "Age must be above 21";
                this.value = "";
            } else {
                document.getElementById("ageError").innerText = "";
            }
        });

    // ================= MARITAL =================
    document
        .getElementById("marital_status")
        ?.addEventListener("change", function () {
            document
                .getElementById("weddingDiv")
                .classList.toggle("d-none", this.value !== "married");
        });

    // ================= ADD HOBBY =================
    window.addHobby = function () {
        let html = `
        <div class="d-flex mb-2">
            <input type="text" name="hobbies[]" class="form-control me-2">
            <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.remove()">X</button>
        </div>`;
        document
            .getElementById("hobbyContainer")
            .insertAdjacentHTML("beforeend", html);
    };

    // ================= STATE → CITY =================
    document.getElementById("state")?.addEventListener("change", function () {
        let selectedState = this.value;
        let cityDropdown = document.getElementById("city");

        Array.from(cityDropdown.options).forEach((option) => {
            if (!option.value) return; // skip default

            if (option.getAttribute("data-state") === selectedState) {
                option.style.display = "block";
            } else {
                option.style.display = "none";
            }
        });

        cityDropdown.value = "";
    });

    // ================= ADD MEMBER =================
    let memberIndex = 0;

    window.addMember = function () {
        let html = `
        <div class="border p-3 mb-3 rounded bg-light">
            <div class="row">

                <div class="col-md-6 mb-2">
                    <input name="members[${memberIndex}][name]" class="form-control" placeholder="Name">
                </div>

                <div class="col-md-6 mb-2">
                    <input type="date" name="members[${memberIndex}][birthdate]" class="form-control">
                </div>

                <div class="col-md-6 mb-2">
                    <select name="members[${memberIndex}][marital_status]" class="form-control memberStatus">
                        <option value="unmarried">Unmarried</option>
                        <option value="married">Married</option>
                    </select>
                </div>

                <div class="col-md-6 mb-2 wedding-date d-none">
                    <input type="date" name="members[${memberIndex}][wedding_date]" class="form-control">
                </div>

                <div class="col-md-6 mb-2">
                    <input name="members[${memberIndex}][education]" class="form-control" placeholder="Education">
                </div>

                <div class="col-md-6 mb-2">
                    <input type="file" name="members[${memberIndex}][photo]" class="form-control">
                </div>

                <div class="col-md-1 mb-2">
                    <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.border').remove()">X</button>
                </div>

            </div>
        </div>`;

        document
            .getElementById("membersContainer")
            .insertAdjacentHTML("beforeend", html);
        memberIndex++;
    };

    // ================= MEMBER MARITAL =================
    document.addEventListener("change", function (e) {
        if (e.target.classList.contains("memberStatus")) {
            let row = e.target.closest(".row");
            let wedding = row.querySelector(".wedding-date");

            wedding.classList.toggle("d-none", e.target.value !== "married");
        }
    });

    // ================= VALIDATION =================
    function showError(input, message) {
        let error = document.createElement("small");
        error.classList.add("text-danger", "error-text");
        error.innerText = message;

        input.closest(".col-md-6, .col-md-12, .mb-2")?.appendChild(error);
    }

    function validateForm() {
        let valid = true;
        document.querySelectorAll(".error-text").forEach(el => el.remove());

        let name = document.querySelector('[name="name"]');
        if (!name.value.trim()) {
            showError(name, "Name required");
            valid = false;
        }

        let mobile = document.querySelector('[name="mobile"]');
        if (!/^[0-9]{10}$/.test(mobile.value)) {
            showError(mobile, "Invalid mobile");
            valid = false;
        }

        return valid;
    }

    // ================= SUBMIT =================
    form.addEventListener("submit", function (e) {
        e.preventDefault();

        if (!validateForm()) return;

        let formData = new FormData(form);

        fetch(storeUrl, {
            method: "POST",
            body: formData,
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json"
            }
        })
        .then(async res => {

            let data = await res.json();

            if (!res.ok) {

                if (data.errors) {
                    Object.keys(data.errors).forEach(field => {

                        let input = document.querySelector(`[name="${field}"]`);

                        if (input) {
                            showError(input, data.errors[field][0]);
                        }
                    });
                }

                throw new Error("Validation failed");
            }

            return data;
        })
        .then(data => {

            Swal.fire({
                icon: "success",
                title: "Success",
                text: data.message
            });

            form.reset();
            document.getElementById("membersContainer").innerHTML = "";
        })
        .catch(err => console.log(err));
    });

});
