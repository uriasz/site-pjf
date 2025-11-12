<?php
header('Content-Type: text/html; charset=UTF-8');
/**
 * PACs de Juiz de Fora - Página Principal
 * Versão: 2.1 (Corrige exibição de notícias)
 * 
 * Sistema de navegação horizontal com 5 seções:
 * 1. Banner de apresentação
 * 2. Cards das PACs
 * 3. Mapa interativo
 * 4. Estatísticas
 * 5. Feed de notícias
 */

include_once 'includes/pac-data.php';

// Define a URL base do site dinamicamente
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$domainName = $_SERVER['HTTP_HOST'];
$base_url = $protocol . $domainName;
$share_image_url = $base_url . '/img/miniatura-share.png';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <!-- Metas Básicas -->
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>PAC - Programa de Acelera&ccedil;&atilde;o do Crescimento | Prefeitura de Juiz de Fora</title>
    
    <!-- Metas de SEO -->
    <meta name="description" content="Conhe&ccedil;a os Pontos de Atendimento ao Cidad&atilde;o (PACs) em Juiz de Fora. Encontre unidades, veja a localiza&ccedil;&atilde;o no mapa, hor&aacute;rios de funcionamento, servi&ccedil;os e not&iacute;cias sobre o Programa de Acelera&ccedil;&atilde;o do Crescimento.">
    <meta name="keywords" content="PAC, Programa de Acelera&ccedil;&atilde;o do Crescimento, Juiz de Fora, servi&ccedil;os p&uacute;blicos, atendimento ao cidad&atilde;o, prefeitura, pjf">
    <meta name="author" content="Prefeitura de Juiz de Fora (PJF)">
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow">
    <meta name="google-site-verification" content="d8CE2eCfunYxr5x5lvrKQ3hjh2wLBPto2j8tocMvgak" />
    <meta name="copyright" content="Copyright &#169; <?php echo date('Y'); ?> - Prefeitura de Juiz de Fora" />
    <link rel="canonical" href="<?php echo $base_url; ?>" />

    <!-- Metas para Redes Sociais (Open Graph para WhatsApp, Facebook, etc.) -->
    <meta property="og:title" content="PAC - Programa de Acelera&ccedil;&atilde;o do Crescimento - Prefeitura de Juiz de Fora" />
    <meta property="og:description" content="Conhe&ccedil;a os PACs em Juiz de Fora: localiza&ccedil;&atilde;o, servi&ccedil;os e not&iacute;cias sobre o Programa de Acelera&ccedil;&atilde;o do Crescimento na cidade." />
    <meta property="og:image" content="<?php echo $share_image_url; ?>" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:url" content="<?php echo $base_url; ?>" />
    <meta property="og:site_name" content="Prefeitura de Juiz de Fora" />
    <meta property="og:type" content="website" />
    <meta property="og-locale" content="pt_BR" />

    <!-- Metas de Contato e Localização -->
    <meta name="place:location:latitude" content="-21.758016"/>
    <meta name="place:location:longitude" content="-43.343320"/>
    <meta name="business:contact_data:street_address" content="Avenida Brasil, 2001"/>
    <meta name="business:contact_data:locality" content="Juiz de Fora-MG"/>
    <meta name="business:contact_data:postal_code" content="36060-010"/>
    <meta name="business:contact_data:country_name" content="Brasil"/>
    <meta name="business:contact_data:email" content="site@pjf.mg.gov.br"/>
    <meta name="business:contact_data:website" content="//www.pjf.mg.gov.br"/>
    
    <!-- Ícones e Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="//www.pjf.mg.gov.br/img2/selo/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192"  href="//www.pjf.mg.gov.br/img2/selo/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="//www.pjf.mg.gov.br/img2/selo/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="//www.pjf.mg.gov.br/img2/selo/favicon-16x16.png">
    <link rel="manifest" href="//www.pjf.mg.gov.br/manifest.json">
    <meta name="msapplication-TileColor" content="#34558b">
    <meta name="msapplication-TileImage" content="//www.pjf.mg.gov.br/img2/selo/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">

    <!-- Estilos -->
    <link rel="stylesheet" href="css/styles.css">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body>
    <!-- ==================== LOADING SCREEN ==================== -->
    <div class="loading-screen">
    <img src="img/logo-branca.png" alt="Prefeitura de Juiz de Fora" class="logo-animation">
    </div>

    <!-- ==================== HEADER FIXO ==================== -->
    <header class="site-header">
        <div class="header-container">
            <div class="logo-container">
                <a href="https://www.pjf.mg.gov.br" title="Prefeitura de Juiz de Fora">
                    <img src="img/logo-header.png" alt="Logo Prefeitura" class="header-logo">
                </a>
            </div>
            
            <!-- Menu Hambúrguer (Mobile) -->
            <button class="mobile-menu-toggle" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <nav class="main-nav">
                <ul>
                    <li><a href="#" data-section="0">In&iacute;cio</a></li>
                    <li><a href="#" data-section="1">Sobre</a></li>
                    <li><a href="#" data-section="2">Macrodrenagens</a></li>
                    <li><a href="#" data-section="3">Projetos</a></li>
                    <li><a href="#" data-section="4">Estat&iacute;sticas</a></li>
                    <li><a href="#" data-section="5">Not&iacute;cias</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- ==================== CONTAINER HORIZONTAL (5 SEÇÕES) ==================== -->
    <div class="horizontal-container">
        
        <!-- ==================== SEÇÃO 1: BANNER ==================== -->
        <section class="section banner-section">
            <div class="banner-content">
                <div class="banner-title-group">
                    <h1 class="banner-title-text">CONHE&Ccedil;A O</h1>
                    <img src="img/logo-pac.png" alt="Logo PAC Juiz de Fora" class="banner-title-logo">
                </div>
                <p>Projeto de Acelera&ccedil;&atilde;o do Crescimento.</p>
            </div>
            <div class="scroll-indicator">
                <span>Deslize para conhecer</span>
                <div class="arrow">&rarr;</div>
            </div>
        </section>

        <!-- ==================== SEÇÃO 2: SOBRE ==================== -->
        <section class="section about-section">
            <div class="about-container">
                <div class="about-header">
                    <h2>SOBRE<br><span>OS PACs</span></h2>
                </div>

                <div class="about-content">
                    <p class="about-intro">Entenda o que &eacute; uma PAC e qual o seu papel no atendimento ao cidad&atilde;o.</p>
                    
                    <div class="about-text">
                        <p>O Novo PAC &eacute; um programa de investimentos coordenado pelo governo federal, em parceria com o setor privado, estados, munic&iacute;pios e movimentos sociais. Todo o esfor&ccedil;o conjunto &eacute; para acelerar o crescimento econ&ocirc;mico e a inclus&atilde;o social, gerando emprego e renda, e reduzindo desigualdades sociais e regionais.</p>
                    </div>

                    <div class="about-cards">
                        <div class="about-card">
                            <h3>O que &eacute;?</h3>
                            <p>PACs re&uacute;nem servi&ccedil;os p&uacute;blicos para tornar o atendimento mais simples e acess&iacute;vel ao cidad&atilde;o.</p>
                        </div>
                        <div class="about-card">
                            <h3>Origem</h3>
                            <p>Vinculado ao Programa de Acelera&ccedil;&atilde;o do Crescimento (PAC), uma iniciativa federal voltada ao desenvolvimento e melhorias de infraestrutura.</p>
                        </div>
                        <div class="about-card">
                            <h3>Objetivo</h3>
                            <p>Facilitar acesso a servi&ccedil;os p&uacute;blicos, reduzir filas e ampliar a inclus&atilde;o no atendimento presencial.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== SEÇÃO 2: PACs ==================== -->
        <section class="section pacs-section">
            <!-- Marquee Vertical -->
            <div class="vertical-marquee">
                <div class="marquee-content">
                    <div><span>P</span><span>A</span><span>C</span><br><br>
						<span>P</span><span>A</span><span>C</span><br><br>
						<span>P</span><span>A</span><span>C</span><br><br>
					</div>
					
                    <div>
						<span>P</span><span>A</span><span>C</span><br><br>
						<span>P</span><span>A</span><span>C</span><br><br>
						<span>P</span><span>A</span><span>C</span><br><br>
					</div>
					<div><span>P</span><span>A</span><span>C</span><br><br>
						<span>P</span><span>A</span><span>C</span><br><br>
						<span>P</span><span>A</span><span>C</span><br><br>
					</div>
					
                    <div>
						<span>P</span><span>A</span><span>C</span><br><br>
						<span>P</span><span>A</span><span>C</span><br><br>
						<span>P</span><span>A</span><span>C</span>
					</div>
                </div>
            </div>

            <div class="pacs-container">
                <!-- Cards de PACs -->
                <div class="pacs-cards">
                    <?php foreach ($pacs as $key => $pac): ?>
                        <div class="card" data-pac="<?= $key ?>">
                            <a href="<?= $pac['url'] ?>" target="_blank" rel="noopener noreferrer" class="card-link">
                                <img src="<?= $pac['banner'] ?>" alt="<?= htmlspecialchars(html_entity_decode($pac['nome'], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>">
                                <h3><?= htmlspecialchars(html_entity_decode($pac['nome'], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?></h3>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Área de Informações -->
                <div class="pac-info">
                    <div class="info-content-wrapper">
                        <!-- Info Default -->
                        <div class="info-content active" id="default-info">
                            <h2>Conhe&ccedil;a as Unidades</h2>
                        </div>

                        <!-- Info de cada PAC -->
                        <?php foreach ($pacs as $key => $pac): ?>
                            <div class="info-content" id="<?= $key ?>-info">
                                <h2><?= htmlspecialchars(html_entity_decode($pac['nome'], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?></h2>
                                <p class="description"><?= htmlspecialchars(html_entity_decode($pac['descricao'], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?></p>
                                <a href="<?= $pac['url'] ?>" target="_blank" rel="noopener noreferrer" class="btn-brand">Visitar P&aacute;gina Oficial</a>
                          
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== SEÇÃO 3: MAPA & LOCALIZAÇÕES ==================== -->
        <section class="section map-section">
            <div class="map-wrapper">
                <div class="map-header">
                    <h2>ENCONTRE<br><span>OS PROJETOS</span></h2>
                    <p>Encontre a unidade mais pr&oacute;xima de voc&ecirc;</p>
                </div>

                <div class="map-content">
                    <!-- Lista de PACs -->
                    <div class="pac-list">
                        <div class="pac-list-header">
                            <h3>Unidades Dispon&iacute;veis</h3>
                            <span class="pac-count"><?= count($pacs) ?> PACs</span>
                        </div>
                        <div class="pac-list-scroll">
                            <?php foreach ($pacs as $key => $pac): ?>
                                <div class="pac-location-card" data-pac-id="<?= $key ?>" data-lat="<?= $pac['lat'] ?>" data-lng="<?= $pac['lng'] ?>" data-nome="<?= htmlspecialchars(html_entity_decode($pac['nome'], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>">
                                    <div class="location-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                        </svg>
                                    </div>
                                    <div class="location-info">
                                        <h3><?= htmlspecialchars(html_entity_decode($pac['nome'], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?></h3>
                                        <p class="address">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                                            </svg>
                                            <?= htmlspecialchars(html_entity_decode($pac['endereco'], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>
                                        </p>
                                        <p class="hours">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm4.2 14.2L11 13V7h1.5v5.2l4.5 2.7-.8 1.3z"/>
                                            </svg>
                                            <?= htmlspecialchars(html_entity_decode($pac['horario'], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>
                                        </p>
                                        <p class="phone">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                                            </svg>
                                            <?= htmlspecialchars(html_entity_decode($pac['contato'], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>
                                        </p>
                                        <a href="https://www.google.com/maps/dir/?api=1&destination=<?= $pac['lat'] ?>,<?= $pac['lng'] ?>" target="_blank" class="btn-directions">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M12 2L4.5 20.29l.71.71L12 18l6.79 3 .71-.71z"/>
                                            </svg>
                                            Como Chegar
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Mapa Leaflet -->
                    <div class="map-display">
                        <div id="leaflet-map"></div>
                        <div class="map-controls">
                            <button id="recenter-map" class="map-control-btn" title="Centralizar Mapa">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm8.94 3c-.46-4.17-3.77-7.48-7.94-7.94V1h-2v2.06C6.83 3.52 3.52 6.83 3.06 11H1v2h2.06c.46 4.17 3.77 7.48 7.94 7.94V23h2v-2.06c4.17-.46 7.48-3.77 7.94-7.94H23v-2h-2.06zM12 19c-3.87 0-7-3.13-7-7s3.13-7 7-7 7 3.13 7 7-3.13 7-7 7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dados das PACs para JavaScript -->
            <script>
                window.pacsLocations = <?= json_encode(array_values(array_map(function($key, $pac) {
                    return [
                        'id' => (string)$key,
                        'nome' => $pac['nome'],
                        'lat' => $pac['lat'],
                        'lng' => $pac['lng'],
                        'endereco' => $pac['endereco'],
                        'horario' => $pac['horario'],
                        'contato' => $pac['contato']
                    ];
                }, array_keys($pacs), $pacs)), JSON_UNESCAPED_UNICODE) ?>;
            </script>
        </section>

        <!-- ==================== SEÇÃO 4: ESTATÍSTICAS ==================== -->
        <section class="section stats-section">
            <div class="stats-container">
                <div class="stats-header">
                    <h2>NOSSAS<br><span>ESTAT&Iacute;STICAsS</span></h2>
                    <p>N&uacute;meros que demonstram o impacto das PACs na cidade</p>
                </div>
                
                <div class="stats-grid">
                    <?php foreach ($estatisticas as $index => $stat): ?>
                        <div class="stat-card" style="animation-delay: <?= $index * 0.1 ?>s">
                            <div class="stat-icon <?= $stat['icone'] ?>">
                                <?php
                                $icones = [
                                    'building' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 7V3H2v18h20V7H12zM6 19H4v-2h2v2zm0-4H4v-2h2v2zm0-4H4V9h2v2zm0-4H4V5h2v2zm4 12H8v-2h2v2zm0-4H8v-2h2v2zm0-4H8V9h2v2zm0-4H8V5h2v2zm10 12h-8v-2h2v-2h-2v-2h2v-2h-2V9h8v10zm-2-8h-2v2h2v-2zm0 4h-2v2h2v-2z"/></svg>',
                                    'users' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>',
                                    'star' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>',
                                    'service' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z"/></svg>',
                                    'clock' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>',
                                    'computer' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M20 18c1.1 0 1.99-.9 1.99-2L22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2H0v2h24v-2h-4zM4 6h16v10H4V6z"/></svg>'
                                ];
                                echo $icones[$stat['icone']];
                                ?>
                            </div>
                            <div class="stat-number counter" data-target="<?= htmlspecialchars($stat['numero']) ?>"><?= htmlspecialchars($stat['numero']) ?></div>
                            <div class="stat-unit"><?= htmlspecialchars(html_entity_decode($stat['unidade'], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="stat-description"><?= htmlspecialchars(html_entity_decode($stat['descricao'], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- ==================== SEÇÃO 5: FEED DE NOTÍCIAS ==================== -->
        <section class="section news-feed-section">
            <div class="news-feed-container">
                <div class="news-feed-title">
                    <h2>FEED DE<br><span>NOT&Iacute;CIAS</span></h2>
                </div>

                <div class="news-scroll-wrapper">
                    <div class="news-scroll-container">
                        <?php
                        @include_once($_SERVER['DOCUMENT_ROOT'] . '/noticias/db.php');

                        $numero_noticias = "8";
                        $palavraChave = "Programa de Acelera";
                        $usando_mockup = false;

                        // Tenta buscar no banco de dados
                        if (isset($conn)) {
                            $busca = "
                                SELECT n.idnoticia, n.assunto, n.descricao, n.data, n.foto
                                FROM noticias n
                                JOIN tiponot t ON n.idtipo = t.idtipo
                                WHERE (n.assunto LIKE '%$palavraChave%' OR n.descricao LIKE '%$palavraChave%')
                                ORDER BY STR_TO_DATE(CONCAT(n.data, ' ', n.hora), '%d/%m/%Y %H:%i') DESC, n.idnoticia DESC
                                LIMIT 0, $numero_noticias
                            ";

                            $resultado = mysqli_query($conn, $busca);
                            if ($resultado && mysqli_num_rows($resultado) > 0) {
                                while ($dados = mysqli_fetch_array($resultado)) {
                                    $imagem_final = !empty($dados["foto"]) ? "/noticias/arquivo/" . $dados["foto"] : "https://via.placeholder.com/450x400/cccccc/ffffff?text=Sem+Imagem";
                                    
                                    // Limpa o texto de tags HTML
                                    $texto_limpo = strip_tags($dados["descricao"]);
                                    $titulo_noticia = mb_substr($texto_limpo, 0, 100, 'UTF-8') . (mb_strlen($texto_limpo) > 100 ? '...' : '');

                                    echo '
                                    <div class="news-card">
                                        <a href="https://www.pjf.mg.gov.br/noticias/view.php?idnoticia=' . $dados["idnoticia"] . '" target="_blank" rel="noopener noreferrer">
                                            <img src="' . htmlspecialchars($imagem_final) . '" alt="' . htmlspecialchars(html_entity_decode($titulo_noticia, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') . '">
                                            <div class="news-card-overlay">
                                                <div class="overlay-content">
                                                    <span class="news-date">' . htmlspecialchars(html_entity_decode($dados["data"], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') . '</span>
                                                    <h3 class="news-title">' . htmlspecialchars(html_entity_decode($titulo_noticia, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') . '</h3>
                                                    <p class="news-summary" style="display:none;"></p>
                                                </div>
                                            </div>
                                        </a>
                                    </div>';
                                }
                            } else {
                                $usando_mockup = true;
                            }
                        } else {
                            $usando_mockup = true;
                        }

                        // Fallback para mockups
                        if ($usando_mockup) {
                            foreach ($noticias_mockup as $noticia) {
                                // Limpa o texto de tags HTML
                                $texto_limpo = strip_tags($noticia["descricao"]);
                                $titulo_noticia = mb_substr($texto_limpo, 0, 100, 'UTF-8') . (mb_strlen($texto_limpo) > 100 ? '...' : '');
                                
                                echo '
                                <div class="news-card">
                                    <a href="https://www.pjf.mg.gov.br/noticias/view.php?idnoticia=' . $noticia["idnoticia"] . '" target="_blank" rel="noopener noreferrer">
                                        <img src="' . htmlspecialchars($noticia["foto"]) . '" alt="' . htmlspecialchars(html_entity_decode($titulo_noticia, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') . '">
                                        <div class="news-card-overlay">
                                            <div class="overlay-content">
                                                <span class="news-date">' . htmlspecialchars(html_entity_decode($noticia["data"], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') . '</span>
                                                <h3 class="news-title">' . htmlspecialchars(html_entity_decode($titulo_noticia, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8') . '</h3>
                                                <p class="news-summary" style="display:none;"></p>
                                            </div>
                                        </div>
                                    </a>
                                </div>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- ==================== BARRA DE NAVEGAÇÃO INFERIOR ==================== -->
    <nav class="bottom-nav">
        <div class="nav-dots">
            <button class="nav-dot active" data-section="0" title="In&iacute;cio">
                <span class="dot"></span>
                <span class="nav-label">In&iacute;cio</span>
            </button>
            <button class="nav-dot" data-section="1" title="Sobre">
                <span class="dot"></span>
                <span class="nav-label">Sobre</span>
            </button>
            <button class="nav-dot" data-section="2" title="PACs">
                <span class="dot"></span>
                <span class="nav-label">PACs</span>
            </button>
            <button class="nav-dot" data-section="3" title="Mapa">
                <span class="dot"></span>
                <span class="nav-label">Mapa</span>
            </button>
            <button class="nav-dot" data-section="4" title="Estat&iacute;sticas">
                <span class="dot"></span>
                <span class="nav-label">Estat&iacute;sticas</span>
            </button>
            <button class="nav-dot" data-section="5" title="Not&iacute;cias">
                <span class="dot"></span>
                <span class="nav-label">Not&iacute;cias</span>
            </button>
        </div>
    </nav>

    <!-- Script Principal -->
    <script src="js/main.js"></script>
</body>
</html>