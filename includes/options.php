<?php
$categories = ['Electronics', 'Bags', 'Keys & IDs', 'Books & Notes', 'Other'];
$locations = [
    'Medical Campus' => [
        'Medicine Square (M)',
        'Nursing Square (N)',
        'Dentistry Square (D)',
        'Pharmacy Square (P)',
        'Science & Arts Square (PH)',
        'Lecture Halls Complex (Mall)',
        'Dental Clinics',
        'King Abdullah Univ. Hospital (KAUH)',
    ],
    'Engineering Campus' => [
        'Architecture & Vet (A / G)',
        'Civil & Agriculture (C)',
        'Mechanical & Industrial (M)',
        'Electrical & IT (E / N)',
        'Chemical & Biomedical (CH)',
        'Engineering Workshops (341 / 342 / 344)',
    ],
    'Central & Facilities' => [
        'JUST Main Library',
        'Presidency & Finance',
        'Bus Complex & Parking',
        'Sports Complex & Fields',
        'The Lake',
        'University Mosque',
    ],
];

function options(array $values, string $selected): void
{
    foreach ($values as $value) {
        echo '<option ' . ($selected === $value ? 'selected' : '') . '>' . e($value) . '</option>';
    }
}

function locationOptions(string $selected): void
{
    global $locations;
    foreach ($locations as $group => $places) {
        echo '<optgroup label="' . e($group) . '">';
        options($places, $selected);
        echo '</optgroup>';
    }
}
