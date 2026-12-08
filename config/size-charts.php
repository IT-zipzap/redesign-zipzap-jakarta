<?php

$kaosPoloRows = [
    'S' => [67, 46, 20, 54],
    'M' => [68, 48, 21, 55],
    'L' => [72, 52, 22, 56],
    'XL' => [73, 55, 23, 57],
    'XXL' => [74, 58, 24, 58],
    '3XL' => [76, 60, 25, 59],
    '4XL' => [78, 63, 26, 60],
    '5XL' => [80, 65, 27, 61],
    '6XL' => [82, 67, 28, 62],
];

$kemejaRows = [
    'S' => [68, 49, 18, 58],
    'M' => [70, 52, 20, 60],
    'L' => [72, 54, 22, 62],
    'XL' => [74, 56, 23, 63],
    'XXL' => [76, 58, 24, 64],
    '3XL' => [78, 60, 25, 65],
    '4XL' => [80, 62, 26, 66],
    '5XL' => [82, 64, 27, 67],
    '6XL' => [84, 66, 28, 68],
];

$columns = ['Tinggi Badan', 'Lebar Badan', 'Lengan Pendek', 'Lengan Panjang'];

return [
    'tolerance' => '±1 cm',
    'note' => 'Dianjurkan memilih ukuran lebih besar bila ragu.',
    'categories' => [
        'kaos' => [
            'label' => 'Kaos',
            'image' => 'storage/site-assets/size-chart-kaos.webp',
            'columns' => $columns,
            'rows' => $kaosPoloRows,
        ],
        'polo' => [
            'label' => 'Polo Shirt',
            'image' => 'storage/site-assets/size-chart-polo.webp',
            'columns' => $columns,
            'rows' => $kaosPoloRows,
        ],
        'kemeja' => [
            'label' => 'Kemeja',
            'image' => 'storage/site-assets/size-chart-kemeja.webp',
            'columns' => $columns,
            'rows' => $kemejaRows,
        ],
    ],
];
