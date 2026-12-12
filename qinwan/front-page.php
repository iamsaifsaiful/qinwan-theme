<?php
/**
 * Homepage – brochure pages 1 and 43, with a chapter for every section of the site.
 *
 * @package qinwan
 */

defined( 'ABSPATH' ) || exit;
get_header();
$brochure = qw_brochure_url();
?>
<main id="main">

	<!-- Hero · brochure p.1 -->
	<section class="hero" aria-labelledby="hero-title">
		<div class="wrap hero-grid">
			<div class="hero-copy">
				<span class="eyebrow eyebrow--rule">Signature Heritage Residences · Madinah</span>
				<h1 class="title title--xl" id="hero-title">A Place in Madinah.<em>A Legacy for Generations.</em></h1>
				<p class="lead">Qinwan is a collection of signature residences created to give generations a place of their own in the city they love — five minutes on foot from the Haramain High-Speed Railway.</p>
				<div class="actions">
					<a class="btn" href="<?php echo esc_url( qw_reserve_url() ); ?>">Reserve Now</a>
					<a class="link" href="<?php echo esc_url( $brochure ); ?>" target="_blank" rel="noopener">Download Brochure</a>
				</div>
				<div class="hero-meta">
					<div><strong>2030</strong>Delivery</div>
					<div><strong>5 min</strong>Walk to Haramain Station</div>
					<div><strong>50–130 m²</strong>Studio to penthouse</div>
				</div>
			</div>
			<div class="hero-media">
				<div class="media arch"><?php echo qw_img( 'qinwan-residence-view-masjid-nabawi', 'Terrace at Qinwan with sheer curtains and date palms, overlooking Al-Masjid an-Nabawi in Madinah at golden hour', qw_page_data( 'hero_sizes' ), true, '50% 62%' ); // phpcs:ignore ?></div>
			</div>
		</div>
	</section>

	<!-- Madinah statement · p.2 -->
	<section class="band" aria-labelledby="band-title" style="margin-top:var(--gap)">
		<div class="media"><?php echo qw_img( 'madinah-dawn-mountains', 'Madinah at dawn: the lights of the city and the Prophet’s Mosque beyond the mountains and low clouds', '100vw', false, '50% 70%' ); // phpcs:ignore ?></div>
		<div class="band-copy reveal">
			<span class="eyebrow">Madinah, a city unlike any other</span>
			<h2 class="title" id="band-title">There are places you visit.<em>And places your soul longs for.</em></h2>
			<p>Madinah is no ordinary city. It is where faith finds peace, where hearts find belonging, and where every farewell carries the hope of returning.</p>
		</div>
	</section>

	<!-- Chapters: a doorway to every section -->
	<section class="section" aria-labelledby="chapters-title">
		<div class="wrap">
			<div class="chapters-head reveal">
				<div>
					<span class="eyebrow eyebrow--rule">Discover Qinwan</span>
					<h2 class="title" id="chapters-title">Deep Roots.<em>Lasting Bonds.</em></h2>
				</div>
				<p class="lead">From the city that welcomed the Prophet ﷺ to the home that will welcome your family. Six chapters, one story.</p>
			</div>

			<article class="chapter" id="madinah-chapter">
				<div class="media reveal"><?php echo qw_img( 'madinah-dates-market', 'A smiling date seller offering dates from woven baskets in a Madinah market', '(min-width:1080px) 56vw, 100vw', false, '50% 35%' ); // phpcs:ignore ?></div>
				<div class="chapter-copy reveal">
					<div class="chapter-num">01</div>
					<span class="eyebrow">Madinah’s serenity</span>
					<h3 class="title">A City That<em>Welcomes the Heart.</em></h3>
					<p>The city that welcomed the Prophet ﷺ. The home of his Mosque. For fourteen centuries, Madinah has held a place in the hearts of believers that no other city can replace.</p>
					<a class="link" href="<?php echo esc_url( qw_url( 'madinah' ) ); ?>">Discover Madinah</a>
				</div>
			</article>

			<article class="chapter chapter--tall" id="qinwan">
				<div class="media reveal"><?php echo qw_img( 'qinwan-residences-exterior', 'Qinwan residences: arched colonnades, warm terracotta and stone façades along a tree-lined street', '(min-width:1080px) 56vw, 100vw', false, '50% 45%' ); // phpcs:ignore ?></div>
				<div class="chapter-copy reveal">
					<div class="chapter-num">02</div>
					<span class="eyebrow">The world of Qinwan</span>
					<h3 class="title">Designed to Belong.<em>Built to Endure.</em></h3>
					<p>Not an imitation of the past. Not a pursuit of passing trends. Qinwan brings Madinah’s architectural soul into the present — honest materials, graceful arches and courtyards, and an understated elegance that never needs to announce itself.</p>
					<p class="small">A mixed-use community of residences, offices and shops, embraced by landscaped courtyards and tranquil gardens.</p>
					<?php echo qw_section_link( 'qinwan', 'The world of Qinwan' ); // phpcs:ignore ?>
				</div>
			</article>

			<article class="chapter" id="serenity">
				<div class="media reveal"><?php echo qw_img( 'qinwan-oasis-courtyard', 'People walking beneath a timber pergola and date palms beside a water rill in the Qinwan oasis courtyard', '(min-width:1080px) 56vw, 100vw', false, '50% 60%' ); // phpcs:ignore ?></div>
				<div class="chapter-copy reveal">
					<div class="chapter-num">03</div>
					<span class="eyebrow">Serenity</span>
					<h3 class="title">Leave the World Outside.<em>Find Yourself Within.</em></h3>
					<p>A quieter rhythm awaits. Soft light. Gentle shadows. Spaces that invite stillness. Beneath the palms, shaded pathways, flowing water and lush courtyards create an intimate sanctuary inspired by Madinah’s ancient oases.</p>
					<?php echo qw_section_link( 'serenity', 'Explore serenity' ); // phpcs:ignore ?>
				</div>
			</article>

			<article class="chapter" id="units">
				<div class="media reveal"><?php echo qw_img( 'qinwan-family-living-room', 'Three generations of a family sharing coffee and dates in a warm, light-filled Qinwan living room', '(min-width:1080px) 56vw, 100vw' ); // phpcs:ignore ?></div>
				<div class="chapter-copy reveal">
					<div class="chapter-num">04</div>
					<span class="eyebrow">The residence collection</span>
					<h3 class="title">A Feeling You Know.<em>A Place to Call Yours.</em></h3>
					<p>Five homes, from a studio to a penthouse with its own terrace — delivered with smart home systems, mist cooling and underground parking.</p>
					<ul class="units">
						<li><b>Studio</b><span>Kitchen, bath, balcony</span><em>50 m²</em></li>
						<li><b>1 Bedroom</b><span>Living, kitchen, bath</span><em>70 m²</em></li>
						<li><b>2 Bedroom</b><span>Majlis, 2 baths</span><em>100 m²</em></li>
						<li><b>3 Bedroom</b><span>Majlis, 3 baths</span><em>125 m²</em></li>
						<li><b>Penthouse</b><span>Majlis, terrace</span><em>130 m²</em></li>
					</ul>
					<p class="small" style="margin-top:12px">Indicative plans and sizes. Final layouts may change.</p>
					<a class="link" href="<?php echo esc_url( qw_reserve_url() ); ?>">Enquire about a residence</a>
				</div>
			</article>

			<article class="chapter chapter--tall" id="location">
				<div class="media reveal"><?php echo qw_img( 'haramain-railway-makkah-madinah', 'The Haramain High-Speed Railway linking Madinah and Makkah through the mountains', '(min-width:1080px) 56vw, 100vw', false, '50% 50%' ); // phpcs:ignore ?></div>
				<div class="chapter-copy reveal">
					<div class="chapter-num">05</div>
					<span class="eyebrow">The golden triangle</span>
					<h3 class="title">At the Heart<em>of What Matters.</em></h3>
					<p>Step off the Haramain High-Speed Railway and walk home in five minutes. Pray in Madinah, travel to Makkah in about 2 h 45, and return to the comfort of your own home.</p>
					<div class="dist">
						<div><strong>15</strong><span>Min by car</span><p>Al-Masjid an-Nabawi</p></div>
						<div><strong>12</strong><span>Min by car</span><p>Madinah Airport</p></div>
						<div><strong>5</strong><span>Min walk</span><p>Haramain Station</p></div>
					</div>
					<p class="small" style="margin-top:14px">Or about 7 minutes by BRT from the station to the Prophet’s Mosque. Times indicative.</p>
				</div>
			</article>

			<article class="chapter chapter--tall" id="ownership">
				<div class="media reveal"><?php echo qw_img( 'couple-walking-masjid-nabawi', 'A couple walking together along a palm-lined avenue towards Al-Masjid an-Nabawi', '(min-width:1080px) 56vw, 100vw', false, '50% 55%' ); // phpcs:ignore ?></div>
				<div class="chapter-copy reveal">
					<div class="chapter-num">06</div>
					<span class="eyebrow">A new era of ownership</span>
					<h3 class="title">For Generations, a Dream.<em>Today, a Possibility.</em></h3>
					<p class="ar" lang="ar" style="font-size:22px;margin-bottom:14px">حلمُ أجيال، وفرصةٌ بين يديك اليوم.</p>
					<p>Saudi Arabia’s new ownership framework opens the door for Muslims around the world to own a home in Madinah — freehold, with the title deed in your name.</p>
					<?php echo qw_section_link( 'ownership', 'Your path to ownership' ); // phpcs:ignore ?>
				</div>
			</article>
		</div>
	</section>

	<!-- The name · p.12 -->
	<section class="section section--paper" aria-labelledby="name-title">
		<div class="wrap verse">
			<div class="media ratio-land reveal"><?php echo qw_img( 'date-palm-clusters-qinwan', 'Clusters of ripe dates hanging from a date palm', '(min-width:1080px) 46vw, 100vw' ); // phpcs:ignore ?></div>
			<div class="reveal">
				<span class="eyebrow eyebrow--rule" style="justify-content:center;display:flex">Clusters of dates, within reach</span>
				<p class="ar" lang="ar">وَمِنَ النَّخْلِ مِن طَلْعِهَا قِنْوَانٌ دَانِيَةٌ</p>
				<blockquote>
					<p>And out of the date palm and its sprouts come forth clusters of dates hanging low within reach.</p>
					<cite>Surah Al-An’am, 6:99</cite>
				</blockquote>
				<h2 class="sr-only" id="name-title">The meaning of the name Qinwan</h2>
				<p class="small" style="text-align:center;max-width:420px;margin:28px auto 0">Qinwan is named after the abundant clusters of dates borne by the palm tree — a symbol of abundance, generosity and life in Madinah.</p>
			</div>
		</div>
	</section>

	<!-- Key facts -->
	<section class="section facts" aria-labelledby="facts-title">
		<div class="wrap">
			<span class="eyebrow eyebrow--rule">Qinwan at a glance</span>
			<h2 class="title title--sm" id="facts-title">Close to What Matters.<em>Connected to Everywhere.</em></h2>
			<div class="facts-grid">
				<div class="fact"><strong>2030</strong><span>Planned delivery</span></div>
				<div class="fact"><strong>5 min</strong><span>On foot to the Haramain High-Speed Railway Station</span></div>
				<div class="fact"><strong>≈ 7 min</strong><span>By BRT from the station to Al-Masjid an-Nabawi</span></div>
				<div class="fact"><strong>2 h 45</strong><span>By rail to Makkah</span></div>
				<div class="fact"><strong>5</strong><span>Residence types, 50 to 130 m²</span></div>
				<div class="fact"><strong>Freehold</strong><span>Title deed in your name</span></div>
			</div>
		</div>
	</section>

	<!-- Films · p.43 -->
	<section class="section" aria-labelledby="films-title">
		<div class="wrap">
			<span class="eyebrow eyebrow--rule">Videos</span>
			<h2 class="title title--sm" id="films-title" style="margin-bottom:44px">The Qinwan Story.</h2>
			<div class="films">
				<figure class="film film--main reveal">
					<div class="media"><?php echo qw_img( 'qinwan-aerial-film', 'Aerial view of the Qinwan community and its palm-lined streets with the mountains of Madinah beyond', '(min-width:1080px) 60vw, 100vw' ); // phpcs:ignore ?><span class="film-play" aria-hidden="true"></span><span class="film-soon">Film · premiering soon</span></div>
					<figcaption><h3>The Qinwan Story</h3><p>How Qinwan was imagined, from the palms of Madinah to the first sketches.</p></figcaption>
				</figure>
				<figure class="film reveal">
					<div class="media"><?php echo qw_img( 'qinwan-serenity-film', 'A date palm on a quiet terrace overlooking the minarets of Madinah at dusk', '(min-width:1080px) 34vw, (min-width:700px) 50vw, 100vw' ); // phpcs:ignore ?><span class="film-play" aria-hidden="true"></span></div>
					<figcaption><h3>Serenity</h3><p>How serenity at Qinwan becomes a sensory experience of tranquillity and quiet beauty.</p></figcaption>
				</figure>
				<figure class="film reveal">
					<div class="media"><?php echo qw_img( 'qinwan-architects-film', 'Architectural model and sketches of Qinwan on the architects’ desk', '(min-width:1080px) 34vw, (min-width:700px) 50vw, 100vw' ); // phpcs:ignore ?><span class="film-play" aria-hidden="true"></span></div>
					<figcaption><h3>World Renowned</h3><p>Meet the architects behind Qinwan and the work that shaped it.</p></figcaption>
				</figure>
			</div>
		</div>
	</section>

	<!-- FAQ (also published as FAQPage schema and in /llms.txt) -->
	<section class="section section--paper" aria-labelledby="faq-title">
		<div class="wrap wrap--narrow">
			<span class="eyebrow eyebrow--rule">Questions</span>
			<h2 class="title title--sm" id="faq-title" style="margin-bottom:40px">Qinwan,<em>Answered.</em></h2>
			<div class="faq">
				<?php foreach ( qw_faqs() as $i => $f ) : ?>
					<details<?php echo 0 === $i ? ' open' : ''; ?>>
						<summary><?php echo esc_html( $f[0] ); ?></summary>
						<div class="answer"><p><?php echo esc_html( $f[1] ); ?></p></div>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/closing' ); ?>
</main>
<?php
get_footer();
