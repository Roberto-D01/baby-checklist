<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChecklistController extends Controller
{
    public function index()
    {
        $checklist = $this->getChecklistData();
        return view('checklist.index', compact('checklist'));
    }

    private function getChecklistData()
    {
        return [
            'urgent' => [
                'title' => 'URGENTE - Ter antes do nascimento',
                'subtitle' => 'Itens obrigatórios para os primeiros dias',
                'icon' => '🚨',
                'color' => 'urgent',
                'categories' => [
                    [
                        'name' => '🏥 Maternidade',
                        'items' => [
                            ['name' => 'Saída maternidade', 'in_cart' => false],
                            ['name' => 'Fraldas RN e P (pelo menos 2 pacotes)', 'in_cart' => false],
                            ['name' => 'Kit higiene viagem (álcool 70%, lenços, pomada)', 'in_cart' => false],
                        ]
                    ],
                    [
                        'name' => '🚗 Transporte (OBRIGATÓRIO por lei)',
                        'items' => [
                            ['name' => 'Bebê conforto - obrigatório para sair da maternidade', 'in_cart' => false],
                            ['name' => 'Bolsa maternidade', 'in_cart' => false],
                        ]
                    ],
                    [
                        'name' => '🛏️ Quarto do Bebê - Básico',
                        'items' => [
                            ['name' => 'Berço', 'in_cart' => true],
                            ['name' => 'Colchão antialérgico e impermeável', 'in_cart' => true],
                            ['name' => 'Lençol, fronha e manta (pelo menos 2 jogos)', 'in_cart' => false],
                            ['name' => 'Abajur ou luz noturna', 'in_cart' => false],
                        ]
                    ],
                    [
                        'name' => '🧼 Higiene Essencial',
                        'items' => [
                            ['name' => 'Banheira', 'in_cart' => false],
                            ['name' => 'Toalhas com capuz (2-3)', 'in_cart' => true],
                            ['name' => 'Sabonete líquido e shampoo neutro', 'in_cart' => false],
                            ['name' => 'Fraldas descartáveis (estoque inicial)', 'in_cart' => false],
                            ['name' => 'Pomada para assaduras', 'in_cart' => false],
                            ['name' => 'Tesourinha de unha', 'in_cart' => false],
                            ['name' => 'Soro fisiológico e aspirador nasal', 'in_cart' => false],
                        ]
                    ],
                    [
                        'name' => '👶 Roupinhas (tamanhos RN e P)',
                        'items' => [
                            ['name' => '8 bodies de manga curta', 'in_cart' => false],
                            ['name' => '8 bodies de manga longa (março pode esfriar)', 'in_cart' => false],
                            ['name' => '6 macacões longos', 'in_cart' => false],
                            ['name' => '6 calças tipo mijão', 'in_cart' => false],
                            ['name' => '6 pares de meias', 'in_cart' => false],
                            ['name' => '2 touquinhas e 2 luvinhas', 'in_cart' => false],
                            ['name' => '3 mantinhas ou cueiros', 'in_cart' => false],
                        ]
                    ],
                    [
                        'name' => '🍼 Alimentação',
                        'items' => [
                            ['name' => 'Mamadeira Philips Avent', 'in_cart' => true],
                            ['name' => 'Bomba de sucção de leite', 'in_cart' => true],
                            ['name' => 'Escovinha para mamadeiras', 'in_cart' => false],
                            ['name' => 'Babadores (pelo menos 6)', 'in_cart' => false],
                        ]
                    ],
                ]
            ],
            'essential' => [
                'title' => 'ESSENCIAL - Primeiros 2 meses',
                'subtitle' => 'Importante ter logo, mas pode comprar nas primeiras semanas',
                'icon' => '⭐',
                'color' => 'essential',
                'categories' => [
                    [
                        'name' => '🏠 Quarto',
                        'items' => [
                            ['name' => 'Cômoda', 'in_cart' => true],
                            ['name' => 'Guarda-roupa', 'in_cart' => true],
                            ['name' => 'Protetor de colchão', 'in_cart' => false],
                        ]
                    ],
                    [
                        'name' => '🧸 Conforto',
                        'items' => [
                            ['name' => 'Móbile para berço', 'in_cart' => false],
                            ['name' => 'Termômetro de ambiente', 'in_cart' => false],
                            ['name' => 'Babá eletrônica', 'in_cart' => true],
                        ]
                    ],
                    [
                        'name' => '🚼 Cuidados',
                        'items' => [
                            ['name' => 'Kit de higiene (potes, cotonetes, pente, escovinha)', 'in_cart' => false],
                            ['name' => 'Paninhos de boca e fraldinhas de ombro', 'in_cart' => false],
                            ['name' => 'Termômetro digital corporal', 'in_cart' => false],
                        ]
                    ],
                    [
                        'name' => '🚗 Passeio',
                        'items' => [
                            ['name' => 'Carrinho de bebê', 'in_cart' => false],
                        ]
                    ],
                    [
                        'name' => '🍼 Alimentação Extra',
                        'items' => [
                            ['name' => 'Esterilizador de mamadeiras', 'in_cart' => false],
                            ['name' => 'Escorredor de mamadeiras', 'in_cart' => false],
                            ['name' => 'Potinhos para leite materno', 'in_cart' => false],
                        ]
                    ],
                ]
            ],
            'complementary' => [
                'title' => 'COMPLEMENTAR - Compre conforme a necessidade',
                'subtitle' => 'Útil mas não urgente - pode adquirir nos primeiros meses',
                'icon' => '💙',
                'color' => 'complementary',
                'categories' => [
                    [
                        'name' => '🎨 Decoração',
                        'items' => [
                            ['name' => 'Kit berço decorativo', 'in_cart' => false],
                        ]
                    ],
                    [
                        'name' => '🧼 Higiene Extra',
                        'items' => [
                            ['name' => 'Toalhas extras', 'in_cart' => false],
                            ['name' => 'Aspirador nasal elétrico', 'in_cart' => false],
                        ]
                    ],
                    [
                        'name' => '🚗 Passeio Extra',
                        'items' => [
                            ['name' => 'Capa de chuva e mosquiteiro para carrinho', 'in_cart' => false],
                            ['name' => 'Protetor solar de carrinho', 'in_cart' => false],
                            ['name' => 'Lençol e mantinha de passeio', 'in_cart' => false],
                        ]
                    ],
                    [
                        'name' => '🍽️ Alimentação Futura',
                        'items' => [
                            ['name' => 'Bolsas térmicas', 'in_cart' => false],
                            ['name' => 'Cadeira de alimentação (só após 6 meses)', 'in_cart' => false],
                        ]
                    ],
                    [
                        'name' => '🔒 Segurança (para quando o bebê começar a engatinhar)',
                        'items' => [
                            ['name' => 'Protetores de tomada e quinas', 'in_cart' => false],
                            ['name' => 'Travas de gaveta', 'in_cart' => false],
                        ]
                    ],
                ]
            ],
        ];
    }
}
