<?php

use App\Mail\PasswordResetCode;

test('the reset email has the right subject', function () {
    (new PasswordResetCode('123456', 'Aisyah', 15))->assertHasSubject('Your LATARSMART PA password reset code');
});

test('the reset email shows the code, the name and the expiry time', function () {
    $mail = new PasswordResetCode('482913', 'Aisyah', 15);

    $mail->assertSeeInHtml('482913')
        ->assertSeeInHtml('Hi Aisyah')
        ->assertSeeInHtml('expires in 15 minutes')
        ->assertSeeInText('482913');
});

test('the reset email escapes the user name', function () {
    (new PasswordResetCode('111111', '<b>Bold</b>', 15))->assertDontSeeInHtml('<b>Bold</b>', false);
});
