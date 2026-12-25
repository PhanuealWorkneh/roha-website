<?php
/**
 * "Register your interest" in both places: the website's form entries and the Roha Health Portal's
 * talent pool (portal/docs/WEBSITE-SYNC.md).
 *
 * - Website form → portal: after the entry is saved and staff are emailed, the answers and the CV are
 *   sent to {ROHA_PORTAL_URL}/api/v1/intake/registration. If the portal can't be reached, an hourly
 *   job tries again for three days. Once the portal has it, the CV is deleted here: CVs are kept in
 *   the portal, where downloads need a sign-in and are logged. The entry then links to the portal.
 * - Portal form → website: the portal posts each registration to /wp-json/roha/v1/career-entry and
 *   it is saved as a Career entry (no email: the portal has told staff). It carries links, never a CV.
 *
 * Both directions are signed with the shared key (X-Roha-Timestamp, X-Roha-Signature: HMAC-SHA256 of
 * "{timestamp}.{body}"). wp-content/roha-portal.php (not in git) holds it:
 *
 *     define( 'ROHA_PORTAL_KEY', '…the portal's INTAKE_WEBSITE_SECRET…' );
 *
 * Without the key nothing is sent or accepted, and CVs wait in the locked folder (downloadable by
 * editors from the entry) until the connection is set up.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Largest CV the website form takes, in bytes (the portal's limit is the same). */
const ROHA_CAREER_CV_MAX_BYTES = 5 * 1024 * 1024;

function roha_portal_key() {
	return defined( 'ROHA_PORTAL_KEY' ) ? (string) ROHA_PORTAL_KEY : '';
}

function roha_portal_connected() {
	return '' !== roha_portal_url() && '' !== roha_portal_key();
}

/** The two signature headers for a body (see the top of this file). */
function roha_portal_signature_headers( $body, $timestamp = null ) {
	$timestamp = (string) ( $timestamp ?: time() );
	return array(
		'X-Roha-Timestamp' => $timestamp,
		'X-Roha-Signature' => 'sha256=' . hash_hmac( 'sha256', $timestamp . '.' . $body, roha_portal_key() ),
	);
}

/* ------------------------------------------------------------------ the CV check */

/**
 * Why an uploaded CV is refused, or '' when it is a plain PDF or Word file. Checked by content, not
 * only by name, so a renamed program, script or macro document is refused. The portal checks again
 * with the same rules (portal app/Rules/SafeDocument.php): change both together.
 *
 * - .pdf  starts with %PDF-; no JavaScript, launch, rendition or submit actions, embedded files,
 *         rich media or XFA forms, also not inside compressed object streams (unpacked and read; a
 *         locked PDF whose object streams can't be read is refused).
 * - .docx a Word zip without macros, ActiveX, embedded programs or imported HTML chunks; nothing Word
 *         loads from the internet or another computer when opened (hyperlinks and paths on the
 *         writer's own computer are fine); no DDE / INCLUDETEXT fields; not a zip bomb.
 * - .doc  an old Word (OLE) file with a WordDocument stream, no macro project, no embedded objects.
 */
