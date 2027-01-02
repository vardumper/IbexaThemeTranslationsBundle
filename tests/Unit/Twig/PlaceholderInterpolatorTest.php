<?php

declare(strict_types=1);

use vardumper\IbexaThemeTranslationsBundle\Twig\PlaceholderInterpolator;

uses(PHPUnit\Framework\TestCase::class);

function interpolator(): PlaceholderInterpolator
{
    return new PlaceholderInterpolator();
}

it('returns values without placeholders unchanged', function () {
    expect(interpolator()->interpolate('Hello', ['name' => 'World']))->toBe('Hello');
});

it('substitutes a simple variable', function () {
    expect(interpolator()->interpolate('Hello {{ name }}!', ['name' => 'World']))->toBe('Hello World!');
});

it('substitutes variables without inner whitespace', function () {
    expect(interpolator()->interpolate('Hello {{name}}!', ['name' => 'World']))->toBe('Hello World!');
});

it('substitutes dotted paths into arrays', function () {
    expect(interpolator()->interpolate('Hello {{ user.name }}!', ['user' => ['name' => 'World']]))->toBe('Hello World!');
});

it('substitutes bracket indexes and quoted keys', function () {
    expect(interpolator()->interpolate(
        '{{ items[0] }} / {{ user[\'name\'] }} / {{ user["name"] }}',
        ['items' => ['first'], 'user' => ['name' => 'World']],
    ))->toBe('first / World / World');
});

it('substitutes nested paths', function () {
    expect(interpolator()->interpolate(
        '{{ order.items[1].title }}',
        ['order' => ['items' => [['title' => 'A'], ['title' => 'B']]]],
    ))->toBe('B');
});

it('substitutes public object properties and getters', function () {
    $user = new class () {
        public string $name = 'World';

        public function getRole(): string
        {
            return 'admin';
        }
    };

    expect(interpolator()->interpolate('{{ user.name }} ({{ user.role }})', ['user' => $user]))->toBe('World (admin)');
});

it('stringifies numbers, booleans and null like Twig', function () {
    expect(interpolator()->interpolate(
        '{{ count }} {{ price }} {{ active }}|{{ inactive }}|{{ missing }}',
        ['count' => 42, 'price' => 1.5, 'active' => true, 'inactive' => false, 'missing' => null],
    ))->toBe('42 1.5 1||');
});

it('leaves unknown variables untouched', function () {
    expect(interpolator()->interpolate('Hello {{ name }}!', []))->toBe('Hello {{ name }}!');
});

it('leaves paths that break midway untouched', function () {
    expect(interpolator()->interpolate('{{ user.name }}', ['user' => []]))->toBe('{{ user.name }}');
    expect(interpolator()->interpolate('{{ user.name.first }}', ['user' => ['name' => 'World']]))->toBe('{{ user.name.first }}');
});

it('leaves non-printable values untouched', function () {
    expect(interpolator()->interpolate('{{ items }}', ['items' => ['a']]))->toBe('{{ items }}');
});

it('does not evaluate Twig expressions, filters or function calls', function () {
    $context = ['name' => 'World'];

    expect(interpolator()->interpolate('{{ name|upper }}', $context))->toBe('{{ name|upper }}');
    expect(interpolator()->interpolate("{{ dump(name) }}", $context))->toBe("{{ dump(name) }}");
    expect(interpolator()->interpolate('{{ name ~ "!" }}', $context))->toBe('{{ name ~ "!" }}');
    expect(interpolator()->interpolate('{{ 42 }}', $context))->toBe('{{ 42 }}');
});

it('substitutes every occurrence of a placeholder', function () {
    expect(interpolator()->interpolate('{{ name }} & {{ name }}', ['name' => 'World']))->toBe('World & World');
});
