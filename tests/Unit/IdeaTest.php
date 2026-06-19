<?php

use App\Models\Idea;
use App\Models\User;

test('it belongs to a user', function () {
    // expect(true)->toBeTrue();
    $idea = Idea::factory()->create();
    expect($idea->user)->toBeinstanceOf(User::class);
});

// test('it can have steps',function(){
//     $idea = Idea::factory()->create();
//     expect($idea->steps)->toBeInstanceOf(Collection::class);
// })
