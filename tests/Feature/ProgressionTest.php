<?php

use App\Models\User;

function createProgressionUser(array $attributes = []): User
{
    return User::create(array_merge([
        'name' => 'Test player',
        'email' => 'player@example.test',
        'password' => bcrypt('test-password'),
    ], $attributes))->refresh();
}

it('persists the level, remaining XP and lifetime XP after an award', function (
    int $award,
    int $level,
    int $remaining
) {
    $user = createProgressionUser();

    $user->addXp($award);
    $user->refresh();

    expect($user->level)->toBe($level)
        ->and($user->xp)->toBe($remaining)
        ->and($user->total_xp)->toBe($award);
})->with([
    'one below level two' => [119, 1, 119],
    'exactly level two' => [120, 2, 0],
    'one above level two' => [121, 2, 1],
    'two levels in one award' => [265, 3, 1],
]);

it('keeps the previous balance when the player is ineligible', function () {
    $user = createProgressionUser(['eligible' => false, 'xp' => 19, 'total_xp' => 19]);

    $user->addXp(120);
    $user->refresh();

    expect($user->level)->toBe(1)
        ->and($user->xp)->toBe(19)
        ->and($user->total_xp)->toBe(19);
});

it('clears overflow at the level cap and ignores later awards', function () {
    config(['gamio.max_level' => 2]);
    $user = createProgressionUser();

    $user->addXp(125);
    $user->refresh();

    expect($user->level)->toBe(2)
        ->and($user->xp)->toBe(0)
        ->and($user->total_xp)->toBe(125);

    $user->addXp(100);
    $user->refresh();

    expect($user->level)->toBe(2)
        ->and($user->xp)->toBe(0)
        ->and($user->total_xp)->toBe(125);
});
