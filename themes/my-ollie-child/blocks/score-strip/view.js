/* Score strip live polling — updates ticker tiles every 25 s without a page reload.
   Spec §8: polled REST endpoint, stale state shows timestamp not frozen score. */
( function () {
	'use strict';

	const INTERVAL = 25000; // 25 seconds

	const strips = document.querySelectorAll( '.cop-score-strip[data-endpoint]' );
	if ( ! strips.length ) return;

	/* ── Fetch the ticker endpoint ── */
	async function fetchTicker( endpoint ) {
		const r = await fetch( endpoint, { cache: 'no-store' } );
		if ( ! r.ok ) throw new Error( 'HTTP ' + r.status );
		return r.json();
	}

	/* ── Format a time string from epoch for the "Updated at" label ── */
	function timeLabel( epochSeconds ) {
		const d = new Date( epochSeconds * 1000 );
		return 'Updated ' + d.toLocaleTimeString( [], { hour: 'numeric', minute: '2-digit' } ) + ' ET';
	}

	/* ── Update a single strip with fresh data ── */
	function updateStrip( strip, data ) {
		data.games.forEach( function ( game ) {
			const tile = strip.querySelector( '[data-game-id="' + game.id + '"]' );
			if ( ! tile ) return;

			const isLive   = game.status === 'in_progress';
			const isFinal  = game.status === 'final';
			const hasDim   = game.home_winner || game.away_winner;

			/* CSS class on tile */
			tile.className = 'cop-score-tile cop-score-tile--' + ( isLive ? 'live' : game.status );
			tile.dataset.status = game.status;

			/* Status label */
			const statusWrap = tile.querySelector( '[data-field="status-label"]' );
			if ( statusWrap ) {
				const textEl = statusWrap.querySelector( '.cop-score-tile__status-text' );
				if ( textEl ) textEl.textContent = game.status_label;
				statusWrap.className = 'cop-score-tile__status' + ( isLive ? ' cop-score-tile__status--live' : '' );
			}

			/* Team rows */
			[ 'home', 'away' ].forEach( function ( side ) {
				const row = tile.querySelector( '[data-side="' + side + '"]' );
				if ( ! row ) return;

				const nameEl  = row.querySelector( '[data-field="name"]' );
				const scoreEl = row.querySelector( '[data-field="score"]' );

				const isWinner = side === 'home' ? game.home_winner : game.away_winner;
				const score    = side === 'home' ? game.home_score  : game.away_score;
				const abbr     = side === 'home' ? game.home_abbr   : game.away_abbr;

				if ( nameEl ) {
					nameEl.className = 'cop-score-tile__name' + ( isWinner ? ' cop-score-tile__name--winner' : '' );
					nameEl.textContent = abbr;
					if ( hasDim && ! isWinner ) {
						nameEl.dataset.dim = '1';
					} else {
						delete nameEl.dataset.dim;
					}
				}

				if ( scoreEl ) {
					scoreEl.className = 'cop-score-tile__score' + ( isWinner ? ' cop-score-tile__score--winner' : '' );
					scoreEl.textContent = score !== null ? score : '–';
					if ( hasDim && ! isWinner ) {
						scoreEl.dataset.dim = '1';
					} else {
						delete scoreEl.dataset.dim;
					}
				}
			} );
		} );

		/* Updated-at timestamp */
		const container = strip.closest( '.cop-score-strip-container' );
		if ( container ) {
			const updatedEl = container.querySelector( '.cop-score-strip__updated' );
			if ( updatedEl ) {
				updatedEl.textContent = timeLabel( data.updated_at_epoch );
				updatedEl.classList.remove( 'is-stale' );
			}
		}
	}

	/* ── Mark strip as stale when a poll fails ── */
	function markStale( strip ) {
		const container = strip.closest( '.cop-score-strip-container' );
		if ( container ) {
			const updatedEl = container.querySelector( '.cop-score-strip__updated' );
			if ( updatedEl ) updatedEl.classList.add( 'is-stale' );
		}
	}

	/* ── Start polling each strip ── */
	strips.forEach( function ( strip ) {
		const endpoint = strip.dataset.endpoint;

		setInterval( function () {
			fetchTicker( endpoint )
				.then( function ( data ) { updateStrip( strip, data ); } )
				.catch( function () { markStale( strip ); } );
		}, INTERVAL );
	} );
} )();
