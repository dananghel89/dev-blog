<?php

test('static pages render', function (string $route) {
    $this->get(route($route))->assertOk();
})->with(['about', 'contact']);

test('About shows the placeholder image until public/images/avatar.jpg exists', function () {
    $photo = public_path('images/avatar.jpg');
    $created = false;

    if (! is_file($photo)) {
        $this->get(route('about'))->assertOk()->assertSee(asset('images/placeholders/post-horizontal.svg'));

        file_put_contents($photo, 'test');
        $created = true;
    }

    try {
        $this->get(route('about'))->assertOk()->assertSee(asset('images/avatar.jpg'));
    } finally {
        if ($created) {
            unlink($photo);
        }
    }
});

test('About keeps the tech stack bar and adds the image section', function () {
    $this->get(route('about'))->assertOk()
        ->assertSee('sec-features', false)
        ->assertSee(asset('images/placeholders/post-vertical.svg'))
        ->assertSee('service-alt', false);
});

test('About no longer has the stack heading, the stats bar or the connect section', function () {
    $this->get(route('about'))->assertOk()
        ->assertDontSee('My Tech Stack')
        ->assertDontSee('Countries reached')
        ->assertDontSee('Years of experience')
        ->assertDontSee("Let's connect")
        ->assertDontSee('placeholders/avatar.svg');
});