function roha_career_cv_problem( $path, $name, $size ) {
	$plain = 'Please attach your CV as a PDF or Word file (PDF, DOC or DOCX).';
	$ext   = strtolower( pathinfo( (string) $name, PATHINFO_EXTENSION ) );
	if ( ! in_array( $ext, array( 'pdf', 'doc', 'docx' ), true ) ) {
		return $plain;
	}
	if ( $size <= 0 || $size > ROHA_CAREER_CV_MAX_BYTES ) {
		return 'Your CV must be smaller than ' . ( ROHA_CAREER_CV_MAX_BYTES / 1024 / 1024 ) . ' MB.';
	}
	if ( function_exists( 'finfo_open' ) ) {
		$finfo = finfo_open( FILEINFO_MIME_TYPE );
		$mime  = (string) finfo_file( $finfo, $path );
		unset( $finfo );
		$allowed = array( 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/x-zip-compressed', 'application/octet-stream', 'application/CDFV2', 'application/vnd.ms-office' );
		if ( ! in_array( $mime, $allowed, true ) ) {
			return $plain;
		}
	}

	$head = (string) file_get_contents( $path, false, null, 0, 8 );
	if ( 'pdf' === $ext ) {
		return 0 === strpos( $head, '%PDF-' ) ? roha_cv_pdf_problem( $path ) : $plain;
	}
	if ( 'docx' === $ext ) {
		return 0 === strpos( $head, "PK\x03\x04" ) && class_exists( 'ZipArchive' ) ? roha_cv_docx_problem( $path, $plain ) : $plain;
	}
	return "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1" === $head ? roha_cv_doc_problem( $path, $plain ) : $plain;
}

/** PDF names that run or open something; long enough never to turn up by chance. */
const ROHA_CV_PDF_ACTIVE = '~/(JavaScript|Launch|EmbeddedFiles?|RichMedia|SubmitForm|ImportData|Rendition)\b~';

/**
 * The short ones, followed by a value (a string, a dictionary, an array or "12 0 R"). Looked for only
 * outside stream data: a few bytes like these turn up by chance in a scanned CV's images.
 */
const ROHA_CV_PDF_ACTIVE_SHORT = '~/(JS|XFA)\s*(?:\(|<|\[|\d+\s+\d+\s+R\b)~';

/**
 * PDF names may be written with #xx escapes (/J#61vaScript); undo them before looking. Should the
 * pattern give up on a strange file, the bytes are looked at as they are.
 */
function roha_cv_pdf_names( $bytes ) {
	$names = preg_replace_callback( '~/[A-Za-z0-9#]*#[0-9A-Fa-f]{2}[A-Za-z0-9#]*~', function ( $m ) {
		return preg_replace_callback( '/#([0-9A-Fa-f]{2})/', function ( $h ) {
			return chr( hexdec( $h[1] ) );
		}, $m[0] );
	}, (string) $bytes );
	return null === $names ? (string) $bytes : $names;
}

/** The PDF without the data inside its streams (images, fonts, page contents). */
function roha_cv_pdf_outside_streams( $bytes ) {
	$out = '';
	$at  = 0;
	while ( preg_match( '~\bstream(?:\r\n|\r|\n)~', $bytes, $m, PREG_OFFSET_CAPTURE, $at ) ) {
		$open  = $m[0][1] + strlen( $m[0][0] );
		$close = strpos( $bytes, 'endstream', $open );
		$out  .= substr( $bytes, $at, $open - $at );
		if ( false === $close ) {
			return $out;
		}
		$at = $close;
	}
	return $out . substr( $bytes, $at );
}

function roha_cv_pdf_problem( $path ) {
	$active = 'PDFs with scripts, forms that send data or attached files inside are not accepted; please save your CV again as a plain PDF.';
	$locked = 'This PDF is locked or packed in a way that cannot be checked; please save your CV again as a plain PDF (for example File → Print → Save as PDF).';
	$bytes  = (string) file_get_contents( $path, false, null, 0, ROHA_CAREER_CV_MAX_BYTES + 1024 );
	$names  = roha_cv_pdf_names( $bytes );
	$hit    = preg_match( ROHA_CV_PDF_ACTIVE, $names );
	$short  = preg_match( ROHA_CV_PDF_ACTIVE_SHORT, roha_cv_pdf_names( roha_cv_pdf_outside_streams( $bytes ) ) );
	if ( false === $hit || false === $short ) {
		return $locked; // a pattern gave up: not checked is not accepted
	}
	if ( $hit || $short ) {
		return $active;
	}

	// Objects can sit packed inside compressed object streams, where the words above never show in
	// the raw file: unpack every object stream and look again.
	$budget   = 32 * 1024 * 1024;
	$declared = (int) preg_match_all( '~/Type\s*/ObjStm\b~', $names );
	$read     = 0;
	$objects  = array();
	preg_match_all( '~\d+\s+\d+\s+obj\b(.{0,4000}?)\bstream[ \t]*(?:\r\n|\r|\n)~s', $bytes, $objects, PREG_OFFSET_CAPTURE | PREG_SET_ORDER );
	foreach ( (array) $objects as $o ) {
		$dict = roha_cv_pdf_names( $o[1][0] );
		if ( ! preg_match( '~/Type\s*/ObjStm\b~', $dict ) ) {
			continue;
		}
		$read++;
		$start = $o[0][1] + strlen( $o[0][0] );
		$end   = strpos( $bytes, 'endstream', $start );
		$plain = roha_cv_pdf_unpack( $dict, false === $end ? substr( $bytes, $start ) : substr( $bytes, $start, $end - $start ), $budget );
		if ( null === $plain ) {
			return $locked;
		}
		$plain = roha_cv_pdf_names( $plain ); // objects as text: the short names count here too
		if ( preg_match( ROHA_CV_PDF_ACTIVE, $plain ) || preg_match( ROHA_CV_PDF_ACTIVE_SHORT, $plain ) ) {
			return $active;
		}
	}
	// An object stream the pattern above could not find is one that was not checked.
	return $read < $declared ? $locked : '';
}

/** An object stream's contents (plain or FlateDecode only), or null when it can't be read. */
function roha_cv_pdf_unpack( $dict, $data, &$budget ) {
	if ( preg_match( '~/(DecodeParms|DP)\b~', $dict ) ) {
		return null;
	}
	if ( false === strpos( $dict, '/Filter' ) ) {
		return $data;
	}
	if ( ! preg_match( '~/Filter\s*(?:/FlateDecode|/Fl|\[\s*(?:/FlateDecode|/Fl)\s*\])~', $dict ) || ! function_exists( 'inflate_init' ) ) {
		return null;
	}
	$inflate = @inflate_init( ZLIB_ENCODING_DEFLATE );
	if ( false === $inflate ) {
		return null;
	}
	$out = '';
	foreach ( str_split( $data, 65536 ) as $chunk ) {
		$piece = @inflate_add( $inflate, $chunk, ZLIB_SYNC_FLUSH );
		if ( false === $piece ) {
			return null;
		}
		$out .= $piece;
		if ( strlen( $out ) > $budget ) {
			return null;
		}
		if ( ZLIB_STREAM_END === inflate_get_status( $inflate ) ) {
			break;
		}
	}
	$budget -= strlen( $out );
	return '' === $out ? null : $out;
}

function roha_cv_docx_problem( $path, $plain ) {
	$macros   = 'Word files with macros are not accepted; please save your CV as a plain .docx or PDF.';
	$embedded = 'Word files with programs or other files inside are not accepted; please save your CV as a plain .docx or PDF.';
	$part_max = 40 * 1024 * 1024;

	$zip = new ZipArchive();
	if ( true !== $zip->open( $path, ZipArchive::RDONLY ) ) {
		return $plain;
	}
	$problem = '';
	if ( $zip->numFiles > 2000 || false === $zip->locateName( 'word/document.xml' ) || false === $zip->locateName( '[Content_Types].xml' ) ) {
		$problem = $plain;
	}
	// Zip bomb: limit the unpacked size of each part and of all parts.
	$total = 0;
	for ( $i = 0; ! $problem && $i < $zip->numFiles; $i++ ) {
		$stat   = $zip->statIndex( $i );
		$size   = isset( $stat['size'] ) ? (int) $stat['size'] : 0;
		$total += $size;
		if ( $size > $part_max || $total > 120 * 1024 * 1024 ) {
			$problem = 'This Word file is far larger when unpacked than a CV can be; please save your CV again as a plain .docx or PDF.';
		}
	}
	$bomb  = 'This Word file is far larger when unpacked than a CV can be; please save your CV again as a plain .docx or PDF.';
	$types = $problem ? '' : roha_cv_zip_part( $zip, '[Content_Types].xml', $part_max );
	if ( null === $types ) {
		$problem = $bomb;
		$types   = '';
	}
	if ( false !== stripos( $types, 'macroEnabled' ) || false !== stripos( $types, 'vbaProject' ) ) {
		$problem = $macros;
	}
	$fields = '';
	for ( $i = 0; ! $problem && $i < $zip->numFiles; $i++ ) {
		$entry    = strtolower( (string) $zip->getNameIndex( $i ) );
		$embedded_part = 0 === strpos( $entry, 'word/embeddings/' ) && ! preg_match( '~\.(png|jpe?g|gif|emf|wmf)$~', $entry );
		if ( false !== strpos( $entry, 'vbaproject' ) || false !== strpos( $entry, 'activex' ) ) {
			$problem = $macros;
		} elseif ( $embedded_part || false !== strpos( $entry, 'oleobject' ) || false !== strpos( $entry, 'afchunk' ) || preg_match( '~\.(exe|dll|com|bat|cmd|scr|msi|js|jse|vbs|vbe|wsf|ps1|jar|hta|lnk|mht|mhtml|html?|rtf)$~', $entry ) ) {
			$problem = $embedded;
		} elseif ( '.rels' === substr( $entry, -5 ) ) {
			$xml     = roha_cv_zip_part( $zip, (string) $zip->getNameIndex( $i ), $part_max );
			$problem = null === $xml ? $bomb : roha_cv_docx_rels_problem( $xml, $plain, $embedded );
		} elseif ( 0 === strpos( $entry, 'word/' ) && '.xml' === substr( $entry, -4 ) ) {
			$xml = roha_cv_zip_part( $zip, (string) $zip->getNameIndex( $i ), $part_max );
			if ( null === $xml ) {
				$problem = $bomb;
			} else {
				$fields .= roha_cv_docx_field_codes( $xml );
			}
		}
	}
	$zip->close();
	// Fields that run a program (DDE) or pull in another file. Word splits field codes over several
	// runs, so they are joined first; field names are not case-sensitive.
	if ( ! $problem && preg_match( '~\b(DDE|DDEAUTO|INCLUDETEXT)\b~i', $fields ) ) {
		$problem = 'Word files with fields that run programs or load other files are not accepted; please save your CV as a plain .docx or PDF.';
	}
	return $problem;
}

/**
 * One part of the zip, read in pieces so no more than $max bytes are ever unpacked (the sizes a zip
 * states can be made up), or null when it is larger.
 */
function roha_cv_zip_part( $zip, $name, $max ) {
	$stream = $zip->getStream( $name );
	if ( ! $stream ) {
		return '';
	}
	$out = '';
	while ( ! feof( $stream ) ) {
		$piece = fread( $stream, 1024 * 1024 );
		if ( false === $piece ) {
			break;
		}
		$out .= $piece;
		if ( strlen( $out ) > $max ) {
			fclose( $stream );
			return null;
		}
	}
	fclose( $stream );
	return $out;
}

/** Relationships may point outside the file only as hyperlinks; no imported chunks or OLE objects. */
function roha_cv_docx_rels_problem( $xml, $plain, $embedded ) {
	if ( '' === trim( $xml ) ) {
		return '';
	}
	$doc = new DOMDocument();
	if ( ! @$doc->loadXML( $xml, LIBXML_NONET ) ) {
		return $plain;
	}
	foreach ( $doc->getElementsByTagName( 'Relationship' ) as $rel ) {
		$type = strtolower( trim( $rel->getAttribute( 'Type' ) ) );
		$kind = substr( $type, strrpos( $type, '/' ) + 1 );
		if ( in_array( $kind, array( 'afchunk', 'oleobject', 'package', 'control' ), true ) ) {
			return $embedded;
		}
		// Only hyperlinks, or a path on the writer's own computer (Word records the Normal.dotm template
		// like this in most documents), may point outside: not the internet or a network share.
		$local = preg_match( '~^(?:file:///(?![/\\\\])|[A-Za-z]:[\\\\/]|/(?![/\\\\]))~i', trim( rawurldecode( $rel->getAttribute( 'Target' ) ) ) );
		if ( 0 === strcasecmp( trim( $rel->getAttribute( 'TargetMode' ) ), 'External' ) && 'hyperlink' !== $kind && ! $local ) {
			return 'Word files that load content from the internet or another computer are not accepted; please save your CV as a plain .docx or PDF.';
		}
	}
	return '';
}

/** The field instructions in one Word XML part, joined, with XML escapes undone. */
function roha_cv_docx_field_codes( $xml ) {
	preg_match_all( '~<(?:\w+:)?instrText\b[^>]*>(.*?)</(?:\w+:)?instrText>~s', $xml, $runs );
	preg_match_all( '~\b(?:\w+:)?instr\s*=\s*(["\'])(.*?)\1~s', $xml, $simple );
	return html_entity_decode( implode( '', $runs[1] ) . ' ' . implode( ' ', $simple[2] ), ENT_QUOTES | ENT_XML1, 'UTF-8' ) . ' ';
}

/** .doc: OLE stream names are UTF-16LE; a Word file has WordDocument, macros _VBA_PROJECT, objects ObjectPool. */
function roha_cv_doc_problem( $path, $plain ) {
	$bytes = (string) file_get_contents( $path );
	$u16   = function ( $s ) {
		return implode( "\0", str_split( $s ) ) . "\0";
	};
	if ( false === strpos( $bytes, $u16( 'WordDocument' ) ) ) {
		return $plain;
	}
	if ( false !== strpos( $bytes, $u16( '_VBA_PROJECT' ) ) ) {
		return 'Word files with macros are not accepted; please save your CV as a plain .docx or PDF.';
	}
	return false !== strpos( $bytes, $u16( 'ObjectPool' ) )
		? 'Word files with programs or other files inside are not accepted; please save your CV as a plain .docx or PDF.'
		: '';
}

/* ------------------------------------------------------------------ the locked CV folder */

/**
 * wp-content/uploads/roha-private-cv/: CVs waiting to go to the portal. Locked for Apache (.htaccess)
 * and IIS (web.config), with random file names; served only through roha_portal_cv_download().
 */
function roha_career_private_dir() {
	$dir = trailingslashit( wp_upload_dir()['basedir'] ) . 'roha-private-cv';
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}
	$guards = array(
		'.htaccess'  => "# CVs waiting for the Roha Health Portal: never served directly.\nRequire all denied\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n",
		'web.config' => "<?xml version=\"1.0\"?>\n<configuration><system.webServer><authorization><deny users=\"*\" /></authorization></system.webServer></configuration>\n",
		'index.php'  => "<?php\n// Silence.\n",
	);
	foreach ( $guards as $file => $content ) {
		if ( ! file_exists( $dir . '/' . $file ) ) {
			file_put_contents( $dir . '/' . $file, $content );
		}
	}
	return $dir;
}

