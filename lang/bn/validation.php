<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Bangla Validation Messages
    |--------------------------------------------------------------------------
    */

    'accepted' =>
        ':attribute গ্রহণ করতে হবে।',

    'accepted_if' =>
        ':other-এর মান :value হলে :attribute গ্রহণ করতে হবে।',

    'active_url' =>
        ':attribute একটি বৈধ URL হতে হবে।',

    'after' =>
        ':attribute অবশ্যই :date-এর পরের তারিখ হতে হবে।',

    'after_or_equal' =>
        ':attribute অবশ্যই :date অথবা তার পরের তারিখ হতে হবে।',

    'alpha' =>
        ':attribute শুধুমাত্র অক্ষর দিয়ে গঠিত হতে হবে।',

    'alpha_dash' =>
        ':attribute শুধুমাত্র অক্ষর, সংখ্যা, হাইফেন এবং আন্ডারস্কোর দিয়ে গঠিত হতে হবে।',

    'alpha_num' =>
        ':attribute শুধুমাত্র অক্ষর এবং সংখ্যা দিয়ে গঠিত হতে হবে।',

    'any_of' =>
        ':attribute-এর মানটি বৈধ নয়।',

    'array' =>
        ':attribute একটি অ্যারে হতে হবে।',

    'array_keys' =>
        ':attribute-এ শুধুমাত্র নিম্নলিখিত কী থাকতে পারবে: :values।',

    'ascii' =>
        ':attribute-এ শুধুমাত্র এক বাইটের অক্ষর, সংখ্যা ও চিহ্ন থাকতে পারবে।',

    'base64' =>
        ':attribute একটি বৈধ Base64 স্ট্রিং হতে হবে।',

    'before' =>
        ':attribute অবশ্যই :date-এর আগের তারিখ হতে হবে।',

    'before_or_equal' =>
        ':attribute অবশ্যই :date অথবা তার আগের তারিখ হতে হবে।',

    'between' => [

        'array' =>
            ':attribute-এ :min থেকে :maxটি উপাদান থাকতে হবে।',

        'file' =>
            ':attribute-এর আকার :min থেকে :max কিলোবাইটের মধ্যে হতে হবে।',

        'numeric' =>
            ':attribute-এর মান :min থেকে :max-এর মধ্যে হতে হবে।',

        'string' =>
            ':attribute-এর দৈর্ঘ্য :min থেকে :max অক্ষরের মধ্যে হতে হবে।',

    ],

    'boolean' =>
        ':attribute-এর মান সত্য অথবা মিথ্যা হতে হবে।',

    'can' =>
        ':attribute-এ অননুমোদিত মান রয়েছে।',

    'confirmed' =>
        ':attribute-এর নিশ্চিতকরণ মিলছে না।',

    'contains' =>
        ':attribute-এ একটি প্রয়োজনীয় মান অনুপস্থিত।',

    'current_password' =>
        'বর্তমান পাসওয়ার্ড সঠিক নয়।',

    'date' =>
        ':attribute একটি বৈধ তারিখ হতে হবে।',

    'date_equals' =>
        ':attribute অবশ্যই :date-এর সমান হতে হবে।',

    'date_format' =>
        ':attribute অবশ্যই :format ফরম্যাট অনুযায়ী হতে হবে।',

    'decimal' =>
        ':attribute-এ :decimal দশমিক স্থান থাকতে হবে।',

    'declined' =>
        ':attribute প্রত্যাখ্যান করতে হবে।',

    'declined_if' =>
        ':other-এর মান :value হলে :attribute প্রত্যাখ্যান করতে হবে।',

    'different' =>
        ':attribute এবং :other-এর মান আলাদা হতে হবে।',

    'digits' =>
        ':attribute অবশ্যই :digits সংখ্যার হতে হবে।',

    'digits_between' =>
        ':attribute অবশ্যই :min থেকে :max সংখ্যার মধ্যে হতে হবে।',

    'dimensions' =>
        ':attribute-এর ছবির মাত্রা বৈধ নয়।',

    'distinct' =>
        ':attribute-এ একই মান একাধিকবার রয়েছে।',

    'doesnt_contain' =>
        ':attribute-এ নিম্নলিখিত কোনো মান থাকতে পারবে না: :values।',

    'doesnt_end_with' =>
        ':attribute নিম্নলিখিত কোনো মান দিয়ে শেষ হতে পারবে না: :values।',

    'doesnt_start_with' =>
        ':attribute নিম্নলিখিত কোনো মান দিয়ে শুরু হতে পারবে না: :values।',

    'email' =>
        ':attribute একটি বৈধ ইমেইল ঠিকানা হতে হবে।',

    'encoding' =>
        ':attribute অবশ্যই :encoding এনকোডিং ব্যবহার করতে হবে।',

    'ends_with' =>
        ':attribute নিম্নলিখিত কোনো একটি মান দিয়ে শেষ হতে হবে: :values।',

    'enum' =>
        'নির্বাচিত :attribute বৈধ নয়।',

    'exists' =>
        'নির্বাচিত :attribute বৈধ নয়।',

    'extensions' =>
        ':attribute-এর ফাইল এক্সটেনশন নিম্নলিখিতগুলোর একটি হতে হবে: :values।',

    'file' =>
        ':attribute একটি ফাইল হতে হবে।',

    'filled' =>
        ':attribute-এ একটি মান প্রদান করতে হবে।',

    'gt' => [

        'array' =>
            ':attribute-এ :value-এর বেশি উপাদান থাকতে হবে।',

        'file' =>
            ':attribute-এর আকার :value কিলোবাইটের বেশি হতে হবে।',

        'numeric' =>
            ':attribute-এর মান :value-এর বেশি হতে হবে।',

        'string' =>
            ':attribute-এর দৈর্ঘ্য :value অক্ষরের বেশি হতে হবে।',

    ],

    'gte' => [

        'array' =>
            ':attribute-এ অন্তত :valueটি উপাদান থাকতে হবে।',

        'file' =>
            ':attribute-এর আকার অন্তত :value কিলোবাইট হতে হবে।',

        'numeric' =>
            ':attribute-এর মান :value অথবা তার বেশি হতে হবে।',

        'string' =>
            ':attribute-এর দৈর্ঘ্য অন্তত :value অক্ষর হতে হবে।',

    ],

    'hex_color' =>
        ':attribute একটি বৈধ হেক্সাডেসিমাল রং হতে হবে।',

    'image' =>
        ':attribute একটি ছবি হতে হবে।',

    'in' =>
        'নির্বাচিত :attribute বৈধ নয়।',

    'in_array' =>
        ':attribute অবশ্যই :other-এর মধ্যে থাকতে হবে।',

    'in_array_keys' =>
        ':attribute-এ নিম্নলিখিত অন্তত একটি কী থাকতে হবে: :values।',

    'integer' =>
        ':attribute একটি পূর্ণসংখ্যা হতে হবে।',

    'ip' =>
        ':attribute একটি বৈধ IP ঠিকানা হতে হবে।',

    'ipv4' =>
        ':attribute একটি বৈধ IPv4 ঠিকানা হতে হবে।',

    'ipv6' =>
        ':attribute একটি বৈধ IPv6 ঠিকানা হতে হবে।',

    'json' =>
        ':attribute একটি বৈধ JSON স্ট্রিং হতে হবে।',

    'list' =>
        ':attribute একটি তালিকা হতে হবে।',

    'lowercase' =>
        ':attribute ছোট হাতের অক্ষরে লিখতে হবে।',

    'lt' => [

        'array' =>
            ':attribute-এ :value-এর কম উপাদান থাকতে হবে।',

        'file' =>
            ':attribute-এর আকার :value কিলোবাইটের কম হতে হবে।',

        'numeric' =>
            ':attribute-এর মান :value-এর কম হতে হবে।',

        'string' =>
            ':attribute-এর দৈর্ঘ্য :value অক্ষরের কম হতে হবে।',

    ],

    'lte' => [

        'array' =>
            ':attribute-এ সর্বোচ্চ :valueটি উপাদান থাকতে পারবে।',

        'file' =>
            ':attribute-এর আকার সর্বোচ্চ :value কিলোবাইট হতে পারবে।',

        'numeric' =>
            ':attribute-এর মান :value অথবা তার কম হতে হবে।',

        'string' =>
            ':attribute-এর দৈর্ঘ্য সর্বোচ্চ :value অক্ষর হতে পারবে।',

    ],

    'mac_address' =>
        ':attribute একটি বৈধ MAC ঠিকানা হতে হবে।',

    'max' => [

        'array' =>
            ':attribute-এ সর্বোচ্চ :maxটি উপাদান থাকতে পারবে।',

        'file' =>
            ':attribute-এর আকার সর্বোচ্চ :max কিলোবাইট হতে পারবে।',

        'numeric' =>
            ':attribute-এর মান :max-এর বেশি হতে পারবে না।',

        'string' =>
            ':attribute-এর দৈর্ঘ্য সর্বোচ্চ :max অক্ষর হতে পারবে।',

    ],

    'max_digits' =>
        ':attribute-এ সর্বোচ্চ :maxটি অঙ্ক থাকতে পারবে।',

    'mimes' =>
        ':attribute অবশ্যই নিম্নলিখিত ধরনের ফাইল হতে হবে: :values।',

    'mimetypes' =>
        ':attribute অবশ্যই নিম্নলিখিত ধরনের ফাইল হতে হবে: :values।',

    'min' => [

        'array' =>
            ':attribute-এ অন্তত :minটি উপাদান থাকতে হবে।',

        'file' =>
            ':attribute-এর আকার অন্তত :min কিলোবাইট হতে হবে।',

        'numeric' =>
            ':attribute-এর মান অন্তত :min হতে হবে।',

        'string' =>
            ':attribute-এর দৈর্ঘ্য অন্তত :min অক্ষর হতে হবে।',

    ],

    'min_digits' =>
        ':attribute-এ অন্তত :minটি অঙ্ক থাকতে হবে।',

    'missing' =>
        ':attribute উপস্থিত থাকা যাবে না।',

    'missing_if' =>
        ':other-এর মান :value হলে :attribute উপস্থিত থাকা যাবে না।',

    'missing_unless' =>
        ':other-এর মান :value না হলে :attribute উপস্থিত থাকা যাবে না।',

    'missing_with' =>
        ':values উপস্থিত থাকলে :attribute উপস্থিত থাকা যাবে না।',

    'missing_with_all' =>
        ':values উপস্থিত থাকলে :attribute উপস্থিত থাকা যাবে না।',

    'multiple_of' =>
        ':attribute-এর মান :value-এর গুণিতক হতে হবে।',

    'not_in' =>
        'নির্বাচিত :attribute বৈধ নয়।',

    'not_regex' =>
        ':attribute-এর ফরম্যাট বৈধ নয়।',

    'numeric' =>
        ':attribute একটি সংখ্যা হতে হবে।',

    'password' => [

        'letters' =>
            ':attribute-এ অন্তত একটি অক্ষর থাকতে হবে।',

        'mixed' =>
            ':attribute-এ অন্তত একটি বড় হাতের এবং একটি ছোট হাতের অক্ষর থাকতে হবে।',

        'numbers' =>
            ':attribute-এ অন্তত একটি সংখ্যা থাকতে হবে।',

        'symbols' =>
            ':attribute-এ অন্তত একটি বিশেষ চিহ্ন থাকতে হবে।',

        'uncompromised' =>
            'প্রদত্ত :attribute পূর্বে তথ্য ফাঁসের ঘটনায় প্রকাশিত হয়েছে। অনুগ্রহ করে অন্য একটি :attribute নির্বাচন করুন।',

    ],

    'present' =>
        ':attribute উপস্থিত থাকতে হবে।',

    'present_if' =>
        ':other-এর মান :value হলে :attribute উপস্থিত থাকতে হবে।',

    'present_unless' =>
        ':other-এর মান :value না হলে :attribute উপস্থিত থাকতে হবে।',

    'present_with' =>
        ':values উপস্থিত থাকলে :attribute উপস্থিত থাকতে হবে।',

    'present_with_all' =>
        ':values উপস্থিত থাকলে :attribute উপস্থিত থাকতে হবে।',

    'prohibited' =>
        ':attribute প্রদান করা অনুমোদিত নয়।',

    'prohibited_if' =>
        ':other-এর মান :value হলে :attribute প্রদান করা যাবে না।',

    'prohibited_if_accepted' =>
        ':other গ্রহণ করা হলে :attribute প্রদান করা যাবে না।',

    'prohibited_if_declined' =>
        ':other প্রত্যাখ্যান করা হলে :attribute প্রদান করা যাবে না।',

    'prohibited_unless' =>
        ':other-এর মান :values-এর মধ্যে না থাকলে :attribute প্রদান করা যাবে না।',

    'prohibits' =>
        ':attribute উপস্থিত থাকলে :other উপস্থিত থাকতে পারবে না।',

    'regex' =>
        ':attribute-এর ফরম্যাট বৈধ নয়।',

    'required' =>
        ':attribute প্রদান করা আবশ্যক।',

    'required_array_keys' =>
        ':attribute-এ নিম্নলিখিত তথ্য থাকতে হবে: :values।',

    'required_if' =>
        ':other-এর মান :value হলে :attribute প্রদান করা আবশ্যক।',

    'required_if_accepted' =>
        ':other গ্রহণ করা হলে :attribute প্রদান করা আবশ্যক।',

    'required_if_declined' =>
        ':other প্রত্যাখ্যান করা হলে :attribute প্রদান করা আবশ্যক।',

    'required_unless' =>
        ':other-এর মান :values-এর মধ্যে না থাকলে :attribute প্রদান করা আবশ্যক।',

    'required_with' =>
        ':values-এর কোনোটি প্রদান করা হলে :attribute প্রদান করা আবশ্যক।',

    'required_with_all' =>
        ':values-এর সবগুলো প্রদান করা হলে :attribute প্রদান করা আবশ্যক।',

    'required_without' =>
        ':values-এর কোনোটি অনুপস্থিত থাকলে :attribute প্রদান করা আবশ্যক।',

    'required_without_all' =>
        ':values-এর কোনোটিই প্রদান করা না হলে :attribute প্রদান করা আবশ্যক।',

    'same' =>
        ':attribute এবং :other-এর মান একই হতে হবে।',

    'size' => [

        'array' =>
            ':attribute-এ :sizeটি উপাদান থাকতে হবে।',

        'file' =>
            ':attribute-এর আকার :size কিলোবাইট হতে হবে।',

        'numeric' =>
            ':attribute-এর মান :size হতে হবে।',

        'string' =>
            ':attribute-এর দৈর্ঘ্য :size অক্ষর হতে হবে।',

    ],

    'starts_with' =>
        ':attribute নিম্নলিখিত কোনো একটি মান দিয়ে শুরু হতে হবে: :values।',

    'string' =>
        ':attribute টেক্সট আকারে প্রদান করতে হবে।',

    'timezone' =>
        ':attribute একটি বৈধ সময় অঞ্চল হতে হবে।',

    'unique' =>
        'এই :attribute ইতোমধ্যে ব্যবহৃত হয়েছে।',

    'uploaded' =>
        ':attribute আপলোড করা সম্ভব হয়নি।',

    'uppercase' =>
        ':attribute বড় হাতের অক্ষরে লিখতে হবে।',

    'url' =>
        ':attribute একটি বৈধ URL হতে হবে।',

    'ulid' =>
        ':attribute একটি বৈধ ULID হতে হবে।',

    'uuid' =>
        ':attribute একটি বৈধ UUID হতে হবে।',


    /*
    |--------------------------------------------------------------------------
    | Custom Validation Messages
    |--------------------------------------------------------------------------
    */

    'custom' => [],


    /*
    |--------------------------------------------------------------------------
    | Application Attribute Names
    |--------------------------------------------------------------------------
    */

    'attributes' => [

        // Authentication and user management

        'name' => 'নাম',

        'email' => 'ইমেইল ঠিকানা',

        'password' => 'পাসওয়ার্ড',

        'password_confirmation' => 'পাসওয়ার্ড নিশ্চিতকরণ',

        'current_password' => 'বর্তমান পাসওয়ার্ড',

        'temporary_password' => 'অস্থায়ী পাসওয়ার্ড',

        'role_id' => 'ব্যবহারকারীর ভূমিকা',

        'user_id' => 'ব্যবহারকারী',

        'user_ids' => 'ব্যবহারকারীদের তালিকা',

        'user_ids.*' => 'নির্বাচিত ব্যবহারকারী',

        'is_active' => 'সক্রিয় অবস্থা',


        // Patient profile

        'patient_id' => 'রোগীর আইডি',

        'study_code' => 'গবেষণা কোড',

        'full_name' => 'রোগীর পূর্ণ নাম',

        'date_of_birth' => 'জন্মতারিখ',

        'sex' => 'লিঙ্গ',

        'phone' => 'মোবাইল নম্বর',

        'occupation' => 'পেশা',

        'education_level' => 'শিক্ষাগত যোগ্যতা',

        'address' => 'ঠিকানা',

        'residence_type' => 'বাসস্থানের ধরন',


        // Visit information

        'visit_id' => 'ভিজিট আইডি',

        'time_point' => 'ভিজিটের সময়কাল',

        'due_date' => 'নির্ধারিত তারিখ',

        'visited_at' => 'ভিজিট সম্পন্নের তারিখ',

        'assessment_date' => 'মূল্যায়নের তারিখ',

        'investigator_id' => 'গবেষণা মূল্যায়নকারী',

        'has_ifg_or_diabetes' =>
            'উপবাসকালীন গ্লুকোজের অস্বাভাবিকতা অথবা ডায়াবেটিসের অবস্থা',

        'assessment' => 'ভিজিট মূল্যায়ন',

        'assessment.assessment_date' =>
            'মূল্যায়নের তারিখ',

        'assessment.investigator_id' =>
            'গবেষণা মূল্যায়নকারী',

        'assessment.has_ifg_or_diabetes' =>
            'গ্লুকোজ অথবা ডায়াবেটিসের অবস্থা',


        // Vital measurements

        'weight_kg' => 'ওজন',

        'height_cm' => 'উচ্চতা',

        'waist_cm' => 'কোমরের পরিমাপ',

        'systolic_bp' => 'সিস্টোলিক রক্তচাপ',

        'diastolic_bp' => 'ডায়াস্টোলিক রক্তচাপ',

        'heart_rate' => 'হৃদস্পন্দনের হার',

        'vitals' => 'শারীরিক পরিমাপ',

        'vitals.weight_kg' => 'ওজন',

        'vitals.height_cm' => 'উচ্চতা',

        'vitals.waist_cm' => 'কোমরের পরিমাপ',

        'vitals.systolic_bp' => 'সিস্টোলিক রক্তচাপ',

        'vitals.diastolic_bp' => 'ডায়াস্টোলিক রক্তচাপ',

        'vitals.heart_rate' => 'হৃদস্পন্দনের হার',


        // Laboratory results

        'lab_test_id' => 'ল্যাবরেটরি পরীক্ষা',

        'tested_at' => 'পরীক্ষার তারিখ',

        'result_value' => 'পরীক্ষার সংখ্যাগত ফলাফল',

        'result_text' => 'পরীক্ষার লিখিত ফলাফল',

        'unit' => 'পরিমাপের একক',

        'reference_upper_limit' => 'রেফারেন্সের ঊর্ধ্বসীমা',


        // Imaging and liver scores

        'lsm_kpa' => 'লিভারের দৃঢ়তার পরিমাপ',

        'lisa_dbm' => 'LiSA পরিমাপ',

        'cap_dbm' => 'CAP পরিমাপ',

        'fibrosis_stage' => 'ফাইব্রোসিসের পর্যায়',

        'steatosis_grade' => 'স্টিয়াটোসিসের মাত্রা',

        'fast_score' => 'FAST স্কোর',

        'fast_assessment_date' => 'FAST মূল্যায়নের তারিখ',

        'fast_source' => 'FAST স্কোরের উৎস',

        'fast_notes' => 'FAST সম্পর্কিত নোট',


        // Medication and treatment

        'medication_name' => 'ওষুধের নাম',

        'dose' => 'ওষুধের মাত্রা',

        'frequency' => 'ওষুধ গ্রহণের সময়সূচি',

        'route' => 'ওষুধ প্রয়োগের পদ্ধতি',

        'start_date' => 'শুরুর তারিখ',

        'end_date' => 'শেষের তারিখ',

        'status' => 'অবস্থা',


        // Medication adherence

        'count_basis' => 'ওষুধ গণনার পদ্ধতি',

        'tablets_expected' => 'প্রত্যাশিত ট্যাবলেটের সংখ্যা',

        'tablets_taken' => 'গ্রহণ করা ট্যাবলেটের সংখ্যা',

        'tablets_prescribed' => 'নির্ধারিত ট্যাবলেটের সংখ্যা',

        'tablets_returned' => 'ফেরত দেওয়া ট্যাবলেটের সংখ্যা',

        'missed_doses' => 'বাদ পড়া ডোজের সংখ্যা',

        'assessment_method' => 'মূল্যায়ন পদ্ধতি',

        'missed_dose_reason' => 'ডোজ বাদ পড়ার কারণ',

        'missed_dose_reason_details' => 'ডোজ বাদ পড়ার বিস্তারিত কারণ',

        'statin_therapy' => 'স্ট্যাটিন চিকিৎসা',

        'concomitant_medications' => 'একসঙ্গে ব্যবহৃত অন্যান্য ওষুধ',


        // Adverse events and safety

        'event_date' => 'প্রতিকূল ঘটনার তারিখ',

        'description' => 'বিবরণ',

        'severity' => 'তীব্রতা',

        'is_serious' => 'গুরুতর ঘটনার অবস্থা',

        'treatment' => 'চিকিৎসা',

        'outcome' => 'ফলাফল',

        'safety' => 'নিরাপত্তা মূল্যায়ন',

        'safety.assessment_date' => 'নিরাপত্তা মূল্যায়নের তারিখ',

        'safety.fatigue' => 'ক্লান্তি',

        'safety.headache' => 'মাথাব্যথা',

        'safety.nausea' => 'বমি বমি ভাব',

        'safety.diarrhea' => 'ডায়রিয়া',

        'safety.abdominal_pain' => 'পেটে ব্যথা',

        'safety.other_adverse_effects' => 'অন্যান্য প্রতিকূল প্রভাব',

        'safety.other_effect_details' => 'অন্যান্য প্রতিকূল প্রভাবের বিবরণ',

        'safety.any_severe_adverse_effect' => 'গুরুতর প্রতিকূল প্রভাব',

        'safety.hospitalization_due_to_adverse_effect' =>
            'প্রতিকূল প্রভাবের কারণে হাসপাতালে ভর্তি',

        'safety.dose_reduction_required' =>
            'ওষুধের মাত্রা কমানোর প্রয়োজন',

        'safety.temporary_drug_interruption' =>
            'সাময়িকভাবে ওষুধ বন্ধ',

        'safety.permanent_drug_discontinuation' =>
            'স্থায়ীভাবে ওষুধ বন্ধ',

        'safety.notes' => 'নিরাপত্তা মূল্যায়নের নোট',


        // Diet and exercise counselling

        'counselling_date' => 'পরামর্শের তারিখ',

        'category' => 'শ্রেণি',

        'diet_advice' => 'খাদ্যাভ্যাসের পরামর্শ',

        'exercise_advice' => 'ব্যায়ামের পরামর্শ',

        'goals' => 'লক্ষ্য',


        // Follow-up

        'follow_up_date' => 'ফলো-আপের তারিখ',

        'next_follow_up_date' => 'পরবর্তী ফলো-আপের তারিখ',

        'progress_notes' => 'অগ্রগতির নোট',

        'plan' => 'পরিকল্পনা',


        // Consent

        'consent_version_id' => 'সম্মতিপত্রের সংস্করণ',

        'version_code' => 'সংস্করণ কোড',

        'title' => 'শিরোনাম',

        'effective_date' => 'কার্যকর তারিখ',

        'signed_at' => 'স্বাক্ষরের তারিখ ও সময়',

        'consent_confirmed' => 'সম্মতি নিশ্চিতকরণ',

        'withdrawn_at' => 'সম্মতি প্রত্যাহারের তারিখ ও সময়',

        'withdrawal_reason' => 'সম্মতি প্রত্যাহারের কারণ',

        'signed_document' => 'স্বাক্ষরিত সম্মতিপত্র',

        'consent' => 'সম্মতি',


        // Research and eligibility

        'eligibility' => 'গবেষণার যোগ্যতা',

        'eligibility_status' => 'যোগ্যতার অবস্থা',

        'search' => 'অনুসন্ধান',

        'from' => 'শুরুর তারিখ',

        'to' => 'শেষের তারিখ',


        // Clinical alerts

        'alert_type' => 'সতর্কতার ধরন',

        'message' => 'বার্তা',

        'resolution_notes' => 'সমাধানের বিবরণ',

        'alert' => 'ক্লিনিক্যাল সতর্কতা',


        // Doctor suggestion

        'suggestion' => 'চিকিৎসকের পরামর্শ',

        'notes' => 'নোট',

    ],

];