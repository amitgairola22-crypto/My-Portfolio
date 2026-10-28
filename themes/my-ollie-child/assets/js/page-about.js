( function () {
	var tabs   = document.querySelectorAll( '.cop-about-tab' );
	var panels = document.querySelectorAll( '.cop-about-panel' );

	if ( ! tabs.length ) {
		return;
	}

	function activateTab( key ) {
		var found = false;
		tabs.forEach( function ( t ) {
			if ( t.dataset.tab === key ) { found = true; }
		} );
		if ( ! found ) {
			return;
		}

		tabs.forEach( function ( t ) {
			var on = t.dataset.tab === key;
			t.classList.toggle( 'cop-about-tab--active', on );
			t.setAttribute( 'aria-selected', on ? 'true' : 'false' );
		} );

		panels.forEach( function ( p ) {
			if ( p.dataset.tab === key ) {
				p.removeAttribute( 'hidden' );
			} else {
				p.setAttribute( 'hidden', '' );
			}
		} );
	}

	tabs.forEach( function ( tab ) {
		tab.addEventListener( 'click', function () {
			activateTab( tab.dataset.tab );
			history.replaceState( null, '', '#' + tab.dataset.tab );
		} );
	} );

	// Deep-linking: /about/#alumni (the "Where are they now" nav item)
	// lands straight on that tab instead of the History default.
	if ( window.location.hash ) {
		activateTab( window.location.hash.slice( 1 ) );
	}

	// Clicking the same nav link while already on /about/ only changes the
	// URL hash (no page load), so the check above never re-runs. Listen for
	// hashchange too, or the tab silently doesn't switch in that case.
	window.addEventListener( 'hashchange', function () {
		activateTab( window.location.hash.slice( 1 ) );
	} );

	var search = document.querySelector( '.cop-alumni-search__input' );
	if ( search ) {
		search.addEventListener( 'input', function () {
			var q = search.value.trim().toLowerCase();
			document.querySelectorAll( '.cop-alumni-card' ).forEach( function ( card ) {
				var match = ! q || ( card.dataset.search || '' ).indexOf( q ) !== -1;
				card.style.display = match ? '' : 'none';
			} );
		} );
	}
} )();
