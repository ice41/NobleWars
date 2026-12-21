<?php
/**
 * Votação do próximo mundo (página vote.php).
 *
 * Cada pergunta tem 'key' única e opções com:
 *  - label: texto mostrado
 *  - config_key / config_value: valor aplicado à config do mundo quando o
 *    admin cria o mundo com as configurações votadas (vazio = só informativo).
 */
return [
    'polls' => [
        [
            'title' => 'Configurações do próximo mundo',
            'description' => 'Vota nas configurações que queres ver no próximo mundo. A opção mais votada em cada pergunta será aplicada quando o mundo for criado.',
            'questions' => [
                [
                    'key' => 'speed',
                    'label' => 'Velocidade do mundo',
                    'options' => [
                        ['key' => 'x1', 'label' => 'x1', 'config_key' => 'speed', 'config_value' => '1'],
                        ['key' => 'x5', 'label' => 'x5', 'config_key' => 'speed', 'config_value' => '5'],
                        ['key' => 'x10', 'label' => 'x10', 'config_key' => 'speed', 'config_value' => '10'],
                        ['key' => 'x100', 'label' => 'x100', 'config_key' => 'speed', 'config_value' => '100'],
                        ['key' => 'x500', 'label' => 'x500', 'config_key' => 'speed', 'config_value' => '500'],
                        ['key' => 'x1000', 'label' => 'x1000', 'config_key' => 'speed', 'config_value' => '1000'],
                        ['key' => 'x5000', 'label' => 'x5000', 'config_key' => 'speed', 'config_value' => '5000'],
                        ['key' => 'x10000', 'label' => 'x10000', 'config_key' => 'speed', 'config_value' => '10000'],
                        ['key' => 'x50000', 'label' => 'x50000', 'config_key' => 'speed', 'config_value' => '50000'],
                    ],
                ],
                [
                    'key' => 'movement_speed',
                    'label' => 'Velocidade das tropas',
                    'options' => [
                        ['key' => 'x1', 'label' => 'x1', 'config_key' => 'movement_speed', 'config_value' => '1'],
                        ['key' => 'x5', 'label' => 'x5', 'config_key' => 'movement_speed', 'config_value' => '5'],
                        ['key' => 'x10', 'label' => 'x10', 'config_key' => 'movement_speed', 'config_value' => '10'],
                        ['key' => 'x100', 'label' => 'x100', 'config_key' => 'movement_speed', 'config_value' => '100'],
                        ['key' => 'x500', 'label' => 'x500', 'config_key' => 'movement_speed', 'config_value' => '500'],
                        ['key' => 'x1000', 'label' => 'x1000', 'config_key' => 'movement_speed', 'config_value' => '1000'],
                    ],
                ],
                [
                    'key' => 'farm',
                    'label' => 'Fazenda (capacidade máxima)',
                    'options' => [
                        ['key' => '24000', 'label' => '24.000', 'config_key' => 'arr_farm', 'config_value' => '24000'],
                        ['key' => '50000', 'label' => '50.000', 'config_key' => 'arr_farm', 'config_value' => '50000'],
                        ['key' => '100000', 'label' => '100.000', 'config_key' => 'arr_farm', 'config_value' => '100000'],
                        ['key' => '150000', 'label' => '150.000', 'config_key' => 'arr_farm', 'config_value' => '150000'],
                        ['key' => '200000', 'label' => '200.000', 'config_key' => 'arr_farm', 'config_value' => '200000'],
                        ['key' => '300000', 'label' => '300.000', 'config_key' => 'arr_farm', 'config_value' => '300000'],
                        ['key' => '500000', 'label' => '500.000', 'config_key' => 'arr_farm', 'config_value' => '500000'],
                    ],
                ],
                [
                    'key' => 'storage',
                    'label' => 'Armazém (capacidade máxima)',
                    'options' => [
                        ['key' => '400000', 'label' => '400.000', 'config_key' => 'arr_maxstorage', 'config_value' => '400000'],
                        ['key' => '1000000', 'label' => '1.000.000', 'config_key' => 'arr_maxstorage', 'config_value' => '1000000'],
                        ['key' => '5000000', 'label' => '5.000.000', 'config_key' => 'arr_maxstorage', 'config_value' => '5000000'],
                        ['key' => '10000000', 'label' => '10.000.000', 'config_key' => 'arr_maxstorage', 'config_value' => '10000000'],
                        ['key' => '25000000', 'label' => '25.000.000', 'config_key' => 'arr_maxstorage', 'config_value' => '25000000'],
                        ['key' => '50000000', 'label' => '50.000.000', 'config_key' => 'arr_maxstorage', 'config_value' => '50000000'],
                        ['key' => '100000000', 'label' => '100.000.000', 'config_key' => 'arr_maxstorage', 'config_value' => '100000000'],
                    ],
                ],
                [
                    'key' => 'night_bonus',
                    'label' => 'Bónus noturno',
                    'options' => [
                        ['key' => 'yes', 'label' => 'Sim', 'config_key' => 'night_bonus', 'config_value' => '1'],
                        ['key' => 'no', 'label' => 'Não', 'config_key' => 'night_bonus', 'config_value' => '0'],
                    ],
                ],
                [
                    'key' => 'morale',
                    'label' => 'Moral',
                    'options' => [
                        ['key' => 'active', 'label' => 'Ativo', 'config_key' => 'morale_active', 'config_value' => '1'],
                        ['key' => 'inactive', 'label' => 'Inativo', 'config_key' => 'morale_active', 'config_value' => '0'],
                    ],
                ],
                [
                    'key' => 'starting_village',
                    'label' => 'Aldeia inicial',
                    'options' => [
                        ['key' => 'small', 'label' => 'Pequena', 'config_key' => 'villages_on_start', 'config_value' => '1'],
                        ['key' => 'medium', 'label' => 'Média', 'config_key' => 'villages_on_start', 'config_value' => '2'],
                        ['key' => 'large', 'label' => 'Grande', 'config_key' => 'villages_on_start', 'config_value' => '3'],
                        ['key' => 'maximum', 'label' => 'Máxima', 'config_key' => 'villages_on_start', 'config_value' => '4'],
                    ],
                ],
                [
                    'key' => 'archers',
                    'label' => 'Arqueiros / arqueiros a cavalo',
                    'options' => [
                        ['key' => 'active', 'label' => 'Ativo', 'config_key' => 'archer', 'config_value' => '1'],
                        ['key' => 'inactive', 'label' => 'Inativo', 'config_key' => 'archer', 'config_value' => '0'],
                    ],
                ],
                [
                    'key' => 'tribe_creation',
                    'label' => 'Criação de tribos',
                    'options' => [
                        ['key' => 'active', 'label' => 'Ativo', 'config_key' => 'create_ally', 'config_value' => '1'],
                        ['key' => 'inactive', 'label' => 'Inativo', 'config_key' => 'create_ally', 'config_value' => '0'],
                    ],
                ],
            ],
        ],
    ],
];
