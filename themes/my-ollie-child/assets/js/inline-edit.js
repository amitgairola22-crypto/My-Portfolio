/* City of Palms — front-end inline text editing.
   Loaded for all logged-in editors.
   Edit mode (ON/OFF) is controlled by the admin-bar toggle.
   When OFF: spans exist in DOM but are NOT contenteditable — no accidental edits.
   When ON:  spans become contenteditable; save bar tracks changes. */

( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', init );

	function init() {
		var spans    = document.querySelectorAll( '[data-cop-key]' );
		var editMode = !! COP_EDIT.edit_mode;
		var changes  = {};
		var isDirty  = false;

		/* ── Build save bar (always; hidden until needed) ── */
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
			'</div>' +
			'<div class="cop-edit-bar__confirm">' +
				'<button class="cop-edit-bar__confirm-cancel" type="button">Keep editing</button>' +
				'<button class="cop-edit-bar__confirm-yes" type="button">Yes, discard</button>' +
			'</div>';
		document.body.appendChild( bar );

		var msgEl        = bar.querySelector( '.cop-edit-bar__msg' );
		var saveBtn      = bar.querySelector( '.cop-edit-bar__save' );
		var discardBtn   = bar.querySelector( '.cop-edit-bar__discard' );
		var confirmYes   = bar.querySelector( '.cop-edit-bar__confirm-yes' );
		var confirmNo    = bar.querySelector( '.cop-edit-bar__confirm-cancel' );
		var pendingConfirm = null;

		function askDiscard( onConfirm ) {
			pendingConfirm       = onConfirm;
			msgEl.textContent    = 'Discard all unsaved changes?';
			bar.classList.add( 'is-confirming' );
		}

		function cancelDiscard() {
			pendingConfirm = null;
			bar.classList.remove( 'is-confirming' );
			if ( isDirty ) msgEl.textContent = 'You have unsaved changes';
		}

		confirmYes.addEventListener( 'click', function () {
			var fn = pendingConfirm;
			pendingConfirm = null;
			if ( fn ) fn();
		} );
		confirmNo.addEventListener( 'click', cancelDiscard );

		/* ── Apply / remove edit mode ── */
		function applyEditMode( on ) {
			spans.forEach( function ( span ) {
				if ( on ) {
					span.setAttribute( 'contenteditable', 'true' );
					span.setAttribute( 'spellcheck', 'false' );
					span.setAttribute( 'role', 'textbox' );
					span.setAttribute( 'aria-multiline', 'true' );
					span.setAttribute( 'aria-label', 'Edit: ' + span.dataset.copKey.replace( /_/g, ' ' ) );
					span.classList.add( 'cop-editable--active' );
				} else {
					span.removeAttribute( 'contenteditable' );
					span.removeAttribute( 'role' );
					span.removeAttribute( 'aria-multiline' );
					span.removeAttribute( 'aria-label' );
					span.classList.remove( 'cop-editable--active' );
				}
			} );
		}

		/* ── Wire up input handlers once (only matters when ON) ── */
		spans.forEach( function ( span ) {
			span.addEventListener( 'input', function () {
				if ( ! editMode ) return;
				changes[ span.dataset.copKey ] = span.innerHTML;
				if ( ! isDirty ) markDirty();
			} );
			span.addEventListener( 'keydown', function ( e ) {
				if ( ! editMode ) return;
				if ( e.key === 'Enter' ) {
					e.preventDefault();
					document.execCommand( 'insertLineBreak' );
				}
			} );
			span.addEventListener( 'paste', function ( e ) {
				if ( ! editMode ) return;
				e.preventDefault();
				var text = ( e.clipboardData || window.clipboardData ).getData( 'text/plain' );
				document.execCommand( 'insertText', false, text );
			} );
		} );

		/* Apply initial state from server */
		applyEditMode( editMode );

		/* ── Admin bar toggle ── */
		var toggleLink = document.querySelector( '#wp-admin-bar-cop-edit-mode > .ab-item' );
		if ( toggleLink ) {
			toggleLink.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				if ( isDirty ) {
					askDiscard( function () {
						isDirty = false;
						bar.classList.remove( 'is-visible', 'is-saved', 'is-error', 'is-confirming' );
						Object.keys( changes ).forEach( function ( k ) { delete changes[ k ]; } );
						if ( window.COP_ROWS ) window.COP_ROWS.isDirty = false;
						doToggle();
					} );
					return;
				}
				doToggle();
			} );
		}

		function doToggle() {
			var body = 'action=cop_toggle_edit_mode&nonce=' + encodeURIComponent( COP_EDIT.nonce );
			fetch( COP_EDIT.ajax_url, {
				method:  'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body:    body,
			} )
				.then( function ( r ) { return r.json(); } )
				.then( function ( data ) {
					if ( ! data.success ) return;
					editMode = data.data.edit_mode;
					applyEditMode( editMode );
					updateToggleUI( editMode );
					/* Notify rows engine of toggle */
					document.dispatchEvent( new CustomEvent( 'cop:edit-mode-changed', { detail: { on: editMode } } ) );
				} );
		}

		function updateToggleUI( on ) {
			var toggle = document.getElementById( 'cop-ab-toggle' );
			if ( ! toggle ) return;
			var track  = toggle.querySelector( '.cop-ab-toggle__track' );
			var thumb  = toggle.querySelector( '.cop-ab-toggle__thumb' );
			var label  = toggle.querySelector( '.cop-ab-toggle__label' );

			toggle.classList.toggle( 'is-on',  on );
			toggle.classList.toggle( 'is-off', ! on );

			if ( track ) track.style.background = on ? '#E0A72C' : '#555';
			if ( thumb ) thumb.style.left       = on ? '17px'    : '3px';
			if ( label ) {
				label.textContent  = on ? 'Editing ON' : 'Editing OFF';
				label.style.color  = on ? '#E0A72C'    : '#aaa';
			}
		}

		/* ── Save bar helpers ── */
		function markDirty() {
			isDirty = true;
			msgEl.textContent = 'You have unsaved changes';
			bar.classList.add( 'is-visible' );
			bar.classList.remove( 'is-saved', 'is-error' );
		}

		function markSaved( count ) {
			isDirty = false;
			msgEl.textContent = 'Changes saved';
			bar.classList.remove( 'is-visible' );
			bar.classList.add( 'is-saved' );
			saveBtn.textContent = 'Save Changes';
			saveBtn.disabled    = false;
			setTimeout( function () { bar.classList.remove( 'is-saved' ); }, 2500 );
		}

		function markError( msg ) {
			msgEl.textContent   = msg || 'Save failed — please try again';
			saveBtn.textContent = 'Save Changes';
			saveBtn.disabled    = false;
			bar.classList.add( 'is-error' );
		}

		/* ── Listen for rows engine marking dirty ── */
		document.addEventListener( 'cop:rows-dirty', function () {
			if ( ! isDirty ) markDirty();
		} );

		/* ── Save ── */
		saveBtn.addEventListener( 'click', function () {
			var textKeys = Object.keys( changes );
			var rowsData = ( window.COP_ROWS && window.COP_ROWS.isDirty ) ? window.COP_ROWS.rowChanges : {};
			var rowKeys  = Object.keys( rowsData );

			if ( ! isDirty || ( ! textKeys.length && ! rowKeys.length ) ) return;

			saveBtn.textContent = 'Saving…';
			saveBtn.disabled    = true;
			bar.classList.remove( 'is-error' );

			/* Build all save promises */
			var promises = [];

			/* Text saves (batch) */
			if ( textKeys.length ) {
				var body = 'action=cop_save_text&nonce=' + encodeURIComponent( COP_EDIT.nonce );
				textKeys.forEach( function ( k ) {
					body += '&changes[' + encodeURIComponent( k ) + ']=' + encodeURIComponent( changes[ k ] );
				} );
				promises.push(
					fetch( COP_EDIT.ajax_url, {
						method:  'POST',
						headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
						body:    body,
					} ).then( function ( r ) { return r.json(); } )
				);
			}

			/* Row saves (one request per changed key) */
			rowKeys.forEach( function ( key ) {
				var rowBody = 'action=cop_save_rows&nonce=' + encodeURIComponent( COP_EDIT.nonce )
				            + '&key=' + encodeURIComponent( key )
				            + '&rows=' + encodeURIComponent( JSON.stringify( rowsData[ key ] ) );
				promises.push(
					fetch( COP_EDIT.ajax_url, {
						method:  'POST',
						headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
						body:    rowBody,
					} ).then( function ( r ) { return r.json(); } )
				);
			} );

			Promise.all( promises )
				.then( function ( results ) {
					var allOk = results.every( function ( d ) { return d && d.success; } );
					if ( allOk ) {
						textKeys.forEach( function ( k ) { delete changes[ k ]; } );
						if ( window.COP_ROWS ) {
							window.COP_ROWS.isDirty = false;
						}
						var totalCount = results.reduce( function ( sum, d ) {
							return sum + ( ( d.data && d.data.count ) ? d.data.count : 1 );
						}, 0 );
						markSaved( totalCount );
					} else {
						markError( 'Some saves failed — please try again' );
					}
				} )
				.catch( function () { markError(); } );
		} );

		/* ── Discard ── */
		discardBtn.addEventListener( 'click', function () {
			if ( ! isDirty ) return;
			askDiscard( function () {
				isDirty = false;
				window.location.reload();
			} );
		} );

		/* ── Warn on navigate with unsaved changes ── */
		window.addEventListener( 'beforeunload', function ( e ) {
			if ( isDirty ) { e.preventDefault(); e.returnValue = ''; }
		} );
	}
} )();
