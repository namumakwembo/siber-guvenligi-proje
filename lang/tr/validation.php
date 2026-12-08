<?php

return [
    'array' => ':attribute geçersiz.',
    'between' => ['numeric' => ':attribute :min ile :max arasında olmalıdır.'],
    'email' => 'Geçerli bir e-posta adresi girin.',
    'integer' => ':attribute tam sayı olmalıdır.',
    'max' => [
        'array' => ':attribute en fazla :max öğe içerebilir.',
        'string' => ':attribute en fazla :max karakter olabilir.',
    ],
    'min' => ['array' => ':attribute en az :min öğe içermelidir.'],
    'required' => ':attribute alanı zorunludur.',
    'string' => ':attribute metin olmalıdır.',
    'attributes' => [
        'answer' => 'Cevap',
        'title' => 'Sınav adı',
        'prompt' => 'Soru',
        'email' => 'E-posta',
        'password' => 'Parola',
        'criteria' => 'Puanlama ölçütleri',
        'criteria.*' => 'Ölçüt',
        'criteria.*.description' => 'Ölçüt açıklaması',
        'criteria.*.max_points' => 'Azami puan',
        'grade' => 'Değerlendirme',
        'grade.*' => 'Ölçüt değerlendirmesi',
        'grade.*.points' => 'Puan',
        'grade.*.feedback' => 'Geri bildirim',
    ],
];
