import { readFile } from 'node:fs/promises';

/*
 * Validates theme.json: it must be valid JSON, declare schema version 3,
 * and carry the top-level sections the theme relies on.
 */
const themeJson = JSON.parse( await readFile( 'theme.json', 'utf8' ) );

const failures = [];

if ( themeJson.version !== 3 ) {
	failures.push( `theme.json version must be 3, found ${ themeJson.version }.` );
}

if ( typeof themeJson.$schema !== 'string' || '' === themeJson.$schema ) {
	failures.push( 'theme.json is missing its "$schema" URL.' );
}

for ( const section of [ 'settings', 'styles' ] ) {
	if ( typeof themeJson[ section ] !== 'object' || null === themeJson[ section ] ) {
		failures.push( `theme.json is missing the top-level "${ section }" section.` );
	}
}

if ( failures.length > 0 ) {
	console.error( failures.join( '\n' ) );
	process.exit( 1 );
}

console.log( 'theme.json is valid.' );
