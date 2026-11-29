<?php

use App\Http\Controllers\ApiChatController;

/**
 * Calls the controller's private cleanReply() helper.
 */
function cleanAiReply(string $content): string
{
    $method = new ReflectionMethod(ApiChatController::class, 'cleanReply');

    return $method->invoke(new ApiChatController, $content);
}

test('a normal reply is returned unchanged', function () {
    expect(cleanAiReply('Meeting Room 1 is free at 2 PM.'))->toBe('Meeting Room 1 is free at 2 PM.');
});

test('a full <think> block is removed', function () {
    expect(cleanAiReply('<think>The user wants a room...</think>Booked Meeting Room 2 for you.'))
        ->toBe('Booked Meeting Room 2 for you.');
});

test('leaked reasoning before a lone </think> tag is removed', function () {
    expect(cleanAiReply('Use natural language. Keep it to 1-2 sentences.</think>Hello! How can I help?'))
        ->toBe('Hello! How can I help?');
});

test('think tags are matched case-insensitively and across lines', function () {
    expect(cleanAiReply("<THINK>line one\nline two</THINK>\n  Done.  "))->toBe('Done.');
});

test('an empty reply falls back to a friendly message', function () {
    expect(cleanAiReply('<think>only reasoning</think>   '))->toBe('Sorry, I did not catch that. Could you rephrase?');
    expect(cleanAiReply(''))->toBe('Sorry, I did not catch that. Could you rephrase?');
});
