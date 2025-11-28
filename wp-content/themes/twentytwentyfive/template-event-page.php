<?php
/**
 * Template Name: Event Page
 * Description: Custom template untuk menampilkan daftar event
 */

// Data dummy events (hardcoded)
$events = array(
    array(
        'event_name' => 'Workshop Web Development',
        'event_date' => '2025-12-15',
        'event_location' => 'Jakarta Convention Center',
        'event_price' => 150000
    ),
    array(
        'event_name' => 'Music Festival 2025',
        'event_date' => '2025-12-20',
        'event_location' => 'Gelora Bung Karno',
        'event_price' => 500000
    ),
    array(
        'event_name' => 'Tech Conference Indonesia',
        'event_date' => '2026-01-10',
        'event_location' => 'Bali International Convention Centre',
        'event_price' => 300000
    )
);

// Handle sorting
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : '';

if ($sort_by == 'price_low') {
    usort($events, function($a, $b) {
        return $a['event_price'] - $b['event_price'];
    });
} elseif ($sort_by == 'price_high') {
    usort($events, function($a, $b) {
        return $b['event_price'] - $a['event_price'];
    });
}

get_header();
?>

<style>
    .event-page-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
    }
    
    .event-page-header {
        text-align: center;
        margin-bottom: 30px;
    }
    
    .event-page-header h1 {
        font-size: 2.5em;
        color: #333;
        margin-bottom: 15px;
    }
    
    .event-description {
        font-size: 1.1em;
        color: #666;
        margin-bottom: 30px;
    }
    
    .sort-container {
        margin-bottom: 30px;
        text-align: right;
    }
    
    .sort-container label {
        margin-right: 10px;
        font-weight: 600;
        color: #333;
    }
    
    .sort-container select {
        padding: 10px 15px;
        border: 2px solid #ddd;
        border-radius: 5px;
        font-size: 1em;
        cursor: pointer;
        background-color: white;
    }
    
    .sort-container select:hover {
        border-color: #0073aa;
    }
    
    .events-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }
    
    .event-card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .event-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 12px rgba(0, 0, 0, 0.15);
    }
    
    .event-banner {
        height: 150px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2em;
        font-weight: bold;
    }
    
    .event-card:nth-child(2) .event-banner {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    
    .event-card:nth-child(3) .event-banner {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    
    .event-content {
        padding: 20px;
    }
    
    .event-name {
        font-size: 1.4em;
        font-weight: 700;
        color: #333;
        margin-bottom: 15px;
    }
    
    .event-info {
        margin-bottom: 12px;
        color: #666;
        display: flex;
        align-items: flex-start;
        line-height: 1.6;
    }
    
    .event-info strong {
        color: #333;
        margin-right: 12px;
        min-width: 85px;
        flex-shrink: 0;
    }
    
    .event-info span {
        flex: 1;
    }
    
    .event-price {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 2px solid #f0f0f0;
    }
    
    .event-price .price-value {
        font-size: 1.5em;
        font-weight: 700;
        color: #0073aa;
    }
    
    .event-count-footer {
        text-align: center;
        margin-top: 40px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 10px;
    }
    
    .event-count-footer p {
        font-size: 1.2em;
        font-weight: 600;
        color: #0073aa;
        margin: 0;
    }
    
    @media (max-width: 768px) {
        .events-grid {
            grid-template-columns: 1fr;
        }
        
        .event-page-header h1 {
            font-size: 2em;
        }
        
        .sort-container {
            text-align: center;
        }
    }
</style>

<div class="event-page-container">
    <div class="event-page-header">
        <h1><?php the_title(); ?></h1>
        <p class="event-description">
            Temukan berbagai event menarik yang akan datang. Pilih event yang sesuai dengan minat Anda dan dapatkan pengalaman yang tak terlupakan!
        </p>
    </div>
    
    <div class="sort-container">
        <form method="GET" action="">
            <label for="sort">Sort by:</label>
            <select name="sort" id="sort" onchange="this.form.submit()">
                <option value="">-- Pilih Sorting --</option>
                <option value="price_low" <?php echo ($sort_by == 'price_low') ? 'selected' : ''; ?>>
                    Price (Low to High)
                </option>
                <option value="price_high" <?php echo ($sort_by == 'price_high') ? 'selected' : ''; ?>>
                    Price (High to Low)
                </option>
            </select>
        </form>
    </div>
    
    <div class="events-grid">
        <?php foreach ($events as $event): ?>
            <div class="event-card">
                <div class="event-banner">
                    <?php echo substr($event['event_name'], 0, 20); ?>
                </div>
                <div class="event-content">
                    <h2 class="event-name"><?php echo $event['event_name']; ?></h2>
                    
                    <div class="event-info">
                        <strong>📅 Date:</strong>
                        <span><?php echo date('d F Y', strtotime($event['event_date'])); ?></span>
                    </div>
                    
                    <div class="event-info">
                        <strong>📍 Location:</strong>
                        <span><?php echo $event['event_location']; ?></span>
                    </div>
                    
                    <div class="event-price">
                        <div class="event-info">
                            <strong>💰 Price:</strong>
                            <span class="price-value">Rp <?php echo number_format($event['event_price'], 0, ',', '.'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="event-count-footer">
        <p><?php echo do_shortcode('[simple_event_count]'); ?></p>
    </div>
</div>

<?php get_footer(); ?>
