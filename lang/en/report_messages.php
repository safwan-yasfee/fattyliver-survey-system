<?php

return [

    // Existing report messages

    'suggestion_saved' =>
        'Doctor suggestion saved successfully.',

    'baseline_not_scheduled' =>
        'Baseline visit not scheduled.',

    'month12_not_scheduled' =>
        '12-month visit not scheduled.',

    'external_score_missing' =>
        'No externally reported score recorded.',

    'both_scores_required' =>
        'Both scores are required.',

    'both_dates_required' =>
        'Both score dates are required.',

    'invalid_comparison_dates' =>
        'Review dates: follow-up precedes baseline.',

    'calculated' =>
        'Calculated',

    'externally_reported' =>
        'Externally reported',

    // Research score comparison interface

    'title' =>
        'Research Score Comparison',

    'eyebrow' =>
        'RESEARCH WORKSPACE / SCORE ANALYSIS',

    'intro' =>
        'Compare baseline and 12-month liver assessment scores.',

    'patient_list' =>
        'Research Patient List',

    'study_code' =>
        'PATIENT STUDY CODE',

    'longitudinal' =>
        'Longitudinal Liver Score Assessment',

    'baseline_vs_month12' =>
        'Baseline vs. 12 Months',

    'baseline_assessment' =>
        'Baseline Assessment',

    'month12_assessment' =>
        '12-month Assessment',

    'not_recorded' =>
        'Not recorded',

    'baseline' =>
        'Baseline',

    'month12' =>
        '12 Months',

    'not_calculated' =>
        'Not calculated',

    'numeric_change' =>
        'Numeric Change',

    'not_available' =>
        'Not available',

    'comparison_heading' =>
        'Baseline–12 Months Score Comparison',

    'score' =>
        'Score',

    'method' =>
        'Method',

    'date_unavailable' =>
        'Date unavailable',

    'comparison_method' =>
        'Comparison Method:',

    'comparison_description' =>
        'Numeric change = 12-month score minus baseline score. Dates below individual scores refer to the laboratory test date or externally reported FAST assessment date. This comparison does not assign a clinical risk category.',

    'details' =>
        'Calculation & Report Details',

    'confidentiality' =>
        'Confidential research information — authorized access only.',

    // FIB-4 calculation messages

    'fib4_assessment_required' =>
        'Record the visit assessment date before calculating FIB-4.',

    'fib4_labs_required' =>
        'Save AST, ALT and platelet count for this visit.',

    'fib4_units_required' =>
        'Check units: AST and ALT must be U/L or IU/L; platelets must be x10^9/L or x10^3/uL.',

    'fib4_same_date' =>
        'FIB-4 requires AST, ALT and platelet count to have the same test date.',

    'fib4_valid_values' =>
        'A valid adult age and positive numeric AST, ALT and platelet values are required.',

    'fib4_calculated' =>
        'Calculated score; clinical interpretation is recorded separately.',

    // APRI calculation messages

    'apri_labs_required' =>
        'Save AST and platelet count for this visit.',

    'apri_units_required' =>
        'Check units: AST must be U/L or IU/L; platelets must be x10^9/L or x10^3/uL.',

    'apri_same_date' =>
        'AST and platelet count must have the same test date.',

    'apri_valid_values' =>
        'Enter positive numeric AST and platelet values, and the AST upper reference limit from the laboratory report.',

    'apri_calculated' =>
        'Calculated from the saved laboratory results.',

    // NFS calculation messages

    'nfs_age_required' =>
        'A valid adult age at the visit assessment date is required.',

    'nfs_bmi_required' =>
        'Save weight and height for this visit to calculate BMI.',

    'nfs_glycemic_required' =>
        'Record impaired fasting glucose or diabetes status in Visit Assessment Details.',

    'nfs_labs_required' =>
        'Save AST, ALT, platelet count and albumin for this visit.',

    'nfs_units_required' =>
        'Check units: AST/ALT must be U/L or IU/L; platelets x10^9/L or x10^3/uL; albumin g/dL.',

    'nfs_same_date' =>
        'AST, ALT, platelet count and albumin must have the same test date.',

    'nfs_valid_values' =>
        'Check the required numeric measurements and laboratory results.',

    'nfs_calculated' =>
        'Calculated using this visit’s assessment details, BMI and laboratory results.',

];