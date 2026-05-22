<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Global trading firm powered by cutting-edge research and world-class technology. Bringing together brilliant minds in quant research, tech, and trading.">
    <meta name="keywords" content="investment firm, quantitative trading, risk management, research analytics, careers">
    <meta property="og:title" content="<?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Stenoa-Capital | TradeFirm – Where Collaboration Fuels Innovation'; ?>">
    <meta property="og:description" content="Global trading firm powered by cutting-edge research environment and world-class technology backbone.">
    <meta property="og:type" content="website">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Stenoa-Capital | TradeFirm – Where Collaboration Fuels Innovation'; ?></title>

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts: Oswald, Inter, Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo isset($base_path) ? $base_path : ''; ?>assets/css/style.css">
    <?php if (isset($extra_css)): ?>
        <?php foreach ($extra_css as $css_file): ?>
            <link rel="stylesheet" href="<?php echo (isset($base_path) ? $base_path : '') . $css_file; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
