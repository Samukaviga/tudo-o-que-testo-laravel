<?php

use function \Pest\Laravel\get;


test('the application returns a successful response', function () {
  
    //$response = $this->get('/');

    $response = get('/');

    $response->assertStatus(200);


});
