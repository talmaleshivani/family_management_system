@extends('layouts.default')

@section('title', 'Family Details')

@section('content')

<div class="container mt-4">
    <div id="familyDetails"></div>
</div>

<script>

let id = "{{ request()->route('id') }}";

fetch(`/details/${id}`, {
    headers: {
        'Accept': 'application/json'
    }
})
.then(async res => {

    // ❗ Handle non-JSON response
    if (!res.ok) {
        let text = await res.text();
        console.error("Server Error:", text);
        throw new Error("Server returned error");
    }

    return res.json();
})
.then(family => {

    let photo = family.photo 
        ? `/uploads/family_head/${family.photo}` 
        : `/default.png`;

    // ✅ Hobbies
    let hobbiesHtml = '';
    if (family.hobbies && family.hobbies.length > 0) {
        family.hobbies.forEach(h => {
            hobbiesHtml += `<li>${h.hobby_name}</li>`;
        });
    } else {
        hobbiesHtml = `<li>No hobbies</li>`;
    }

    // ✅ Members
    let membersHtml = '';
    if (family.members && family.members.length > 0) {

        family.members.forEach(m => {

            let memberPhoto = m.photo 
                ? `/uploads/family_member/${m.photo}` 
                : null;

            membersHtml += `
            <tr>
                <td>${memberPhoto ? `<img src="${memberPhoto}" width="50">` : 'N/A'}</td>
                <td>${m.name ?? '-'}</td>
                <td>${m.birthdate ?? '-'}</td>
                <td>${m.education ?? '-'}</td>
                <td>${m.marital_status ?? '-'}</td>
            </tr>
            `;
        });

    } else {
        membersHtml = `<tr><td colspan="5" class="text-center">No Members Found</td></tr>`;
    }

    // ✅ Final HTML
    let html = `
    <div class="card shadow-lg border-0">

        <!-- HEADER -->
    <div class="card-header text-white d-flex justify-content-between align-items-center"
        style="background: linear-gradient(135deg, #4e73df, #224abe);">
        
        <h4 class="mb-0">Family Details</h4>

    </div>

    <div class="card-body">

        <!-- FAMILY HEAD -->
        <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">

            <!-- LEFT DETAILS -->
            <div>
                <h3 class="fw-bold mb-2">${family.name} ${family.surname}</h3>
                <p class="mb-1"><strong>📞 Mobile:</strong> ${family.mobile ?? '-'}</p>
                <p class="mb-0"><strong>📍 Address:</strong> ${family.address ?? '-'} ${family.city ?? '-'} ${family.state ?? '-'}</p>
                <p class="mb-0"><strong>🎂 Birthdate:</strong> ${family.birthdate ?? '-'}</p>
                <p class="mb-1">
                    <strong>💍 Marital Status:</strong> ${family.marital_status ?? '-'}
                </p>
                     <p class="mb-0"><strong>🎂 Wedding Date:</strong> ${family.wedding_date ?? '-'}</p>

                <p class="mb-0"><strong>👨‍👩‍👧‍👦 Members:</strong> ${family.members ? family.members.length : 0}</p>
            </div>

            <!-- RIGHT PHOTO -->
            <div>
                <img src="${photo}" width="120" height="120"
                    class="rounded-circle border shadow-sm"
                    style="object-fit: cover;">
            </div>

        </div>

        <!-- HOBBIES -->
        <div class="mb-4">
            <h5 class="fw-semibold mb-3">🎯 Hobbies</h5>
            <div>
                ${
                    family.hobbies && family.hobbies.length > 0
                    ? family.hobbies.map(h => 
                        `<span class="badge bg-primary me-2 mb-2 p-2">${h.hobby_name}</span>`
                      ).join('')
                    : `<span class="text-muted">No hobbies added</span>`
                }
            </div>
        </div>

        <!-- MEMBERS -->
        <div>
            <h5 class="fw-semibold mb-3">👨‍👩‍👧‍👦 Family Members</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>DOB</th>
                            <th>Education</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${
                            family.members && family.members.length > 0
                            ? family.members.map(m => {
                                let memberPhoto = m.photo 
                                    ? `/uploads/family_member/${m.photo}` 
                                    : null;

                                return `
                                <tr>
                                    <td>
                                        ${
                                            memberPhoto
                                            ? `<img src="${memberPhoto}" width="50" height="50" class="rounded-circle border">`
                                            : `<span class="text-muted">N/A</span>`
                                        }
                                    </td>
                                    <td class="fw-semibold">${m.name ?? '-'}</td>
                                    <td>${m.birthdate ?? '-'}</td>
                                    <td>${m.education ?? '-'}</td>
                                    <td>
                                        ${
                                            m.marital_status === 'married'
                                            ? `<span class="badge bg-success">Married</span>`
                                            : `<span class="badge bg-secondary">Unmarried</span>`
                                        }
                                    </td>
                                </tr>
                                `;
                            }).join('')
                            : `<tr><td colspan="5" class="text-muted">No Members Found</td></tr>`
                        }
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
`;

    let container = document.getElementById("familyDetails");

    if (container) {
        container.innerHTML = html;
    } else {
        console.error("Element #familyDetails not found");
    }

})
.catch(err => {
    console.error("Error:", err);
});

</script>

@endsection


