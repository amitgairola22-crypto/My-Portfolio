( function () {
	function tick( el ) {
		var target = new Date( el.getAttribute( 'data-target' ) ).getTime();

		function update() {
			var now = Date.now();
			var diff = Math.max( 0, target - now );
			var d = Math.floor( diff / 86400000 );
			var h = Math.floor( diff / 3600000 ) % 24;
			var m = Math.floor( diff / 60000 ) % 60;
			var s = Math.floor( diff / 1000 ) % 60;
			var values = { days: d, hours: h, minutes: m, seconds: s };
			Object.keys( values ).forEach( function ( unit ) {
				var span = el.querySelector( '[data-unit="' + unit + '"]' );
				if ( span ) {
					span.textContent = String( values[ unit ] ).padStart( 2, '0' );
				}
			} );
		}

		update();
		setInterval( update, 1000 );
	}

	document.querySelectorAll( '.cop-countdown' ).forEach( tick );
} )();
