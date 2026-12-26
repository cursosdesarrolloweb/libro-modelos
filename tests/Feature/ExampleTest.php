<?php

test('la portada muestra los pedidos', function () {
    $this->get('/')->assertRedirect('/orders');
});