/** Keep an uploaded CV in the locked folder. Returns the stored meta, or null. */
function roha_career_store_cv( $tmp, $name ) {
	$ext  = strtolower( pathinfo( $name, PATHINFO_EXTENSION ) );
	$file = bin2hex( random_bytes( 16 ) ) . '.' . $ext;
	$dest = roha_career_private_dir() . '/' . $file;
	if ( ! @move_uploaded_file( $tmp, $dest ) ) {
		return null;
	}
	@chmod( $dest, 0600 );
	return array(
		'file' => $file,
		'name' => sanitize_file_name( wp_basename( $name ) ),
		'size' => (int) filesize( $dest ),
	);
}

function roha_career_cv_path( $post_id ) {
	$cv = get_post_meta( $post_id, '_roha_cv', true );
	if ( ! is_array( $cv ) || empty( $cv['file'] ) || ! preg_match( '/^[a-f0-9]{32}\.(pdf|docx?)$/', $cv['file'] ) ) {
		return '';
	}
	$path = roha_career_private_dir() . '/' . $cv['file'];
	return is_file( $path ) ? $path : '';
}

/** Editors download a waiting CV from the entry screen (logged in, nonce, can edit the entry). */
function roha_portal_cv_download() {
	$post_id = isset( $_GET['entry'] ) ? absint( $_GET['entry'] ) : 0;
	if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) || ! wp_verify_nonce( isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '', 'roha_cv_' . $post_id ) ) {
		wp_die( 'You are not allowed to download this file.', 403 );
	}
	$path = roha_career_cv_path( $post_id );
	$cv   = get_post_meta( $post_id, '_roha_cv', true );
	if ( ! $path ) {
		wp_die( 'This CV is no longer here: it was sent to the Roha Health Portal.', 404 );
	}
	nocache_headers();
	header( 'Content-Type: application/octet-stream' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Content-Disposition: attachment; filename="' . str_replace( '"', '', $cv['name'] ) . '"' );
	header( 'Content-Length: ' . filesize( $path ) );
	readfile( $path );
	exit;
}
add_action( 'admin_post_roha_cv_download', 'roha_portal_cv_download' );

