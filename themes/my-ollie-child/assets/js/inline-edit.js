/* City of Palms — front-end inline text editing.
   Loaded only for logged-in editors (PHP gates the enqueue).
   Requires: [data-cop-key] spans rendered by cop_text() in PHP patterns.  */

( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', init );

	function init() {
		var spans = document.querySelectorAll( '[data-cop-key]' );
		if ( ! spans.length ) return;

		var changes = {};
		var isDirty = false;

		/* ── Make each cop-text span editable ── */
		spans.forEach( function ( span ) {
			span.setAttribute( 'contenteditable', 'true' );
			span.setAttribute( 'spellcheck', 'false' );
			span.setAttribute( 'role', 'textbox' );
			span.setAttribute( 'aria-multiline', 'true' );
			span.setAttribute( 'aria-label', 'Edit: ' + span.dataset.copKey.replace( /_/g, ' ' ) );

			span.addEventListener( 'input', function () {
				changes[ span.dataset.copKey ] = span.innerHTML;
				if ( ! isDirty ) markDirty();
			} );

			/* Enter → line break, not block element */
			span.addEventListener( 'keydown', function ( e ) {
				if ( e.key === 'Enter' ) {
					e.preventDefault();
					document.execCommand( 'insertLineBreak' );
				}
			} );

			/* Paste → strip to plain text */
			span.addEventListener( 'paste', function ( e ) {
				e.preventDefault();
				var text = ( e.clipboardData || window.clipboardData ).getData( 'text/plain' );
				document.execCommand( 'insertText', false, text );
			} );
		} );

		/* ── Build the save bar ── */
		var bar = document.createElement( 'div' );
		bar.id        = 'cop-edit-bar';
		bar.className = 'cop-edit-bar';
		bar.setAttribute( 'role', 'status' );
		bar.setAttribute( 'aria-live', 'polite' );
		bar.innerHTML =
			'<span class="cop-edit-bar__indicator"></span>' +
			'<span class="cop-edit-bar__msg"></span>' +
			'<div class="cop-edit-bar__actions">' +
				'<button class="cop-edit-bar__discard" type="button">Discard</button>' +
				'<button class="cop-edit-bar__save" type="button">Save Changes</button>' +
			'</div>';
		document.body.appendChild( bar );

		var msgEl      = bar.querySelector( '.cop-edit-bar__msg' );
		var saveBtn    = bar.querySelector( '.cop-edit-bar__save' );
		var discardBtn = bar.querySelector( '.cop-edit-bar__discard' );

		function markDirty() {
			isDirty = true;
			msgEl.textContent = 'You have unsaved changes';
			bar.classList.add( 'is-visible' );
			bar.classList.remove( 'is-saved', 'is-error' );
		}

		function markSaved( count ) {
			isDirty = false;
			msgEl.textContent = count + ' change' + ( count !== 1 ? 's' : '' ) + ' saved';
			bar.classList.remove( 'is-visible' );
			bar.classList.add( 'is-saved' );
			saveBtn.textContent = 'Save Changes';
			saveBtn.disabled    = false;
			setTimeout( function () {
				bar.classList.remove( 'is-saved' );
			}, 2500 );
		}

		function markError( msg ) {
			msgEl.textContent   = msg || 'Save failed — please try again';
			saveBtn.textContent = 'Save Changes';
			saveBtn.disabled    = false;
			bar.classList.add( 'is-error' );
		}

		/* ── Save ── */
		saveBtn.addEventListener( 'click', function () {
			var keys = Object.keys( changes );
			if ( ! isDirty || ! keys.length ) return;

			saveBtn.textContent = 'Saving…';
			saveBtn.disabled    = true;
			bar.classList.remove( 'is-error' );

			var body = 'action=cop_save_text&nonce=' + encodeURIComponent( COP_EDIT.nonce );
			keys.forEach( function ( k ) {
				body += '&changes[' + encodeURIComponent( k ) + ']=' + encodeURIComponent( changes[ k ] );
			} );

			fetch( COP_EDIT.ajax_url, {
				method:  'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body:    body,
			} )
				.then( function ( r ) { return r.json(); } )
				.then( function ( data ) {
					if ( data.success ) {
						keys.forEach( function ( k ) { delete changes[ k ]; } );
						markSaved( data.data.count );
					} else {
						markError( data.data || null );
					}
				} )
				.catch( function () { markError(); } );
		} );

		/* ── Discard ── */
		discardBtn.addEventListener( 'click', function () {
			if ( ! isDirty ) return;
			if ( window.confirm( 'Discard all unsaved changes and reload the page?' ) ) {
				window.location.reload();
			}
		} );

		/* ── Warn before navigating away with unsaved changes ── */
		window.addEventListener( 'beforeunload', function ( e ) {
			if ( isDirty ) {
				e.preventDefault();
				e.returnValue = '';
			}
		} );
	}
} )();
