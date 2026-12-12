<?php
/**
 * Madinah section – brochure pages 2 to 11.
 *
 * @package qinwan
 */

defined( 'ABSPATH' ) || exit;
get_header();
$chapters = array(
	'peace'     => 'A peace beyond words',
	'blessings' => 'Blessings',
	'pathways'  => 'Pathways',
	'stone'     => 'Black basalt',
	'oasis'     => 'The oasis',
	'wells'     => 'Palm groves & wells',
	'discover'  => 'Discover',
	'uhud'      => 'Mount Uhud',
	'welcome'   => 'A welcoming city',
);
?>
<main id="main">

	<!-- p.2 -->
	<section class="band" aria-labelledby="madinah-title">
		<div class="media"><?php echo qw_img( 'madinah-dawn-mountains', 'Madinah at dawn: the lights of the city and the Prophet’s Mosque beyond the mountains and low clouds', '100vw', true, '50% 70%' ); // phpcs:ignore ?></div>
		<div class="band-copy">
			<nav class="crumbs" aria-label="Breadcrumb" style="color:rgba(255,255,255,.7);display:flex;justify-content:center"><ol><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li><li aria-current="page">Madinah</li></ol></nav>
			<span class="eyebrow">Madinah, a city unlike any other</span>
			<h1 class="title" id="madinah-title" style="color:#fff">There are places you visit.<em>And places your soul longs for.</em></h1>
			<p>Madinah is no ordinary city. It is where faith finds peace, where hearts find belonging, and where every farewell carries the hope of returning. A city loved by millions. A city unlike any other.</p>
		</div>
	</section>

	<nav class="subnav" aria-label="Chapters">
		<ol>
			<?php foreach ( $chapters as $id => $label ) : ?>
				<li><a href="#<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></a></li>
			<?php endforeach; ?>
		</ol>
	</nav>

	<!-- p.3 Serenity -->
	<section class="section" id="peace" aria-labelledby="peace-title">
		<div class="wrap split split--rev">
			<div class="media arch reveal"><?php echo qw_img( 'madinah-date-palm-serenity', 'Close-up of a date palm trunk and fallen fronds in warm afternoon light', '(min-width:1080px) 44vw, 100vw' ); // phpcs:ignore ?></div>
			<div class="split-copy reveal">
				<span class="eyebrow eyebrow--rule">Serenity</span>
				<h2 class="title" id="peace-title">A Peace<em>Beyond Words.</em></h2>
				<p>There is a peace in Madinah that words cannot explain.</p>
				<p>You feel it before you understand it. A stillness that settles in the heart. A quiet that stays long after you leave.</p>
				<p class="gold" style="font:300 italic 21px/1.4 var(--serif)">Some cities are remembered. Madinah is felt.</p>
			</div>
		</div>
	</section>

	<!-- p.4 Blessings -->
	<section class="section section--paper" id="blessings" aria-labelledby="blessings-title" style="padding-top:0">
		<div class="media" style="aspect-ratio:16/9;max-height:78svh;width:100%"><?php echo qw_img( 'madinah-city-aerial', 'Aerial view over the neighbourhoods and palm gardens of Madinah towards the mountains', '100vw' ); // phpcs:ignore ?></div>
		<div class="wrap wrap--narrow hadith reveal" style="padding-top:var(--gap)">
			<span class="eyebrow">The blessings of Madinah</span>
			<h2 class="sr-only" id="blessings-title">The blessings of Madinah</h2>
			<p class="ar" lang="ar">الْمَدِينَةُ خَيْرٌ لَهُمْ<br>لَوْ كَانُوا يَعْلَمُونَ</p>
			<blockquote>
				<p>Madinah is better for them, if only they knew.</p>
				<cite>Prophet Muhammad ﷺ · Sahih Muslim</cite>
			</blockquote>
			<div class="two-col">
				<p>The city that welcomed the Prophet ﷺ. The home of his Mosque. A place of extraordinary virtue and blessing.</p>
				<p>For fourteen centuries, Madinah has held a place in the hearts of believers that no other city can replace.</p>
			</div>
		</div>
	</section>

	<!-- p.5 Pathways -->
	<section class="section" id="pathways" aria-labelledby="pathways-title">
		<div class="wrap split split--full">
			<div class="split-copy reveal">
				<span class="eyebrow eyebrow--rule">Pathways through history</span>
				<h2 class="title title--xl" id="pathways-title">Every Step<em>Holds a Story.</em></h2>
				<p>To walk through Madinah is to walk through layers of history.</p>
				<p>These neighborhoods recall the journeys of the Prophet Muhammad ﷺ and his companions — footsteps that changed the course of history.</p>
				<p class="gold" style="font:300 italic 21px/1.4 var(--serif);margin-top:34px">Here, even an ordinary walk can feel extraordinary.</p>
			</div>
			<div class="media reveal" style="aspect-ratio:4/5"><?php echo qw_img( 'madinah-historic-alley', 'A narrow stone lane in old Madinah lined with carved wooden rawasheen balconies', '(min-width:1080px) 56vw, 100vw' ); // phpcs:ignore ?></div>
		</div>
	</section>

	<!-- p.6 Stones -->
	<section class="overlay" id="stone" aria-labelledby="stone-title">
		<div class="media"><?php echo qw_img( 'madinah-black-basalt-landscape', 'Black volcanic basalt boulders across the harrat landscape around Madinah at sunset', '100vw', false, '50% 40%' ); // phpcs:ignore ?></div>
		<div class="wrap overlay-copy reveal">
			<span class="eyebrow">Stones that remember</span>
			<h2 class="title title--xl" id="stone-title">The Earth Keeps<em>Its History.</em></h2>
			<div class="cols">
				<p>Madinah’s black basalt has shaped its landscape and architecture for centuries. From volcanic ground to historic walls and landmarks, stone has carried the city’s character across generations.</p>
				<p>At Qinwan, its enduring strength becomes part of our architectural language — a material remembered, not imitated.</p>
			</div>
		</div>
	</section>

	<!-- p.7 Oasis -->
	<section class="overlay" id="oasis" aria-labelledby="oasis-title">
		<div class="media"><?php echo qw_img( 'yathrib-oasis-palm-groves', 'Aerial view of dense date palm groves and an irrigation channel in the ancient oasis of Madinah', '100vw', false, '50% 55%' ); // phpcs:ignore ?></div>
		<div class="ar-word reveal"><p class="ar" lang="ar">يَثْرِب</p><span class="eyebrow" style="margin:0">Yathrib</span></div>
		<div class="wrap overlay-copy reveal">
			<span class="eyebrow">Madinah, the ancient oasis</span>
			<h2 class="title title--xl" id="oasis-title">Where the Desert<em>Found Life.</em></h2>
			<div class="cols">
				<p>Long before Islam, Madinah — then known as Yathrib — was an oasis of palms, gardens and wells. Water gave life to the land; the land welcomed generations.</p>
				<p style="font:300 italic 21px/1.4 var(--serif);color:#F1E4CF">That bond between people and nature still shapes the spirit of Madinah.</p>
			</div>
		</div>
	</section>

	<!-- p.8 Palm groves & wells -->
	<section class="section" id="wells" aria-labelledby="wells-title">
		<div class="wrap">
			<div class="chapters-head reveal" style="margin-bottom:46px">
				<div>
					<span class="eyebrow eyebrow--rule">A heritage still alive</span>
					<h2 class="title" id="wells-title">The Palm Groves<em>&amp; Wells of Madinah.</em></h2>
				</div>
				<div>
					<p>Some of Madinah’s most treasured stories are written in palms and water.</p>
					<p>Historic wells and groves preserve the city’s legacy of cultivation, generosity and devotion — living reminders of the lives that shaped it.</p>
				</div>
			</div>
			<div class="media reveal" style="aspect-ratio:5/3"><?php echo qw_img( 'madinah-palm-grove-well', 'Sunlight through an old date palm grove beside a basalt stone wall in Madinah', '(min-width:1240px) 1128px, 100vw' ); // phpcs:ignore ?></div>
			<div class="wells reveal">
				<figure style="margin:0"><div class="media"><?php echo qw_img( 'bir-rumah-uthman-well', 'Bi’r Rūmah, the stone well head of Uthman’s Well among palms', '(min-width:1080px) 30vw, 33vw' ); // phpcs:ignore ?></div><figcaption><div class="cap-title">Bi’r Rūmah</div><p class="cap-text">Uthman’s Well</p></figcaption></figure>
				<figure style="margin:0"><div class="media"><?php echo qw_img( 'bir-ghars-well', 'Bi’r Ghars, the restored basalt well head under a protective dome', '(min-width:1080px) 30vw, 33vw' ); // phpcs:ignore ?></div><figcaption><div class="cap-title">Bi’r Ghars</div><p class="cap-text">Restored basalt well head</p></figcaption></figure>
				<figure style="margin:0"><div class="media"><?php echo qw_img( 'bir-al-faqir-salman-well', 'Bi’r Al-Faqīr, the stone-lined Salman Al-Farsi Well', '(min-width:1080px) 30vw, 33vw' ); // phpcs:ignore ?></div><figcaption><div class="cap-title">Bi’r Al-Faqīr</div><p class="cap-text">Salman Al-Farsi Well</p></figcaption></figure>
			</div>
			<p class="credit">Well photographs: Wikimedia Commons, CC BY-SA 4.0 — Imam Khairul Annas; Ayman dhū alghiná; Ashashyou.</p>
		</div>
	</section>

	<!-- p.9 Discover -->
	<section class="section section--paper" id="discover" aria-labelledby="discover-title">
		<div class="wrap">
			<div class="reveal" style="text-align:center;max-width:620px;margin:0 auto">
				<span class="eyebrow">Discover Madinah</span>
				<h2 class="title" id="discover-title">A City You Can Never<em>Finish Discovering.</em></h2>
				<p style="margin-top:22px">From the tranquility of Quba to the majesty of Uhud, every corner of Madinah holds a story. And when you have a home here, every visit becomes another chapter.</p>
			</div>
			<div class="strips">
				<?php
				$strips = array(
					array( 'mount-uhud', 'Mount Uhud', 'Rising to the north of the city', 'The red granite ridges of Mount Uhud above the north of Madinah' ),
					array( 'madinah-old-souq', 'The old souq', 'Lanes of carved timber and weathered stone', 'A woman walking through the old souq of Madinah with carved timber shopfronts' ),
					array( 'quba-mosque', 'Quba Mosque', 'The first mosque in Islam', 'The white dome and courtyard of Quba Mosque in Madinah' ),
					array( 'hejaz-railway-station', 'Hejaz Railway Station', 'Ottoman era, 1908', 'The arched basalt façade of the Ottoman-era Hejaz Railway Station in Madinah with a steam locomotive' ),
					array( 'madinah-date-farms', 'The date farms', 'Madinah’s palms, in season', 'A sandy path between rows of date palms on a Madinah farm' ),
				);
				foreach ( $strips as $s ) :
					?>
					<figure class="strip reveal" style="margin:0">
						<div class="media"><?php echo qw_img( $s[0], $s[3], '(min-width:1080px) 20vw, (min-width:700px) 31vw, 58vw' ); // phpcs:ignore ?></div>
						<figcaption><div class="cap-title"><?php echo esc_html( $s[1] ); ?></div><p class="cap-text"><?php echo esc_html( $s[2] ); ?></p></figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- p.10 Uhud -->
	<section class="uhud" id="uhud" aria-labelledby="uhud-title">
		<div class="wrap wrap--narrow hadith reveal">
			<span class="eyebrow">Uhud mountain backdrop</span>
			<h2 class="title" id="uhud-title">A Mountain Loved<em>Through Generations.</em></h2>
			<p class="ar" lang="ar" style="font-size:clamp(22px,4.4vw,32px);margin:30px 0 14px">«هَذِهِ طَابَةُ، وَهَذَا أُحُدٌ، وَهُوَ جَبَلٌ يُحِبُّنَا وَنُحِبُّهُ»</p>
			<blockquote>
				<p>“This is Taybah, and this is Uhud — a mountain that loves us, and we love it.”</p>
				<cite>Prophet Muhammad ﷺ · Sahih Al-Bukhari</cite>
			</blockquote>
			<p class="small" style="max-width:520px;margin:30px auto 0">Few landmarks hold such presence in the story and spirit of Madinah as Mount Uhud. Majestic, enduring and deeply beloved, it has stood for centuries on the horizon of the city — a constant witness to its history and a timeless symbol of strength, beauty and presence.</p>
		</div>
		<div class="media uhud-media"><?php echo qw_img( 'mount-uhud-madinah', 'Mount Uhud glowing in the evening light above the plain of Madinah', '100vw', false, '50% 82%' ); // phpcs:ignore ?></div>
	</section>

	<!-- p.11 Welcoming city -->
	<section class="section" id="welcome" aria-labelledby="welcome-title">
		<div class="wrap">
			<div class="chapters-head reveal" style="margin-bottom:0">
				<div>
					<span class="eyebrow eyebrow--rule">A welcoming city</span>
					<h2 class="title title--xl" id="welcome-title">A City That<em>Welcomes the Heart.</em></h2>
				</div>
				<div>
					<p>Madinah is a city remembered not only for its holiness, but for its welcome.</p>
					<p>It was here that the Prophet Muhammad ﷺ found refuge, acceptance and the embrace of a people who opened their hearts to him. Madinah became the city that welcomed him when he needed welcome the most.</p>
					<p>That spirit still lives on today — in the warmth of its people, the gentleness of its character and the grace with which it receives visitors from around the world.</p>
				</div>
			</div>
			<div class="collage">
				<div class="media c1 reveal"><?php echo qw_img( 'madinah-hospitality-arabic-coffee', 'An elderly Madinan man in a red shemagh smiling as he pours Arabic coffee from a dallah', '(min-width:1080px) 38vw, 50vw', false, '50% 40%' ); // phpcs:ignore ?></div>
				<div class="media reveal"><?php echo qw_img( 'madinah-father-son-doorway', 'A father and his young son standing at a carved wooden doorway in old Madinah', '(min-width:1080px) 30vw, 50vw' ); // phpcs:ignore ?></div>
				<div class="media reveal"><?php echo qw_img( 'madinah-welcoming-visitors', 'A Madinan man offering coffee and dates to visiting pilgrims near the Prophet’s Mosque', '(min-width:1080px) 30vw, 50vw', false, '50% 30%' ); // phpcs:ignore ?></div>
				<div class="media c4 reveal" style="grid-column:2/-1;aspect-ratio:2/1.1"><?php echo qw_img( 'madinah-dates-market', 'A smiling date seller offering dates from woven baskets in a Madinah market', '(min-width:1080px) 60vw, 100vw', false, '50% 32%' ); // phpcs:ignore ?></div>
			</div>
		</div>
	</section>

	<!-- Next chapter -->
	<section class="section section--paper" aria-labelledby="next-title">
		<div class="wrap next">
			<div class="reveal">
				<span class="eyebrow eyebrow--rule">Next · The world of Qinwan</span>
				<h2 class="title" id="next-title">Deep Roots.<em>Lasting Bonds.</em></h2>
				<p style="max-width:400px;margin-top:20px">Inspired by these roots, Qinwan is a collection of signature residences created to give generations a place of their own in the city they love.</p>
				<div class="actions">
					<a class="link" href="<?php echo esc_url( qw_url( 'qinwan' ) ); ?>">The world of Qinwan</a>
				</div>
			</div>
			<div class="media reveal"><?php echo qw_img( 'date-palm-clusters-qinwan', 'Clusters of ripe dates hanging from a date palm', '(min-width:1080px) 56vw, 100vw' ); // phpcs:ignore ?></div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/closing' ); ?>
</main>
<?php
get_footer();
