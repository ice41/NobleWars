<?php
/**
 * Pacotes da loja de sacos de ouro (shop.php).
 * Os índices têm de coincidir com os pacotes do ecrã PayPal do motor (PaypalScreen).
 */
return [
    'packages' => [
        ['id' => 'gold_200',  'gold' => 200,  'base' => 200,  'bonus' => 0,   'price' => '3.99',  'popular' => false, 'image' => 'product_01.png'],
        ['id' => 'gold_600',  'gold' => 600,  'base' => 500,  'bonus' => 20,  'price' => '9.99',  'popular' => false, 'image' => 'product_02.png'],
        ['id' => 'gold_1500', 'gold' => 1500, 'base' => 1000, 'bonus' => 50,  'price' => '19.99', 'popular' => true,  'image' => 'product_03.png'],
        ['id' => 'gold_5000', 'gold' => 5000, 'base' => 2500, 'bonus' => 100, 'price' => '49.99', 'popular' => false, 'image' => 'product_04.png'],
        ['id' => 'gold_8500', 'gold' => 8500, 'base' => 4000, 'bonus' => 112, 'price' => '79.99', 'popular' => false, 'image' => 'product_05.png'],
    ],
];
