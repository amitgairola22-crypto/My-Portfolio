/* City of Palms — front-end row/array editing.
   Companion to inline-edit.js. Loaded for logged-in editors only.
   Requires COP_EDIT (ajax_url, nonce, edit_mode) from inline-edit.js enqueue.
   Scans [data-cop-rows] containers; schema defined by data-cop-schema JSON.
   Edit mode is shared with inline-edit.js via COP_ROWS.editMode flag. */

( function () {
	'use strict';

	/* Public handle so inline-edit.js save handler can reach rowChanges. */
	window.COP_ROWS = {
		editMode:   !! COP_EDIT.edit_mode,
		rowChanges: {},     /* { key: [ {…}, {…} ] } */
		isDirty:    false,
	};

	document.addEventListener( 'DOMContentLoaded', init );

	/* ── Bootstrap ──────────────────────────────────────────────────────── */

	function init() {
		var containers = document.querySelectorAll( '[data-cop-rows]' );
		if ( ! containers.length ) return;

		containers.forEach( function ( container ) {
			var key    = container.dataset.copRows;
			var schema = parseSchema( container.dataset.copSchema );
			if ( ! key || ! schema.length ) return;

			/* Snapshot current row data from DOM on load. */
			COP_ROWS.rowChanges[ key ] = snapshotRows( container, schema );

			/* Inject controls; shown/hidden by edit mode. */
			injectRowControls( container, schema );
			injectAddButton( container, schema, key );
		} );

		applyEditMode( COP_ROWS.editMode );

		/* Listen for inline-edit.js broadcasting a toggle. */
		document.addEventListener( 'cop:edit-mode-changed', function ( e ) {
			COP_ROWS.editMode = e.detail.on;
			applyEditMode( e.detail.on );
		} );
	}

	/* ── Schema ─────────────────────────────────────────────────────────── */

	function parseSchema( raw ) {
		if ( ! raw ) return [];
		try {
			var s = JSON.parse( raw );
			return Array.isArray( s ) ? s : [];
		} catch ( e ) { return []; }
	}

	/* ── Snapshot current DOM values into an array of plain objects ─────── */

	function snapshotRows( container, schema ) {
		var rows   = [];
		var fields = schema.map( function ( f ) { return f.name; } );

		container.querySelectorAll( '[data-cop-row-index]' ).forEach( function ( rowEl ) {
			var obj = {};
			fields.forEach( function ( field ) {
				var el = rowEl.querySelector( '[data-cop-field="' + field + '"]' );
				obj[ field ] = el ? el.textContent.trim() : ( rowEl.dataset[ 'copField' + cap( field ) ] || '' );
			} );
			/* Fallback: read from data-cop-* attributes set by PHP if elements missing */
			if ( Object.keys( obj ).every( function ( k ) { return obj[ k ] === ''; } ) ) {
				fields.forEach( function ( field ) {
					obj[ field ] = rowEl.dataset[ 'cop' + cap( field ) ] || '';
				} );
			}
			rows.push( obj );
		} );
		return rows;
	}

	function cap( s ) {
		return s.charAt( 0 ).toUpperCase() + s.slice( 1 );
	}

	/* ── Inject edit/delete buttons on each row ─────────────────────────── */

	function injectRowControls( container, schema ) {
		container.querySelectorAll( '[data-cop-row-index]' ).forEach( function ( rowEl ) {
			if ( rowEl.querySelector( '.cop-row-controls' ) ) return;

			var key = container.dataset.copRows;
			var idx = parseInt( rowEl.dataset.copRowIndex, 10 );

			var ctrl = document.createElement( 'span' );
			ctrl.className = 'cop-row-controls';

			var editBtn = document.createElement( 'button' );
			editBtn.type      = 'button';
			editBtn.className = 'cop-row-btn cop-row-btn--edit';
			editBtn.title     = 'Edit row';
			editBtn.innerHTML = '&#9998;';
			editBtn.addEventListener( 'click', function ( e ) {
				e.stopPropagation();
				openEditor( rowEl, container, schema, key, idx );
			} );

			var delBtn = document.createElement( 'button' );
			delBtn.type      = 'button';
			delBtn.className = 'cop-row-btn cop-row-btn--delete';
			delBtn.title     = 'Delete row';
			delBtn.innerHTML = '&times;';
			delBtn.addEventListener( 'click', function ( e ) {
				e.stopPropagation();
				deleteRow( rowEl, container, key, idx );
			} );

			ctrl.appendChild( editBtn );
			ctrl.appendChild( delBtn );
			rowEl.appendChild( ctrl );
		} );
	}

	function injectAddButton( container, schema, key ) {
		if ( container.querySelector( '.cop-rows-add' ) ) return;

		var btn = document.createElement( 'button' );
		btn.type      = 'button';
		btn.className = 'cop-rows-add';
		btn.textContent = '+ Add row';
		btn.addEventListener( 'click', function () {
			openAddEditor( container, schema, key );
		} );

		container.after( btn );
		container.dataset.copAddBtn = '1';
	}

	/* ── Show/hide controls based on edit mode ───────────────────────────── */

	function applyEditMode( on ) {
		document.querySelectorAll( '.cop-row-controls' ).forEach( function ( el ) {
			el.style.display = on ? 'flex' : 'none';
		} );
		document.querySelectorAll( '.cop-rows-add' ).forEach( function ( el ) {
			el.style.display = on ? 'block' : 'none';
		} );
		/* Close any open editors when turning off */
		if ( ! on ) {
			document.querySelectorAll( '.cop-row-editor' ).forEach( function ( ed ) {
				ed.remove();
			} );
		}
	}

	/* ── Inline row editor ───────────────────────────────────────────────── */

	function buildEditorForm( schema, values, onSave, onCancel ) {
		var form = document.createElement( 'div' );
		form.className = 'cop-row-editor';

		var grid = document.createElement( 'div' );
		grid.className = 'cop-row-editor__grid';

		var inputs = {};
		schema.forEach( function ( field ) {
			var label = document.createElement( 'label' );
			label.className   = 'cop-row-editor__label';
			label.textContent = field.label;

			var input = document.createElement( 'input' );
			input.type      = 'text';
			input.className = 'cop-row-editor__input';
			input.value     = values[ field.name ] || '';
			input.dataset.field = field.name;

			inputs[ field.name ] = input;
			label.appendChild( input );
			grid.appendChild( label );
		} );

		var actions = document.createElement( 'div' );
		actions.className = 'cop-row-editor__actions';

		var saveBtn = document.createElement( 'button' );
		saveBtn.type      = 'button';
		saveBtn.className = 'cop-row-editor__save';
		saveBtn.textContent = 'Save row';
		saveBtn.addEventListener( 'click', function () {
			var data = {};
			schema.forEach( function ( f ) {
				data[ f.name ] = inputs[ f.name ].value.trim();
			} );
			onSave( data );
		} );

		var cancelBtn = document.createElement( 'button' );
		cancelBtn.type      = 'button';
		cancelBtn.className = 'cop-row-editor__cancel';
		cancelBtn.textContent = 'Cancel';
		cancelBtn.addEventListener( 'click', onCancel );

		actions.appendChild( saveBtn );
		actions.appendChild( cancelBtn );
		form.appendChild( grid );
		form.appendChild( actions );
		return form;
	}

	function openEditor( rowEl, container, schema, key, idx ) {
		closeOpenEditors();

		/* Highlight the row being edited */
		rowEl.classList.add( 'cop-row--editing' );

		var current = COP_ROWS.rowChanges[ key ][ idx ] || {};

		var form = buildEditorForm( schema, current,
			function onSave( data ) {
				COP_ROWS.rowChanges[ key ][ idx ] = data;
				updateRowDisplay( rowEl, container, schema, data );
				rowEl.classList.remove( 'cop-row--editing' );
				form.remove();
				markDirty();
			},
			function onCancel() {
				rowEl.classList.remove( 'cop-row--editing' );
				form.remove();
			}
		);

		/* Insert after the container (not inside it) to avoid grid/column layout issues */
		var addBtn = container.nextElementSibling;
		if ( addBtn && addBtn.classList.contains( 'cop-rows-add' ) ) {
			addBtn.after( form );
		} else {
			container.after( form );
		}
		form.querySelector( '.cop-row-editor__input' ).focus();
		form.scrollIntoView( { behavior: 'smooth', block: 'nearest' } );
	}

	function openAddEditor( container, schema, key ) {
		closeOpenEditors();

		var form = buildEditorForm( schema, {},
			function onSave( data ) {
				COP_ROWS.rowChanges[ key ].push( data );
				var newIdx = COP_ROWS.rowChanges[ key ].length - 1;
				var newRow = renderNewRow( container, schema, data, newIdx, key );
				container.appendChild( newRow );
				injectRowControls( container, schema );
				form.remove();
				markDirty();
			},
			function onCancel() { form.remove(); }
		);

		/* Insert after add button if present, else after container */
		var addBtn = container.nextElementSibling;
		if ( addBtn && addBtn.classList.contains( 'cop-rows-add' ) ) {
			addBtn.after( form );
		} else {
			container.after( form );
		}
		form.querySelector( '.cop-row-editor__input' ).focus();
		form.scrollIntoView( { behavior: 'smooth', block: 'nearest' } );
	}

	function closeOpenEditors() {
		document.querySelectorAll( '.cop-row-editor' ).forEach( function ( el ) { el.remove(); } );
		document.querySelectorAll( '.cop-row--editing' ).forEach( function ( el ) { el.classList.remove( 'cop-row--editing' ); } );
	}

	/* ── Delete a row ───────────────────────────────────────────────────── */

	function deleteRow( rowEl, container, key, idx ) {
		if ( ! window.confirm( 'Delete this row?' ) ) return;

		COP_ROWS.rowChanges[ key ].splice( idx, 1 );
		rowEl.remove();

		/* Re-index remaining rows */
		container.querySelectorAll( '[data-cop-row-index]' ).forEach( function ( el, i ) {
			el.dataset.copRowIndex = i;
		} );

		markDirty();
	}

	/* ── Re-render a row's visible text after editing ───────────────────── */

	function updateRowDisplay( rowEl, container, schema, data ) {
		schema.forEach( function ( field ) {
			var el = rowEl.querySelector( '[data-cop-field="' + field.name + '"]' );
			if ( el ) el.textContent = data[ field.name ];
		} );
		/* Update data-search if present (alumni cards) */
		if ( rowEl.hasAttribute( 'data-search' ) ) {
			rowEl.dataset.search = Object.values( data ).join( ' ' ).toLowerCase();
		}
	}

	/* ── Render a brand-new row element (append path) ───────────────────── */

	function renderNewRow( container, schema, data, idx, key ) {
		/* Generic fallback: a plain div with field spans.
		   Specific layouts (cop-about-champ, cop-alumni-card, etc.) are
		   handled by page-specific CSS rules on data-cop-row-index. */
		var row = document.createElement( 'div' );
		row.className         = 'cop-row-new';
		row.dataset.copRowIndex = idx;

		schema.forEach( function ( field ) {
			var span = document.createElement( 'span' );
			span.dataset.copField = field.name;
			span.textContent      = data[ field.name ] || '';
			row.appendChild( span );
		} );
		return row;
	}

	/* ── Dirty / save integration ────────────────────────────────────────── */

	function markDirty() {
		COP_ROWS.isDirty = true;
		/* Fire event so inline-edit.js save bar picks it up */
		document.dispatchEvent( new CustomEvent( 'cop:rows-dirty' ) );
	}

} )();
