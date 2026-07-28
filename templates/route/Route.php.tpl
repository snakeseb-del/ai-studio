<?php

return [
    'path' => '/{{SLUG}}',
    'method' => 'GET',
    'handler' => function () {
        return ['message' => '{{NAME}} route'];
    },
];
