<?php

return [
    'plugin' => [
        'name'        => 'تنبيهات الأوردرات — واتس360',
        'description' => 'بيبعت رسالة واتساب لما الأوردر يتعمل أو حالته تتغير.',
    ],

    'permission' => [
        'manage' => 'إدارة إعدادات تنبيهات واتس360 وقراءة سجل الرسائل',
    ],

    'settings' => [
        'connection'                 => 'الاتصال',
        'api_token'                  => 'توكن الـAPI',
        'api_token_comment'          => 'توكن الحساب من لوحة تحكم واتس360. مش بيتكتب في السجل.',
        'device_id'                  => 'الجهاز',
        'device_id_comment'          => 'رقم الجهاز اللي بيبعت الرسالة زي ما هو ظاهر في لوحة التحكم.',
        'base_url'                   => 'عنوان الخدمة',
        'country_code'               => 'كود الدولة',
        'country_code_comment'       => 'بيتضاف قبل أي رقم بيبدأ بصفر. سيبه فاضي لو عايز الرقم زي ما المتجر حفظه.',
        'allow_local_endpoint'       => 'السماح بعنوان خدمة محلي',
        'allow_local_endpoint_comment' => 'للاختبار بس. بيسمح بـhttp:// وبعنوان داخلي، والمسار بيرفضهم غير كده.',
        'timeout'                    => 'مهلة الانتظار (ثانية)',
        'delivery'                   => 'الإرسال',
        'send_immediately'           => 'إرسال فوري',
        'send_immediately_comment'   => 'يحاول يبعت أول ما حدث الأوردر يحصل. لو مقفول، الطابور بيستنى الجدولة.',
        'max_attempts'               => 'عدد المحاولات للرسالة',
        'retry_delay'                => 'الدقايق بين المحاولات',
        'retry_delay_comment'        => 'المدة بتزيد مع كل محاولة: ٥ دقايق يعني المحاولة التانية بعد ١٠ دقايق.',
        'events'                     => 'الأحداث',
        'templates'                  => 'الرسائل',
        'templates_comment'          => 'المتغيرات: {order_number}, {order_total}, {order_currency}, {customer_name}, {site_name}, {order_status}, {order_url}. الصندوق الفاضي بيستخدم النص الافتراضي.',
        'mapping'                    => 'ربط حالات الأوردر',
        'status_map'                 => 'حالة المتجر مقابل الحدث',
        'status_map_comment'         => 'سطر لكل حالة بالشكل code=event_key، مثال: complete=order_delivered. أي حالة من غير سطر مش هتبعت حاجة.',
    ],

    'events' => [
        'order_created'   => 'أوردر جديد',
        'order_confirmed' => 'تأكيد الأوردر',
        'order_shipped'   => 'شحن الأوردر',
        'order_delivered' => 'تسليم الأوردر',
        'order_cancelled' => 'إلغاء الأوردر',
        'order_refunded'  => 'استرجاع مبلغ الأوردر',
    ],

    'defaults' => [
        'order_created'   => 'أوردر جديد {order_number} على {site_name}: {order_total} {order_currency}. العميل: {customer_name}.',
        'order_confirmed' => 'الأوردر {order_number} اتأكد. الإجمالي {order_total} {order_currency}.',
        'order_shipped'   => 'الأوردر {order_number} اتشحن. العميل: {customer_name}.',
        'order_delivered' => 'الأوردر {order_number} اتسلّم. الإجمالي {order_total} {order_currency}.',
        'order_cancelled' => 'الأوردر {order_number} اتلغى. العميل: {customer_name}.',
        'order_refunded'  => 'الأوردر {order_number} اترجّع مبلغه: {order_total} {order_currency}.',
    ],

    'log' => [
        'title'        => 'سجل رسائل واتس360',
        'description'  => 'كل تنبيه دخل الطابور، مع رد الخدمة عليه.',
        'empty'        => 'مفيش أي رسالة دخلت الطابور لسه.',
        'id'           => 'م',
        'created_at'   => 'وقت الطابور',
        'event'        => 'الحدث',
        'order_number' => 'الأوردر',
        'recipient'    => 'المستلم',
        'status'       => 'الحالة',
        'attempts'     => 'المحاولات',
        'http_code'    => 'HTTP',
        'message'      => 'الرسالة',
        'error'        => 'السبب',
    ],
];
