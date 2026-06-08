<?php

use Statamic\Facades\Blueprint;
use Statamic\Facades\Collection;
use Statamic\Facades\Entry;
use Statamic\Testing\Concerns\PreventsSavingStacheItemsToDisk;
use VV\AnchorNavigation\Tags\AnchorNavigation;

uses(PreventsSavingStacheItemsToDisk::class);

function tag(array $params, array $context = ['id' => 'test-entry']): AnchorNavigation
{
    $tag = new AnchorNavigation;
    $tag->setContext($context);
    $tag->setParameters($params);

    return $tag;
}

beforeEach(function () {
    config(['anchor-navigation.heading.levels' => [2]]);

    $blueprint = Blueprint::makeFromFields(['bard' => ['type' => 'bard']])->setHandle('page');
    Blueprint::shouldReceive('in')->andReturn(collect(['page' => $blueprint]));

    Collection::make('pages')->save();

    Entry::make()
        ->id('test-entry')
        ->collection('pages')
        ->data(['bard' => [
            heading(2, 'First Section'),
            heading(3, 'Ignored Level'),
            heading(2, 'Second Section'),
        ]])
        ->save();
});

it('collects only configured headings with id, headline and level', function () {
    expect(array_values(tag(['from' => 'bard'])->index()))->toBe([
        ['id' => 'first-section', 'headline' => 'First Section', 'level' => 2],
        ['id' => 'second-section', 'headline' => 'Second Section', 'level' => 2],
    ]);
});

it('counts only configured headings', function () {
    expect(tag(['from' => 'bard'])->count())->toBe(2);
});

it('returns null when field handle is missing', function () {
    expect(tag([])->index())->toBeNull();
});

it('can target an explicit entry', function () {
    $headings = tag(['from' => 'bard', 'entry' => Entry::find('test-entry')], [])->index();

    expect($headings)->toHaveCount(2);
});
