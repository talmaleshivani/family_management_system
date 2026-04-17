document.addEventListener("DOMContentLoaded", function () {

    const table = document.getElementById("familyTable");

    loadFamilies();

    function loadFamilies() {

        // 🔄 Show loader
        table.innerHTML = `
            <tr>
                <td colspan="7">Loading...</td>
            </tr>
        `;

        fetch("/families", {
            method: "GET",
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest' // ✅ FIX JSON ERROR
            }
        })
        .then(async res => {

            // ❗ Handle non-JSON (IMPORTANT DEBUG)
            if (!res.ok) {
                let text = await res.text();
                console.error("Server Error:", text);
                throw new Error("Server returned error");
            }

            return res.json();
        })
        .then(response => {

            let families = response.data;
            let html = '';

            // ❌ No data
            if (!families || families.length === 0) {
                html = `
                    <tr>
                        <td colspan="7" class="text-center">No Data Found</td>
                    </tr>
                `;
            }

            // ✅ Loop data
            families.forEach(family => {

                // 🧩 Hobbies
                let hobbies = 'N/A';

                if (family.hobbies && family.hobbies.length > 0) {
                    hobbies = family.hobbies
                        .map(h => h.hobby_name)
                        .join(', ');
                }

                html += `
                <tr>
                    <td>${family.id}</td>

                    <td class="text-start">
                        <strong>${family.name} ${family.surname}</strong>
                    </td>

                    <td>${family.mobile ?? '-'}</td>
                    <td>${family.city ?? '-'}</td>

                    <!-- MEMBERS COUNT -->
                    <td>
                        <span class="badge bg-primary">
                            👨‍👩‍👧 ${family.members_count}
                        </span>
                    </td>

                    <!-- ACTION -->
                    <td>
                        <a href="/details/${family.id}" class="btn btn-sm btn-info">
                            View
                        </a>
                    </td>
                </tr>
                `;
            });

            table.innerHTML = html;

        })
        .catch(err => {

            console.error("Fetch Error:", err);

            table.innerHTML = `
                <tr>
                    <td colspan="7" class="text-danger text-center">
                        Error loading data
                    </td>
                </tr>
            `;
        });
    }

});