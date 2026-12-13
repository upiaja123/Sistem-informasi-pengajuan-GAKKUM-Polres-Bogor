<?php

test('public home page renders official service information', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('SATLANTAS POLRES BOGOR')
        ->assertSee('Ajukan Permohonan')
        ->assertSee('Masuk');
});
