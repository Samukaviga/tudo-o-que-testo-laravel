<?php

use App\Mail\WelcomeEmail;
use App\Models\User;



test('an email was sent', function () {

    Mail::fake();

    $user = User::factory()->create();

    $this->post(route('sending-email', $user))->assertOk();


    Mail::assertSent(WelcomeEmail::class);

});


test('an email was sent to user:x', function () {

    Mail::fake();

    $user = User::factory()->create();

    $this->post(route('sending-email', $user))->assertOk();

    Mail::assertSent(WelcomeEmail::class, function (WelcomeEmail $email) use($user) {

       return $email->hasTo($user->email);

    });

});

test('email subject should contain the user name', function () {

    $user = User::factory()->create();

    $email = new WelcomeEmail($user);

    expect($email)->assertHasSubject('Thank you ' .  $user->name);

});

test('email content should contain user email with a text', function () {


    $user = User::factory()->create();

    $email = new WelcomeEmail($user);

    expect($email)->assertSeeInHtml('Confirmando que o seu email é: ' . $user->email);


});

