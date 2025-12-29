<?php



test('testando codigo 200')->get('/')->assertOk();


test('testando codigo 404', function () {

    $response = $this->get('/not-exists');

    $response->assertNotFound();

});
