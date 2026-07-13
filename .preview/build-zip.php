<?php
/**
 * Package ./theme/ into ./dist/exovia-<version>.zip with the internal folder
 * structure WordPress requires (exovia/style.css at the root of the archive).
 * Never overwrites: if the target exists, appends -2, -3, …
 */
$root  = dirname( __DIR__ );
$theme = $root . '/theme';
$dist  = $root . '/dist';
$slug  = 'exovia';

if ( ! is_dir( $dist ) ) {
	mkdir( $dist, 0777, true );
}

// Version from the style.css header.
$css = file_get_contents( $theme . '/style.css' );
preg_match( '/Version:\s*([0-9][0-9.]*)/', $css, $m );
$ver = $m[1] ?? '1.0.0';

// Non-overwriting target name.
$base   = "$slug-$ver";
$target = "$dist/$base.zip";
$n      = 2;
while ( file_exists( $target ) ) {
	$target = "$dist/{$base}-{$n}.zip";
	$n++;
}

$zip = new ZipArchive();
if ( $zip->open( $target, ZipArchive::CREATE | ZipArchive::OVERWRITE ) !== true ) {
	fwrite( STDERR, "Cannot create $target\n" );
	exit( 1 );
}

$it    = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $theme, FilesystemIterator::SKIP_DOTS ) );
$count = 0;
foreach ( $it as $file ) {
	$path = $file->getPathname();
	$rel  = str_replace( '\\', '/', substr( $path, strlen( $theme ) + 1 ) );
	// Skip any dot-file/dot-directory (.omc, .git, .DS_Store…) and Windows junk.
	if ( preg_match( '#(^|/)\.#', $rel ) || preg_match( '#/Thumbs\.db$#i', $rel ) ) {
		continue;
	}
	$zip->addFile( $path, $slug . '/' . $rel );
	$count++;
}
$zip->close();

// Verify the archive is something WordPress will accept.
$check = new ZipArchive();
$check->open( $target );
$has_style  = $check->locateName( "$slug/style.css" ) !== false;
$style_body = (string) $check->getFromName( "$slug/style.css" );
$has_header = ( strpos( $style_body, 'Theme Name:' ) !== false );
$entries    = $check->numFiles;
$check->close();

echo "Wrote      : " . str_replace( $root . '/', '', $target ) . "\n";
echo "Version    : $ver\n";
echo "Files       : $count  (zip entries: $entries)\n";
echo "Size        : " . number_format( filesize( $target ) ) . " bytes\n";
echo "exovia/style.css : " . ( $has_style ? 'present' : 'MISSING' ) . "\n";
echo "Theme Name header: " . ( $has_header ? 'present' : 'MISSING' ) . "\n";
echo ( $has_style && $has_header ) ? "OK — WordPress-installable\n" : "PROBLEM — fix before shipping\n";
