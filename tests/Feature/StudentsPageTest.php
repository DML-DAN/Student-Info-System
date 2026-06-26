<?php

test('students index page loads successfully', function () {
    $response = $this->get('/students');

    $response->assertStatus(200);
});
