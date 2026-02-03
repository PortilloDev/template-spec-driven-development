<?php

use function Pest\Laravel\postJson;
use function Pest\Laravel\getJson;



it('can create a task', function () {
    postJson('/api/tasks', [
        'title' => 'Buy milk',
    ])->assertCreated()
      ->assertJson([
          'title' => 'Buy milk',
      ]);
});

it('can list tasks', function () {
    getJson('/api/tasks')
        ->assertOk();
});