/* ------------------------------------------------------------------ website → portal */

/** Set when the website form saved an entry; the hourly job picks up what is still waiting. */
function roha_portal_mark_waiting( $post_id ) {
	update_post_meta( $post_id, '_roha_portal_status', 'waiting' );
	update_post_meta( $post_id, '_roha_portal', array( 'attempts' => 0 ) );
}

/**
 * Send one entry to the portal. Returns 'sent', 'waiting' (try again later), 'refused' (the portal
 * said no, for example a CV it would not take: kept here for an editor) or 'off' (not connected).
 */
function roha_portal_sync_entry( $post_id ) {
	if ( ! roha_portal_connected() ) {
		return 'off';
	}
	$fields = get_post_meta( $post_id, '_roha_form_fields', true );
	$extra  = get_post_meta( $post_id, '_roha_career', true );
	$state  = get_post_meta( $post_id, '_roha_portal', true );
	$state  = is_array( $state ) ? $state : array( 'attempts' => 0 );
	if ( ! is_array( $fields ) || ! is_array( $extra ) ) {
		return 'refused';
	}

	$payload = array(
		'website_entry_id' => (int) $post_id,
		'first_name'       => $fields['First Name'] ?? '',
		'last_name'        => $fields['Last Name'] ?? '',
		'email'            => $fields['Email'] ?? '',
		'phone'            => $fields['Phone'] ?? '',
		'specialty'        => $fields['Specialty'] ?? '',
		'location'         => $fields['Location'] ?? '',
		'about'            => $fields['Message'] ?? '',
		'years'            => (int) ( $extra['years'] ?? 0 ),
		'source'           => $extra['source'] ?? '',
		'consent'          => true,
		'consent_text'     => $extra['consent_text'] ?? '',
	);
	$path = roha_career_cv_path( $post_id );
	if ( $path ) {
		$cv             = get_post_meta( $post_id, '_roha_cv', true );
		$payload['cv'] = array( 'name' => $cv['name'], 'data' => base64_encode( (string) file_get_contents( $path ) ) );
	}
	$body = wp_json_encode( $payload );

	$response = wp_remote_post( roha_portal_url() . '/api/v1/intake/registration', array(
		'timeout' => 20,
		'headers' => roha_portal_signature_headers( $body ) + array( 'Content-Type' => 'application/json', 'Accept' => 'application/json' ),
		'body'    => $body,
	) );
	$code   = is_wp_error( $response ) ? 0 : (int) wp_remote_retrieve_response_code( $response );
	$answer = is_wp_error( $response ) ? array() : json_decode( (string) wp_remote_retrieve_body( $response ), true );
	$state['attempts'] = (int) ( $state['attempts'] ?? 0 ) + 1;
	$state['last_try'] = current_time( 'mysql' );

	if ( 200 === $code && is_array( $answer ) && 'ok' === ( $answer['status'] ?? '' ) ) {
		if ( $path ) {
			wp_delete_file( $path );
		}
		$state = array_merge( $state, array(
			'reference'        => sanitize_text_field( $answer['reference'] ?? '' ),
			'registration_url' => esc_url_raw( $answer['registration_url'] ?? '' ),
			'cv_url'           => esc_url_raw( $answer['cv_url'] ?? '' ),
			'sent'             => current_time( 'mysql' ),
			'error'            => '',
		) );
		update_post_meta( $post_id, '_roha_portal', $state );
		update_post_meta( $post_id, '_roha_portal_status', 'sent' );
		$fields['Talent pool ID'] = $state['reference'];
		$fields['CV']             = $state['cv_url'] ?: ( $fields['CV'] ?? 'None' );
		$fields['Portal record']  = $state['registration_url'];
		update_post_meta( $post_id, '_roha_form_fields', $fields );
		return 'sent';
	}

	if ( 422 === $code ) {
		$errors         = is_array( $answer['errors'] ?? null ) ? $answer['errors'] : array();
		$state['error'] = 'The portal refused it: ' . implode( ' ', array_map( function ( $e ) {
			return is_array( $e ) ? implode( ' ', $e ) : (string) $e;
		}, $errors ) );
		update_post_meta( $post_id, '_roha_portal', $state );
		update_post_meta( $post_id, '_roha_portal_status', 'refused' );
		return 'refused';
	}

	$state['error'] = is_wp_error( $response ) ? $response->get_error_message() : 'HTTP ' . $code;
	update_post_meta( $post_id, '_roha_portal', $state );
	// Hourly tries for three days, then an editor looks at it.
	update_post_meta( $post_id, '_roha_portal_status', $state['attempts'] >= 72 ? 'failed' : 'waiting' );
	return 'waiting';
}

