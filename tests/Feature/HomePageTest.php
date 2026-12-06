<?php

test('home page opens successfully', function () {
    $response = $this->get('/');
    $response->assertStatus(200);
});