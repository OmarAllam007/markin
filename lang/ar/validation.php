<?php

/*
 * Arabic messages for the rules the employee API uses. Anything missing falls
 * back to Laravel's English (fallback_locale).
 */
return [
    'after' => 'يجب أن يكون :attribute تاريخًا بعد :date.',
    'after_or_equal' => 'يجب أن يكون :attribute تاريخًا بعد :date أو يساويه.',
    'array' => 'يجب أن يكون :attribute قائمة.',
    'before_or_equal' => 'يجب أن يكون :attribute تاريخًا قبل :date أو يساويه.',
    'between' => [
        'array' => 'يجب أن يحتوي :attribute على عدد عناصر بين :min و:max.',
        'file' => 'يجب أن يكون حجم :attribute بين :min و:max كيلوبايت.',
        'numeric' => 'يجب أن تكون قيمة :attribute بين :min و:max.',
        'string' => 'يجب أن يكون طول :attribute بين :min و:max حرفًا.',
    ],
    'boolean' => 'يجب أن تكون قيمة :attribute صحيحة أو خاطئة.',
    'date' => ':attribute ليس تاريخًا صحيحًا.',
    'date_format' => 'يجب أن يطابق :attribute الصيغة :format.',
    'digits' => 'يجب أن يتكون :attribute من :digits أرقام.',
    'email' => 'يجب أن يكون :attribute بريدًا إلكترونيًا صحيحًا.',
    'exists' => 'قيمة :attribute المختارة غير صحيحة.',
    'file' => 'يجب أن يكون :attribute ملفًا.',
    'image' => 'يجب أن يكون :attribute صورة.',
    'in' => 'قيمة :attribute المختارة غير صحيحة.',
    'integer' => 'يجب أن يكون :attribute عددًا صحيحًا.',
    'max' => [
        'array' => 'يجب ألا يحتوي :attribute على أكثر من :max عناصر.',
        'file' => 'يجب ألا يزيد حجم :attribute عن :max كيلوبايت.',
        'numeric' => 'يجب ألا تزيد قيمة :attribute عن :max.',
        'string' => 'يجب ألا يزيد طول :attribute عن :max حرفًا.',
    ],
    'mimes' => 'يجب أن يكون :attribute ملفًا من نوع: :values.',
    'min' => [
        'array' => 'يجب أن يحتوي :attribute على :min عناصر على الأقل.',
        'file' => 'يجب ألا يقل حجم :attribute عن :min كيلوبايت.',
        'numeric' => 'يجب ألا تقل قيمة :attribute عن :min.',
        'string' => 'يجب ألا يقل طول :attribute عن :min أحرف.',
    ],
    'numeric' => 'يجب أن يكون :attribute رقمًا.',
    'present' => 'يجب أن يكون حقل :attribute موجودًا.',
    'required' => 'حقل :attribute مطلوب.',
    'required_if' => 'حقل :attribute مطلوب عندما يكون :other :value.',
    'string' => 'يجب أن يكون :attribute نصًا.',
    'uuid' => 'يجب أن يكون :attribute معرّفًا صحيحًا.',

    'values' => [
        'decision' => ['approve' => 'موافقة', 'reject' => 'رفض'],
    ],

    'attributes' => [
        'attachments' => 'المرفقات',
        'attachments.*' => 'المرفق',
        'body' => 'نص الرسالة',
        'category_id' => 'التصنيف',
        'code' => 'رمز التحقق',
        'comments' => 'التعليق',
        'date_from' => 'من تاريخ',
        'date_to' => 'إلى تاريخ',
        'decision' => 'القرار',
        'description' => 'الوصف',
        'end_date' => 'تاريخ النهاية',
        'latitude' => 'خط العرض',
        'longitude' => 'خط الطول',
        'mobile' => 'رقم الجوال',
        'reason' => 'السبب',
        'start_date' => 'تاريخ البداية',
        'subcategory_id' => 'التصنيف الفرعي',
        'subject' => 'العنوان',
        'type' => 'النوع',
    ],
];