/** Hourly: entries still waiting for the portal. */
function roha_portal_sync_waiting() {
	if ( ! roha_portal_connected() ) {
		return;
	}
	$ids = get_posts( array(
		'post_type'      => 'roha_form_entry',
		'post_status'    => 'any',
		'posts_per_page' => 20,
		'fields'         => 'ids',
		'meta_key'       => '_roha_portal_status',
		'meta_value'     => 'waiting',
		'orderby'        => 'ID',
		'order'          => 'ASC',
	) );
	foreach ( $ids as $id ) {
		roha_portal_sync_entry( $id );
	}
}
add_action( 'roha_portal_sync', 'roha_portal_sync_waiting' );

function roha_portal_schedule_sync() {
	if ( ! wp_next_scheduled( 'roha_portal_sync' ) ) {
		wp_schedule_event( time() + 300, 'hourly', 'roha_portal_sync' );
	}
}
add_action( 'init', 'roha_portal_schedule_sync' );

/* ------------------------------------------------------------------ portal → website */

function roha_portal_register_routes() {
	register_rest_route( 'roha/v1', '/career-entry', array(
		'methods'             => 'POST',
		'callback'            => 'roha_portal_receive_entry',
		// The signature is the check (below): the portal's server has no WordPress login.
		'permission_callback' => '__return_true',
	) );
}
add_action( 'rest_api_init', 'roha_portal_register_routes' );

