<?php

use Laravel\Ai\Embeddings;
use OiLab\OiLaravelRaggable\Embedders\LaravelAiEmbedder;

/**
 * The rest of the suite runs on the FakeEmbedder, so these tests are the only
 * place the real Laravel AI SDK integration is exercised: they break if the SDK
 * changes the Embeddings entry point or the response shape the embedder reads.
 */
beforeEach(function () {
    config()->set('oi-laravel-raggable.embedding.provider', 'openai');
    config()->set('oi-laravel-raggable.embedding.model', 'text-embedding-3-small');
});

it('turns texts into vectors through the laravel ai sdk', function () {
    Embeddings::fake([
        [[0.1, 0.2, 0.3], [0.4, 0.5, 0.6]],
    ]);

    $result = (new LaravelAiEmbedder)->embed(['a cat', 'a dog']);

    expect($result->vectors)->toBe([[0.1, 0.2, 0.3], [0.4, 0.5, 0.6]])
        ->and($result->provider)->toBe('openai')
        ->and($result->model)->toBe('text-embedding-3-small');
});

it('passes the configured provider and model to the sdk', function () {
    Embeddings::fake();

    (new LaravelAiEmbedder)->embed(['a cat']);

    Embeddings::assertGenerated(fn ($prompt) => $prompt->inputs === ['a cat']
        && $prompt->model === 'text-embedding-3-small');
});

it('does not call the sdk for an empty input list', function () {
    Embeddings::fake()->preventStrayEmbeddings();

    $result = (new LaravelAiEmbedder)->embed([]);

    expect($result->vectors)->toBe([]);
});
