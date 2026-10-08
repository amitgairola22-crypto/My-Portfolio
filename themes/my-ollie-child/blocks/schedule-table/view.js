( function () {
	document.querySelectorAll( '.cop-schedule-table' ).forEach( function ( table ) {
		var tabs   = table.querySelectorAll( '.cop-day-tab' );
		var panels = table.querySelectorAll( '.cop-day-panel' );

		tabs.forEach( function ( tab ) {
			tab.addEventListener( 'click', function () {
				var day = tab.dataset.day;

				tabs.forEach( function ( t ) {
					var on = t.dataset.day === day;
					t.classList.toggle( 'cop-day-tab--active', on );
					t.setAttribute( 'aria-selected', on ? 'true' : 'false' );
					if ( on ) { t.setAttribute( 'aria-current', 'date' ); }
					else      { t.removeAttribute( 'aria-current' ); }
				} );

				panels.forEach( function ( p ) {
					if ( p.dataset.day === day ) {
						p.removeAttribute( 'hidden' );
					} else {
						p.setAttribute( 'hidden', '' );
					}
				} );

				table.dataset.active = day;
			} );
		} );
	} );
} )();