/** A registration made on the portal's own form, saved as a Career entry (or updated, if sent again). */
function roha_portal_receive_entry( WP_REST_Request $request ) {
	$body      = (string) $request->get_body();
	$timestamp = (string) $request->get_header( 'x_roha_timestamp' );
	$signature = (string) $request->get_header( 'x_roha_signature' );
	if ( '' === roha_portal_key() ) {
		return new WP_REST_Response( array( 'status' => 'not_set_up' ), 404 );
	}
	$expected = roha_portal_signature_headers( $body, $timestamp )['X-Roha-Signature'];
	if ( ! ctype_digit( $timestamp ) || abs( time() - (int) $timestamp ) > 300 || ! hash_equals( $expected, $signature ) ) {
		return new WP_REST_Response( array( 'status' => 'bad_signature' ), 401 );
	}

	$data = json_decode( $body, true );
	if ( ! is_array( $data ) || empty( $data['reference'] ) || ! is_email( $data['email'] ?? '' ) ) {
		return new WP_REST_Response( array( 'status' => 'invalid' ), 422 );
	}
	$text = function ( $key, $multi = false ) use ( $data ) {
		$value = (string) ( $data[ $key ] ?? '' );
		return $multi ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
	};
	$reference = $text( 'reference' );
	$fields    = array(
		'First Name'          => $text( 'first_name' ),
		'Last Name'           => $text( 'last_name' ),
		'Email'               => sanitize_email( $data['email'] ),
		'Phone'               => $text( 'phone' ),
		'Specialty'           => $text( 'specialty' ),
		'Location'            => $text( 'location' ),
		'Years of experience' => (string) (int) ( $data['years'] ?? 0 ),
		'How they heard'      => $text( 'source' ) . ( ! empty( $data['tracking_code'] ) ? ' (code ' . $text( 'tracking_code' ) . ')' : '' ),
		'Message'             => $text( 'about', true ),
		'CV'                  => ! empty( $data['cv_url'] ) ? esc_url_raw( $data['cv_url'] ) : 'None',
		'Talent pool ID'      => $reference,
		'Portal record'       => esc_url_raw( (string) ( $data['registration_url'] ?? '' ) ),
		'Sent from'           => 'Roha Health Portal (careers.roha.health)',
	);

	// The same registration again (the person updated it, or the portal retried): update its entry
	// instead of adding one. Matched on the talent pool ID and the email together, so an ID that
	// comes round again (a portal database that was reset) never overwrites someone else's entry.
	$title    = 'Career — ' . $fields['First Name'] . ' ' . $fields['Last Name'] . ' (portal)';
	$existing = get_posts( array(
		'post_type'      => 'roha_form_entry',
		'post_status'    => 'any',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_query'     => array(
			array( 'key' => '_roha_portal_ref', 'value' => $reference ),
			array( 'key' => '_roha_form_email', 'value' => $fields['Email'] ),
		),
	) );
	if ( $existing ) {
		$post_id = (int) $existing[0];
		$lines = array();
		foreach ( $fields as $label => $value ) {
			if ( '' !== $value ) {
				$lines[] = $label . ': ' . $value;
			}
		}
		wp_update_post( array( 'ID' => $post_id, 'post_title' => $title, 'post_content' => implode( "\n", $lines ) ) );
		update_post_meta( $post_id, '_roha_form_fields', $fields );
	} else {
		$post_id = roha_save_form_entry( 'career', $title, $fields );
		if ( ! $post_id ) {
			return new WP_REST_Response( array( 'status' => 'not_saved' ), 500 );
		}
		update_post_meta( $post_id, '_roha_portal_ref', $reference );
		update_post_meta( $post_id, '_roha_portal_status', 'from_portal' );
		update_post_meta( $post_id, '_roha_form_visitor', array( 'ip' => '', 'user_agent' => 'Roha Health Portal', 'page' => esc_url_raw( (string) ( $data['registration_url'] ?? '' ) ), 'user_id' => 0 ) );
		update_post_meta( $post_id, '_roha_form_delivery', 'none' );
	}
	update_post_meta( $post_id, '_roha_portal', array( 'reference' => $reference, 'registration_url' => $fields['Portal record'], 'received' => current_time( 'mysql' ) ) );

	return new WP_REST_Response( array( 'status' => 'ok', 'entry_id' => $post_id ), 200 );
}

