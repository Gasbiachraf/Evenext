<?php

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'attendee',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('home', absolute: false));
});

test('nobody can register as an admin', function () {
    $this->post('/register', [
        'name' => 'Intruder', 'email' => 'x@example.com', 'password' => 'password', 'password_confirmation' => 'password', 'role' => 'admin',
    ])->assertSessionHasErrors('role');

    $this->assertGuest();
});
