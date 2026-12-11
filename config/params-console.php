<?php

declare(strict_types=1);

use Klsoft\Yii3CmsDemoData\SeedDemoDataCommand;

return [
    'yiisoft/yii-console' => [
        'commands' => [
            'seed-demo-data' => SeedDemoDataCommand::class,
        ],
    ],
];