/* ------------------------------------------------------------------ the entry screen */

function roha_portal_entry_box( $post ) {
	$status = get_post_meta( $post->ID, '_roha_portal_status', true );
	$state  = get_post_meta( $post->ID, '_roha_portal', true );
	$state  = is_array( $state ) ? $state : array();
	$labels = array(
		'sent'        => 'In the portal',
		'from_portal' => 'Came from the portal',
		'waiting'     => 'Waiting to be sent',
		'refused'     => 'Refused by the portal',
		'failed'      => 'Not sent (gave up after 3 days)',
	);
	echo '<p><strong>' . esc_html( $labels[ $status ] ?? 'Not linked' ) . '</strong></p>';
	if ( ! empty( $state['reference'] ) ) {
		echo '<p>Talent pool ID: <code>' . esc_html( $state['reference'] ) . '</code></p>';
	}
	if ( ! empty( $state['registration_url'] ) ) {
		printf( '<p><a class="button" href="%s" target="_blank" rel="noopener noreferrer">Open in the portal</a></p>', esc_url( $state['registration_url'] ) );
	}
	if ( ! empty( $state['error'] ) && 'sent' !== $status ) {
		echo '<p style="color:#b32d2e;">' . esc_html( $state['error'] ) . '</p>';
	}
	if ( 'waiting' === $status && ! roha_portal_connected() ) {
		echo '<p class="description">The portal connection is not set up yet (ROHA_PORTAL_URL and ROHA_PORTAL_KEY in wp-content/roha-portal.php). It is sent once it is.</p>';
	}
	if ( roha_career_cv_path( $post->ID ) ) {
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=roha_cv_download&entry=' . $post->ID ), 'roha_cv_' . $post->ID );
		printf( '<p><a class="button" href="%s">Download the CV</a></p><p class="description">Kept here only until the portal has it.</p>', esc_url( $url ) );
	}
}

function roha_portal_entry_meta_box( $post ) {
	if ( 'career' === get_post_meta( $post->ID, '_roha_form_type', true ) && get_post_meta( $post->ID, '_roha_portal_status', true ) ) {
		add_meta_box( 'roha_portal', 'Roha Health Portal', 'roha_portal_entry_box', 'roha_form_entry', 'side', 'high' );
	}
}
add_action( 'add_meta_boxes_roha_form_entry', 'roha_portal_entry_meta_box', 20 );
