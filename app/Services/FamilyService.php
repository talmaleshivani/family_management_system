<?php

namespace App\Services;

use App\Models\FamilyHead;
use App\Models\FamilyMember;
use App\Models\Hobby;
use App\Traits\FileUploadTrait;

class FamilyService
{
    use FileUploadTrait;

    public function store($request)
    {
        // ================= 1️⃣ CREATE FAMILY HEAD =================
        $family = FamilyHead::create([
            'name' => $request->name,
            'surname' => $request->surname,
            'birthdate' => $request->birthdate,
            'mobile' => $request->mobile,
            'address' => $request->address,
            'state' => $request->state,
            'city' => $request->city,
            'pincode' => $request->pincode,
            'marital_status' => $request->marital_status,
            'wedding_date' => $request->wedding_date,
        ]);

        // ================= 2️⃣ UPLOAD FAMILY HEAD PHOTO =================
        if ($request->hasFile('photo')) {

            $fileName = $this->uploadFile(
                $request->file('photo'),
                env('UPLOAD_FAMILY_HEAD'), // folder
                $family->id                // file name = ID
            );

            // store only filename (e.g. 1.jpg)
            $family->update([
                'photo' => $fileName
            ]);
        }

        // ================= 3️⃣ SAVE HOBBIES =================
        if (!empty($request->hobbies)) {

            foreach ($request->hobbies as $hobby) {

                if (!isset($hobby) || trim($hobby) === '') {
                    continue;
                }

                Hobby::create([
                    'family_head_id' => $family->id,
                    'hobby_name' => trim($hobby)
                ]);
            }
        }

        // ================= 4️⃣ SAVE FAMILY MEMBERS =================
        if (!empty($request->members)) {

            foreach ($request->members as $member) {

                // Create member first
                $memberData = FamilyMember::create([
                    'family_head_id' => $family->id,
                    'name' => $member['name'],
                    'birthdate' => $member['birthdate'],
                    'marital_status' => $member['marital_status'],
                    'wedding_date' => $member['wedding_date'] ?? null,
                    'education' => $member['education'],
                ]);

                // Upload member photo
                if (isset($member['photo']) && $member['photo']) {

                    $fileName = $this->uploadFile(
                        $member['photo'],
                        env('UPLOAD_FAMILY_MEMBER'),
                        $memberData->id
                    );

                    $memberData->update([
                        'photo' => $fileName
                    ]);
                }
            }
        }

        return $family;
    }
}
