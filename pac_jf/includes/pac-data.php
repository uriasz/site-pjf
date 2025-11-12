<?php
// GARANTA QUE ESTE ARQUIVO SEJA SALVO COM CODIFICAÇÃO UTF-8

// Array das PACs (Macrodrenagens) - mantido intacto
$pacs = [
    'pac-industrial' => [
        'nome' => 'PAC Bairro Industrial',
        'banner' => 'img/banner-bairro-industrial.png',
        'url' => 'https://pjf.mg.gov.br/PAC-BairroIndustrial/',
        'descricao_curta' => 'Unidade especializada para empresários',
        'descricao' => 'Focada no atendimento empresarial, a PAC Bairro Industrial oferece suporte completo para empreendedores, desde a abertura de empresas até consultorias especializadas.',
        'endereco' => 'Avenida Juscelino Kubitscheck, 900, Distrito Industrial - Juiz de Fora/MG',
        'horario' => 'Segunda a sexta: 09h às 18h',
        'contato' => '(32) 3690-4567',
        'lat' => -21.679692,
        'lng' => -43.444306,
        'servicos' => ['Abertura de empresas','Licenças comerciais','Consultoria SEBRAE','Incentivos fiscais'],
        
    ],
	
    'pac-santa-luzia' => [
        'nome' => 'PAC Santa Luzia',
        'banner' => 'img/banner-santa-luzia.jpg',
        'url' => 'https://pjf.mg.gov.br/PAC-BairroSantaLuzia/',
        'descricao_curta' => 'Atendimento à região sudeste da cidade',
        'descricao' => 'A PAC Santa Luzia foi posicionada para atender a todos os bairros da região sudeste, com estrutura completa e equipe capacitada para melhor servir o cidadão.',
        'endereco' => 'Avenida Ibitiguaia, 550, Santa Luzia - Juiz de Fora/MG',
        'horario' => 'Segunda a sexta: 08h às 17h',
        'contato' => '(32) 3690-1122',
        'lat' => -21.793117,
        'lng' => -43.347988,
        'servicos' => ['Emissão de documentos','Serviços de saúde','Assistência social','Cadastro Único'],
        
    ]
];

// Array separado para os projetos do mapa
$projetos = [
    [
        'nome' => 'Construção de Espaço Esportivo Comunitário no Bairro Amazônia',
        'objetivo' => 'Promover a prática de atividades físicas e o lazer, além de fortalecer o convívio social em áreas de vulnerabilidade.',
        'itens_incluidos' => [
            'Campo de futebol com grama sintética',
            'Meia quadra esportiva',
            'Pista de caminhada',
            'Parque infantil'
        ],
        'localizacao' => 'Rua Jequitibá, Bairro Amazônia, Juiz de Fora - MG, CEP 36083-060',
        'valor_investimento' => '1.200.869,33',
        'lat' => -21.7642,
        'lng' => -43.3502
    ]
];

// Mockup de notícias (caso não haja conexão com o banco de dados)
$noticias_mockup = [
    [
        'idnoticia' => 1001,
        'assunto' => 'Programa de Aceleração de Obras amplia atendimento nas PACs de Juiz de Fora',
        'descricao' => 'A Prefeitura de Juiz de Fora anuncia a ampliação do horário de atendimento em todas as unidades das PACs. A medida faz parte do Programa de Aceleração e visa reduzir filas e melhorar a experiência dos cidadãos. As mudanças começam a valer a partir do próximo mês.',
        'data' => '15/10/2025',
        'foto' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=450&h=400&fit=crop'
    ],
    [
        'idnoticia' => 1002,
        'assunto' => 'PAC Santa Luzia é inaugurada com estrutura moderna',
        'descricao' => 'Foi inaugurada nesta semana a PAC Santa Luzia, que traz tecnologia de ponta e atendimento totalmente digitalizado. Os cidadãos poderão agendar serviços pelo aplicativo e realizar diversas consultas online.',
        'data' => '12/10/2025',
        'foto' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=450&h=400&fit=crop'
    ]
];

// Estatísticas do sistema PAC

$estatisticas = [
    [
        'numero' => '556395276',
        'unidade' => 'Reais',
        'descricao' => 'Valor total investido pelo PAC na cidade',
        'icone' => 'building'
    ],
    [
        'numero' => '0',
        'unidade' => 'Vidas',
        'descricao' => 'Número de vidas diretamente impactadas',
        'icone' => 'users'
    ],
    [
        'numero' => '0',
        'unidade' => 'Equipamentos',
        'descricao' => 'Equipamentos públicos entregues ou em obra',
        'icone' => 'service'
    ],
    [
        'numero' => '0',
        'unidade' => 'Projetos',
        'descricao' => 'Estatística sobre a condução dos projetos',
        'icone' => 'star'
    ]
];
?>