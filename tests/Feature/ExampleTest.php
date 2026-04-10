<?php

test('the admin login page is available', function () {
    $response = $this->get('/admin/login');

    $response->assertSuccessful();
});
