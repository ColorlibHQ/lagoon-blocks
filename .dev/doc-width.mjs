/**
 * Document-level horizontal overflow at a phone width (360 by default): any
 * page a visitor could scroll sideways. overflow-check.mjs compares each
 * element with its parent; this is the plain page-level test beside it.
 *
 *   WP_URL=http://127.0.0.1:9494 LAGOON_WIDTH=360 node .dev/doc-width.mjs
 */
import { chromium } from 'playwright';
const base = ( process.env.WP_URL || 'http://127.0.0.1:9494' ).replace( /\/$/, '' );
const width = Number( process.env.LAGOON_WIDTH || 360 );
const paths = ( process.env.LAGOON_PATHS || '/,/about/,/services/,/contact/,/blog/,/christmas-cut-offs-for-chilled-freight/,/category/warehousing/,/?s=freight,/no-such-page/' ).split( ',' );
const browser = await chromium.launch();
let bad = 0;
for ( const path of paths ) {
	const page = await browser.newPage( { viewport: { width, height: 800 }, isMobile: true, hasTouch: true } );
	await page.goto( base + path, { waitUntil: 'networkidle' } );
	const w = await page.evaluate( () => Math.max( document.documentElement.scrollWidth, document.body.scrollWidth ) );
	const ok = w <= width;
	bad += ok ? 0 : 1;
	console.log( `${ ok ? 'ok  ' : 'FAIL' } ${ path } @ ${ width }px: document ${ w }px wide` );
	await page.close();
}
await browser.close();
process.exit( bad ? 1 : 0 );
