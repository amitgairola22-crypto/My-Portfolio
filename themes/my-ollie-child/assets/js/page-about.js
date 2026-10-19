( function () {
	var tabs   = document.querySelectorAll( '.cop-about-tab' );
	var panels = document.querySelectorAll( '.cop-about-panel' );

	tabs.forEach( function ( tab ) {
		tab.addEventListener( 'click', function () {
			var key = tab.dataset.tab;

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
		} );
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
