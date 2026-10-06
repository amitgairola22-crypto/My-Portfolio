( function () {
	document.querySelectorAll( '.cop-field' ).forEach( function ( field ) {
		var chips = field.querySelectorAll( '.cop-field__chip' );
		var cards = field.querySelectorAll( '.cop-field__card' );

		chips.forEach( function ( chip ) {
			chip.addEventListener( 'click', function () {
				var series = chip.getAttribute( 'data-series' );

				chips.forEach( function ( c ) {
					c.classList.toggle( 'is-active', c === chip );
				} );

				cards.forEach( function ( card ) {
					var show = series === 'all' || card.getAttribute( 'data-series' ) === series;
					card.style.display = show ? '' : 'none';
				} );
			} );
		} );
	} );
} )();
