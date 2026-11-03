<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\FCMController;
use App\Http\Controllers\Helpers\DataController;
use App\Http\Controllers\Helpers\DataSharedController;
use App\Http\Controllers\Helpers\DropdownController;
use App\Models\User;
use App\Traits\MailService;
use App\Traits\Msg91;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class  UserDetailsController extends Controller
{
    use Msg91;
    use MailService;
    protected FCMController $fcmController;
    public function __construct(FCMController $fcmController)
    {
        $this->fcmController = $fcmController;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        // Retrieve user details by ID
        $user = DB::table('users')->where('id', $id)->first();
        $packageDetails = DataController::getUserPackageDetails($id);
        $receipt = $packageDetails['receipt'];

        if (!$receipt) {
            $receipt = DB::table('receipts')->where('user_id', $id)->orderByDesc('id')->first();
        }

        $userAndUserDetails = DataController::getUserDetails($id);
        if ($userAndUserDetails) {
            $userAndUserDetails->package = $packageDetails['package'] ?: ($receipt->package ?? '');
        }

        $locationData = DropdownController::getCombinedLocationData($userAndUserDetails);
        $dropdownData = DropdownController::getDropdownData(
            $userAndUserDetails->qualification ?? null,
            $userAndUserDetails->education ?? null,
            $userAndUserDetails->occupation_type ?? null,
            $userAndUserDetails->occupation ?? null,
            $userAndUserDetails->caste ?? null,
            $userAndUserDetails->sub_caste ?? null
        );

        $db = DataSharedController::getDatabases();

        $EnabledTables = DataSharedController::fetchEnabledTables();
        $notes = DB::table("notes")->where('user_id', $id)->get();

        return view('admin.user-details',
            array_merge([
                'db' => $db,
                'user' => $user,
                'userAndUserDetails' => $userAndUserDetails,
                'receipt' => $receipt,
                'locationData' => $locationData,
                'dropdownData' => $dropdownData,
                'notes' => $notes,
            ], $EnabledTables)
        );
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $userDetail = DB::table('user_details')->where('user_id', $id)->first();
        if (!$userDetail) {
            return redirect('admin/user-list')->with('error', 'User not found');
        }

        $section = $request->input('update_section');

        switch ($section) {
            case 'profile_image':
                $profileImage = $this->handleProfileImageUpload(
                    $request,
                    $userDetail->profile_image,
                    'Profile Image',
                    'profile_image'
                );

                if ($profileImage && $profileImage !== $userDetail->profile_image) {
                    DB::table('user_details')->where('user_id', $id)->update(['profile_image' => $profileImage]);
                    DB::table('users')->where('id', $id)->update(['photo' => $profileImage]);
                    return redirect()->route('user-details.show', $id)->with('success', 'Profile image updated successfully.');
                }

                return redirect()->route('user-details.show', $id)->with('error', 'Please select an image to upload.');

            case 'personal':
                $rules = [
                    'profile_for' => 'nullable',
                    'gender' => 'nullable',
                    'dob' => 'nullable',
                    'birth_country' => 'nullable',
                    'birth_state' => 'nullable',
                    'birth_city' => 'nullable',
                    'mother_tongue' => 'nullable',
                    'marital_status' => 'nullable',
                    'religion' => 'nullable',
                    'caste' => 'nullable',
                    'sub_caste' => 'nullable',
                    'height' => 'nullable',
                    'weight' => 'nullable',
                    'physical_status' => 'nullable',
                    'skin_tone' => 'nullable',
                    'body_type' => 'nullable',
                    'eating_habit' => 'nullable',
                    'drinking_habit' => 'nullable',
                    'smoking_habit' => 'nullable',
                    'profile_image' => 'nullable',
                    'profile_image_file' => 'nullable|image|max:10240',
                ];

                $request->validate($rules);

                $profileImage = $this->handleProfileImageUpload(
                    $request,
                    $userDetail->profile_image,
                    'Profile Image',
                    'profile_image_file',
                    'profile_image'
                );

                $formattedBirthTime = null;
                $hour = $request->input('hour') ?? $request->input('birth_hour');
                $minute = $request->input('minute') ?? $request->input('birth_minute') ?? '00';
                $ampm = $request->input('ampm') ?? $request->input('birth_ampm');

                if (!empty($hour) && !empty($ampm)) {
                    $formattedBirthTime = date('H:i:s', strtotime("{$hour}:{$minute} {$ampm}"));
                } elseif ($request->filled('birth_time')) {
                    $formattedBirthTime = date('H:i:s', strtotime($request->input('birth_time')));
                }

                $personalInfo = [
                    'profile_for' => $request->input('profile_for') ?? $userDetail->profile_for,
                    'gender' => $request->input('gender') ?? $userDetail->gender,
                    'dob' => $request->input('dob') ?? $userDetail->dob,
                    'birth_time' => $formattedBirthTime ?? $userDetail->birth_time,
                    'birth_country' => $request->input('birth_country') ?? $userDetail->birth_country,
                    'birth_state' => $request->input('birth_state') ?? $userDetail->birth_state,
                    'birth_city' => $request->input('birth_city') ?? $userDetail->birth_city,
                    'ethnicity' => $request->input('ethnicity') ?? $userDetail->ethnicity,
                    'nationality' => $request->input('nationality') ?? $userDetail->nationality,
                    'mother_tongue' => $request->input('mother_tongue') ?? $userDetail->mother_tongue,
                    'marital_status' => $request->input('marital_status') ?? $userDetail->marital_status,
                    'skin_tone' => $request->input('skin_tone') ?? $userDetail->skin_tone,
                    'height' => $request->input('height') ?? $userDetail->height,
                    'weight' => $request->input('weight') ?? $userDetail->weight,
                    'body_type' => $request->input('body_type') ?? $userDetail->body_type,
                    'physical_status' => $request->input('physical_status') ?? $userDetail->physical_status,
                    'eating_habit' => $request->input('eating_habit') ?? $userDetail->eating_habit,
                    'drinking_habit' => $request->input('drinking_habit') ?? $userDetail->drinking_habit,
                    'smoking_habit' => $request->input('smoking_habit') ?? $userDetail->smoking_habit,
                    'religion' => $request->input('religion') ?? $userDetail->religion,
                    'caste' => $request->input('caste') ?? $userDetail->caste,
                    'sub_caste' => $request->input('sub_caste') ?? $userDetail->sub_caste,
                    'profile_image' => $profileImage,
                ];

                DB::table('user_details')->where('user_id', $id)->update($personalInfo);
                if ($profileImage) {
                    DB::table('users')->where('id', $id)->update(['photo' => $profileImage]);
                }
                return redirect()->route('user-details.show', $id)->with('success', 'Personal Details updated successfully');

            case 'education':
                $request->validate([
                    'education' => 'required',
                    'employed_in' => 'required',
                    'occupation' => 'required',
                    'monthly_income' => 'required',
                ]);

                $educationData = $request->only([
                    'education', 'employed_in', 'occupation', 'monthly_income', 'work_country', 'visa_status'
                ]);

                if (is_array($educationData['education'] ?? null)) {
                    $educationData['education'] = implode(', ', array_filter($educationData['education']));
                }

                DB::table('user_details')->where('user_id', $id)->update($educationData);

                return redirect()->route('user-details.show', $id)->with('success', 'Education Details Updated Successfully');

            case 'family':
                $familyDetails = $request->only([
                    'father_name', 'father_profession', 'mother_name', 'mother_profession', 'family_type', 'family_status',
                    'family_values', 'no_of_brother', 'elder_brother', 'younger_brother',
                    'elder_married_brother', 'younger_married_brother',
                    'no_of_sister', 'elder_sister', 'younger_sister',
                    'elder_married_sister', 'younger_married_sister', 'property_info'
                ]);
                $familyDetails['property_details'] = DataController::formatPropertyDetails($request->input('property_details'));

                DB::table('user_details')->where('user_id', $id)->update($familyDetails);
                return redirect()->route('user-details.show', $id)->with('success', 'Family Details Updated Successfully');

            case 'horoscope':
                $request->validate([
                    'rashi' => 'required',
                    'nakshatra' => 'required',
                    'dosham' => 'required',
                    'horoscope_image' => 'nullable|string',
                ]);

                $horoscopeImage = $this->handleBase64Image(
                    $request->input('horoscope_image'),
                    $userDetail->horoscope_image,
                    'Horoscope Image'
                );

                $horoscopeDetails = $request->only([
                    'rashi', 'nakshatra', 'gothram', 'dosham'
                ]);
                $horoscopeDetails['horoscope_image'] = $horoscopeImage;

                DB::table('user_details')->where('user_id', $id)->update($horoscopeDetails);
                return redirect()->route('user-details.show', $id)->with('success', 'Horoscope Details Updated Successfully');

            case 'address':
                $request->validate([
                    'country' => 'required',
                    'state' => 'required',
                    'city' => 'required',
                    'pin_code' => 'required',
                    'address' => 'required',
                ]);

                DB::table('user_details')->where('user_id', $id)->update($request->only([
                    'country', 'state', 'city', 'address', 'pin_code'
                ]));
                return redirect()->route('user-details.show', $id)->with('success', 'Address Details Updated Successfully');

            case 'deactivate':
                DB::table('users')->where('id', $id)->update(['status' => $request->input('deactivated')]);
                return redirect()->route('user-details.show', $id)->with('success', 'Account Deactivated Successfully');

            case 'activate':
                DB::table('users')->where('id', $id)->update(['status' => $request->input('active')]);
                $user = DB::table('users')->where('id', $id)->first();
                /* Account activation through Mail  */
                // if ($user) {
                //   $this->accountActivationEmail($user);
                // }

                /* Account activation through SMS */
                // if ($user) {
                //    $mobileNumber = ltrim($user->country_code, '+') . $user->mobile;
                //    $this->sendMsg91Flow($mobileNumber, 'account_activation');
                // }
                return redirect()->route('user-details.show', $id)->with('success', 'Account Activated Successfully');

            case 'account_info':
                $request->validate([
                    'name' => 'nullable|regex:/^[A-Za-z]+(?:\s[A-Za-z]+)*$/',
                    'email' => 'nullable|email|unique:users,email,' . $id,
                    'mobile' => 'nullable|numeric|digits:10|unique:users,mobile,' . $id,
                    'password' => 'nullable|min:6|regex:/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@#$%^&+=!]{6,}$/'
                ]);

                $updateFields = [];
                if ($request->filled('name')) $updateFields['name'] = Str::title(strtolower($request->input('name')));
                if ($request->filled('email')) $updateFields['email'] = $request->input('email');
                if ($request->filled('mobile')) $updateFields['mobile'] = $request->input('mobile');
                if ($request->filled('password')) $updateFields['password'] = Hash::make($request->input('password'));

                DB::table('users')->where('id', $id)->update($updateFields);
                return redirect()->route('user-details.show', $id)->with('success', 'Account Information Updated Successfully');

            case 'package':
                $packageName = $request->input('package');
                $now = Carbon::now();

                if (!empty($packageName)) {
                    $package = DB::table('packages')->where('name', $packageName)->first();
                    if ($package) {
                        DB::table('receipts')->where('user_id', $id)->update([
                            'status' => 'closed',
                            'updated_at' => $now
                        ]);

                        $months = (int) ($package->month ?? 0);
                        DB::table('receipts')->insert([
                            'user_id' => $id,
                            'package' => $package->name,
                            'month' => $package->month,
                            'amount' => $package->amount,
                            'no_of_contact' => $package->no_of_contact,
                            'balance' => $package->no_of_contact,
                            'no_of_viewed' => 0,
                            'no_of_chats' => $package->no_of_chats,
                            'viewed_chats' => 0,
                            'balance_chats' => $package->no_of_chats,
                            'no_of_interests' => $package->no_of_interests,
                            'viewed_interests' => 0,
                            'balance_interests' => $package->no_of_interests,
                            'paid_by' => 'admin',
                            'payment_method' => 'admin',
                            'status' => 'paid',
                            'recharge_date' => $now,
                            'expiry_date' => $months > 0 ? $now->copy()->addMonths($months) : null,
                            'order_id' => (string) Str::uuid(),
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);

                        $user = DB::table('users')->where('id', $id)->first();
                        $adminUser = DB::table('users')->where('role', 'admin')->first();
                        if ($adminUser && !empty($adminUser->device_token) && isset($this->fcmController)) {
                            try {
                                $userName = $user ? $user->name : 'User';
                                $this->fcmController->sendFcmNotificationHelper(
                                    $adminUser->device_token,
                                    'Package Upgraded',
                                    "User {$userName} upgraded to {$package->name} package."
                                );
                            } catch (\Exception $e) {
                                // Suppress FCM notification errors
                            }
                        }

                        return redirect()->route('user-details.show', $id)->with('success', 'Package Details Updated Successfully');
                    } else {
                        return redirect()->route('user-details.show', $id)->with('error', 'Selected package not found');
                    }
                } else {
                    // If no package selected, close existing package
                    DB::table('receipts')->where('user_id', $id)->update([
                        'status' => 'closed',
                        'updated_at' => $now
                    ]);
                    return redirect()->route('user-details.show', $id)->with('success', 'Package status updated to inactive');
                }

            case 'note':
                DB::table('notes')->insert([
                    'user_id' => $id,
                    'note' => $request->input('note')
                ]);
                return redirect()->route('user-details.show', $id)->with('success', 'Notes Saved Successfully');

            default:
                return redirect('admin/user-list')->with('success', 'No Updates');
        }
    }

    private function handleProfileImageUpload(Request $request, ?string $oldImageName, string $folder, string $fileKey = 'profile_image_file', string $base64Key = 'profile_image'): ?string
    {
        // 1. Direct file upload check
        $file = $request->file($fileKey)
            ?? $request->file('profile_image')
            ?? $request->file('profile_image_file')
            ?? $request->file('photo')
            ?? $request->file('image');

        if ($file && $file->isValid()) {
            $folderPath = public_path($folder);
            if (!is_dir($folderPath)) {
                @mkdir($folderPath, 0777, true);
            }

            if (!empty($oldImageName) && file_exists($folderPath . '/' . $oldImageName)) {
                @unlink($folderPath . '/' . $oldImageName);
            }

            $imageName = date('dmY_His') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($folderPath, $imageName);
            return $imageName;
        }

        // 2. Base64 upload check
        $base64Image = $request->input($base64Key)
            ?? $request->input('profile_image')
            ?? $request->input('cropped_image');

        if (!empty($base64Image) && is_string($base64Image)) {
            $image_base64 = null;
            if (strpos($base64Image, ';base64,') !== false) {
                $image_parts = explode(';base64,', $base64Image);
                if (isset($image_parts[1])) {
                    $image_base64 = base64_decode($image_parts[1]);
                }
            } else {
                $decoded = base64_decode($base64Image, true);
                if ($decoded !== false && strlen($decoded) > 50) {
                    $image_base64 = $decoded;
                }
            }

            if ($image_base64 !== null) {
                $folderPath = public_path($folder);
                if (!is_dir($folderPath)) {
                    @mkdir($folderPath, 0777, true);
                }

                if (!empty($oldImageName) && file_exists($folderPath . '/' . $oldImageName)) {
                    @unlink($folderPath . '/' . $oldImageName);
                }

                $imageName = date('dmY_His') . '_' . uniqid() . '.jpg';
                file_put_contents($folderPath . '/' . $imageName, $image_base64);
                return $imageName;
            }
        }

        return $oldImageName;
    }

    private function handleBase64Image(?string $base64Image, ?string $oldImageName, string $folder): ?string
    {
        if (!$base64Image) return $oldImageName;

        $folderPath = public_path($folder);
        if (!is_dir($folderPath)) {
            @mkdir($folderPath, 0777, true);
        }

        $image_base64 = null;
        if (strpos($base64Image, ';base64,') !== false) {
            $image_parts = explode(";base64,", $base64Image);
            if (isset($image_parts[1])) {
                $image_base64 = base64_decode($image_parts[1]);
            }
        } else {
            $decoded = base64_decode($base64Image, true);
            if ($decoded !== false && strlen($decoded) > 50) {
                $image_base64 = $decoded;
            }
        }

        if ($image_base64 === null) return $oldImageName;

        if (!empty($oldImageName) && file_exists($folderPath . '/' . $oldImageName)) {
            @unlink($folderPath . '/' . $oldImageName);
        }

        $imageName = date('dmY_His') . '_' . uniqid() . '.jpg';
        file_put_contents($folderPath . '/' . $imageName, $image_base64);

        return $imageName;
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function deleteImage(Request $request): RedirectResponse
    {
        $userDetail = DB::table('user_details')->where('user_id', $request->input('user_id'))->first();

        if (!$userDetail) {
            return back()->with('error', 'User not found.');
        }
        $updateData = [];
        if ($request->input('type') == 'profile') {
            DataSharedController::deleteImage($userDetail->profile_image, 'Profile Image');
            $updateData['profile_image'] = null;
        } elseif ($request->input('type') == 'horoscope') {
            DataSharedController::deleteImage($userDetail->horoscope_image, 'Horoscope Image');
            $updateData['horoscope_image'] = null;
        }
        DB::table('user_details')->where('user_id', $request->input('user_id'))->update($updateData);
        return back()->with('image', 'Image deleted successfully.');
    }

    public function printUser($id): View
    {
        $user = DB::table('users')->where('id', $id)->first();

        $userAndUserDetails = DB::table('users')
            ->leftJoin('user_details', 'users.id', '=', 'user_details.user_id')
            ->leftJoin('receipts', function ($join) {
                $join->on('users.id', '=', 'receipts.user_id')
                    ->where('receipts.id', '=', DB::raw("(SELECT MAX(id) FROM receipts WHERE user_id = users.id)"));
            })
            ->where('users.id', $id)
            ->distinct('users.id', $id)
            ->select(
                'user_details.*',
                'users.*',
                'users.id as id',
                'users.id as user_id',
                'receipts.package as package'
            )
            ->get();

        $preference = DB::table('set_preferences')->where('user_id', $id)->first();
        $receipt = DB::table('receipts')->where('user_id', $id)->where('status', 'paid')->orderByDesc('id')->first();
        $db = DataSharedController::getDatabases();

        return view('admin.print-user', compact('user', 'userAndUserDetails', 'preference', 'receipt', 'db'));
    }

    public function addPreference($id): View
    {
        $user = DB::table('users')->where('id', $id)->first();
        $userAndUserDetails = DataController::getUserDetails($id);

        $preference = DB::table('set_preferences')
            ->where('user_id', $id)
            ->select('set_preferences.*')
            ->first();

        $locationData = DropdownController::getCombinedLocationData($preference);
        $dropdownData = DropdownController::getDropdownData(
            $preference?->qualification, $preference?->education,
            $preference?->occupation_type, $preference?->occupation,
            $preference?->caste, $preference?->sub_caste
        );

        $db = DataSharedController::getDatabases();

        return view('admin.add-preference', array_merge(
            [
                'userAndUserDetails' => $userAndUserDetails, 'preference' => $preference, 'db' => $db,
                'locationData' => $locationData, 'dropdownData' => $dropdownData, 'user' =>  $user
            ]
        ));
    }

    public function storePreference(Request $request, $id): RedirectResponse
    {
        $userId = $id;
        /*  list every field that can come in as an array  */
        $multiSelectFields = [
            'country', 'state', 'city',
            'mother_tongue', 'marital_status', 'skin_tone', 'body_type',
            'drinking_habit', 'smoking_habit', 'eating_habit', 'physical_status',
            'religion', 'caste', 'sub_caste', 'qualification', 'education',
            'occupation_type', 'occupation', 'employed_in',
            'rashi', 'nakshatra', 'lagnam', 'padam', 'kulam', 'gothram', 'dosham',
            'ethnicity', 'nationality', 'work_country', 'visa_status'
        ];

        /* start the data array with scalar / range fields  */
        $preferenceData = [
            'user_id'            => $userId,
            'min_age'            => $request->input('min_age'),
            'max_age'            => $request->input('max_age'),
            'height_from'        => $request->input('height_from'),
            'height_to'          => $request->input('height_to'),
            'monthly_income_from'=> $request->input('monthly_income_from'),
            'monthly_income_to'  => $request->input('monthly_income_to'),
        ];

        foreach ($multiSelectFields as $field) {
            $value = $request->input($field);
            if (is_array($value)) {
                $value = implode(',', $value);
            }
            $preferenceData[$field] = $value;
        }

        $exists = DB::table('set_preferences')->where('user_id', $userId)->exists();
        if ($exists) {
            DB::table('set_preferences')
                ->where('user_id', $userId)
                ->update($preferenceData);
            $message = 'Preferences updated successfully.';
        } else {
            DB::table('set_preferences')->insert($preferenceData);
            $message = 'Preferences added successfully.';
        }
        return redirect()->back()->with('success', $message);
    }


}
