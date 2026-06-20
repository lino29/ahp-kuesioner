<?php

use App\Services\AHP\PairGeneratorService;

test('generates exact pairs for n choose 2', function () {
    $service = new PairGeneratorService();
    $items = collect(['A', 'B', 'C', 'D']);
    
    $pairs = $service->generate($items);
    
    // n(n-1)/2 -> 4(3)/2 = 6 pairs
    expect($pairs)->toHaveCount(6);
    expect($pairs[0])->toEqual(['left' => 'A', 'right' => 'B']);
    expect($pairs[5])->toEqual(['left' => 'C', 'right' => 'D']);
});

test('returns empty if items are less than 2', function () {
    $service = new PairGeneratorService();
    
    expect($service->generate(['A']))->toBeEmpty();
    expect($service->generate([]))->toBeEmpty();
});
