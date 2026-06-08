<?php

use Statamic\Fields\Field;
use Statamic\Fieldtypes\Bard;
use Statamic\Fieldtypes\Bard\Augmentor;

function augment(array $nodes): string
{
    $fieldtype = (new Bard)->setField(new Field('bard', ['type' => 'bard']));

    return (new Augmentor($fieldtype))->convertToHtml($nodes);
}

beforeEach(function () {
    config(['anchor-navigation.heading.levels' => [2]]);
});

it('adds a slugified id to configured heading levels', function () {
    expect(augment([heading(2, 'Hello World')]))
        ->toContain('<h2 id="hello-world">Hello World</h2>');
});

it('does not add an id to other heading levels', function () {
    expect(augment([heading(3, 'No Id Here')]))
        ->toContain('<h3>No Id Here</h3>')
        ->not->toContain('id=');
});

it('does not crash on an empty heading', function () {
    $html = augment([['type' => 'heading', 'attrs' => ['level' => 2]]]);

    expect($html)->toContain('<h2>')->not->toContain('id=');
});
