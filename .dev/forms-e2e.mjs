/**
 * The theme's forms, end to end, against a running WordPress: every form's
 * success path, the required-field and bad-email errors, the honeypot, and
 * the quote card's tabs (a form's result reopens its own tab).
 *
 *   WP_URL=http://127.0.0.1:9494 node .dev/forms-e2e.mjs
 *
 * A demo that swallows mail through `lagoon_form_handlers` reports `sent`;
 * a Playground without mail reports `failed` for the built-in email — both
 * mean the submission got through validation. Exits 1 on any other outcome.
 */

import { chromium } from 'playwright';

const base = ( process.env.WP_URL || 'http://127.0.0.1:9494' ).replace( /\/$/, '' );
const browser = await chromium.launch();
const results = [];

async function run( name, path, form, fill, expect ) {
	const context = await browser.newContext( { viewport: { width: 1280, height: 900 } } );
	const page = await context.newPage();
	await page.goto( base + path, { waitUntil: 'networkidle' } );
	const sel = `.lagoon-form--${ form }`;
	if ( 'shipment' === form ) {
		await page.click( '.lagoon-tabs__tab:nth-child(2)' );
	}
	await fill( page, sel );
	await page.evaluate( ( s ) => {
		// Let the server judge: the browser's own required/email checks off.
		document.querySelector( s ).noValidate = true;
	}, sel );
	await Promise.all( [ page.waitForNavigation( { waitUntil: 'networkidle' } ), page.click( `${ sel } button[type="submit"]` ) ] );
	const url = new URL( page.url() );
	const result = url.searchParams.get( 'lagoon-form' );
	const notice = await page.$eval( `.lagoon-form--${ form } .lagoon-form__notice`, ( el ) => el.textContent ).catch( () => '' );
	let visible = true;
	if ( 'shipment' === form || 'quote' === form ) {
		visible = await page.isVisible( `${ sel } .lagoon-form__notice` );
	}
	const ok = expect.includes( result ) && notice && visible;
	results.push( ok );
	console.log( `${ ok ? 'ok  ' : 'FAIL' }  ${ name }: ${ result } — ${ notice.trim().slice( 0, 90 ) }${ visible ? '' : ' (notice hidden: wrong tab)' }` );
	await context.close();
}

const quote = async ( page, s, extra = {} ) => {
	const v = Object.assign( {
		service: 'Road freight: full load', origin: 'Valencia, Spain', destination: 'Leeds, United Kingdom',
		weight: '26 pallets, 11,200 kg', name: 'Test Person', company: 'Test Foods', email: 'test@yourdomain.com',
		phone: '+44 1632 960 001', cargo: 'Chilled citrus on pallets, 2 to 6 degrees.',
	}, extra );
	await page.selectOption( `${ s } [name="service"]`, v.service );
	for ( const k of [ 'origin', 'destination', 'weight', 'name', 'company', 'email', 'phone', 'cargo' ] ) {
		await page.fill( `${ s } [name="${ k }"]`, v[ k ] );
	}
	await page.fill( `${ s } [name="ready"]`, '2030-01-15' );
};

await run( 'quote: complete', '/', 'grid.lagoon-form--quote', ( p, s ) => quote( p, s ), [ 'sent', 'failed' ] );
await run( 'quote: missing cargo', '/', 'grid.lagoon-form--quote', ( p, s ) => quote( p, s, { cargo: '' } ), [ 'invalid' ] );
await run( 'quote: bad email', '/', 'grid.lagoon-form--quote', ( p, s ) => quote( p, s, { email: 'not-an-address' } ), [ 'email' ] );
await run( 'quote: honeypot filled', '/', 'grid.lagoon-form--quote', async ( p, s ) => {
	await quote( p, s );
	await p.evaluate( ( sel ) => {
		document.querySelector( sel + ' [name="lagoon_website"]' ).value = 'http://spam.example';
	}, s );
}, [ 'sent' ] );
await run( 'shipment question', '/', 'shipment', async ( p, s ) => {
	await p.fill( `${ s } [name="name"]`, 'Test Person' );
	await p.fill( `${ s } [name="email"]`, 'test@yourdomain.com' );
	await p.fill( `${ s } [name="reference"]`, 'LG-20410' );
	await p.fill( `${ s } [name="question"]`, 'When will the load reach Leeds?' );
}, [ 'sent', 'failed' ] );
await run( 'shipment: missing question', '/', 'shipment', async ( p, s ) => {
	await p.fill( `${ s } [name="name"]`, 'Test Person' );
	await p.fill( `${ s } [name="email"]`, 'test@yourdomain.com' );
}, [ 'invalid' ] );
await run( 'contact', '/contact/', 'contact', async ( p, s ) => {
	await p.fill( `${ s } [name="message"]`, 'Do you carry frozen fish to Italy?' );
	await p.fill( `${ s } [name="name"]`, 'Test Person' );
	await p.fill( `${ s } [name="email"]`, 'test@yourdomain.com' );
}, [ 'sent', 'failed' ] );
await run( 'contact: missing message', '/contact/', 'contact', async ( p, s ) => {
	await p.fill( `${ s } [name="name"]`, 'Test Person' );
	await p.fill( `${ s } [name="email"]`, 'test@yourdomain.com' );
}, [ 'invalid' ] );
await run( 'newsletter (footer)', '/about/', 'inline', async ( p, s ) => {
	await p.fill( `${ s } [name="email"]`, 'test@yourdomain.com' );
}, [ 'sent', 'failed' ] );
await run( 'newsletter: bad email', '/about/', 'inline', async ( p, s ) => {
	await p.fill( `${ s } [name="email"]`, 'nope' );
}, [ 'email' ] );

await browser.close();
const failed = results.filter( ( r ) => ! r ).length;
console.log( `\n${ results.length - failed } of ${ results.length } form runs as expected` );
process.exit( failed ? 1 : 0 );
