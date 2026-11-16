/* Box Score team toggle — switches away/home panel without a page reload */
(function () {
	document.querySelectorAll( '.cop-box-score' ).forEach( function ( section ) {
		const btns   = section.querySelectorAll( '.cop-box-score__toggle-btn' );
		const panels = section.querySelectorAll( '.cop-box-score__panel' );

		btns.forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				const target = btn.dataset.target;

				btns.forEach( function ( b ) {
					b.classList.toggle( 'is-active', b.dataset.target === target );
					b.setAttribute( 'aria-selected', b.dataset.target === target ? 'true' : 'false' );
				} );

				panels.forEach( function ( panel ) {
					if ( panel.dataset.side === target ) {
						panel.removeAttribute( 'hidden' );
					} else {
						panel.setAttribute( 'hidden', '' );
					}
				} );

				section.dataset.active = target;
			} );
		} );
	} );
} )();
