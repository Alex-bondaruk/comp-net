<?php
/**
 * Головна сторінка магазину. Розмітка секцій — у inc/home.php.
 *
 * @package CompNet
 */

use function CompNet\Theme\render_categories;
use function CompNet\Theme\render_featured;
use function CompNet\Theme\render_hero;
use function CompNet\Theme\render_trust;

get_header();
?>
<main class="cn-home">
	<?php
	render_hero();
	render_categories();
	render_featured();
	render_trust();
	?>
</main>
<?php
get_footer();
