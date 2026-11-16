/* Tournament Admin JS — bump buttons, dirty state, AJAX save, add-player, auto-totals */
(function () {
	'use strict';

	const nonce    = window.COP_TA?.nonce    || '';
	const ajax_url = window.COP_TA?.ajax_url || '/wp-admin/admin-ajax.php';

	/* ------------------------------------------------------------------ */
	/* Score entry                                                          */
	/* ------------------------------------------------------------------ */
	function initScoreForm() {
		const form = document.getElementById('cop-score-form');
		if (!form) return;

		const saveBtn  = document.getElementById('cop-save-btn');
		const saveMsg  = document.getElementById('cop-save-msg');
		const statusIn = document.getElementById('cop-status-input');
		let   dirty    = false;

		function markDirty() {
			dirty = true;
			saveBtn.classList.remove('is-saved');
			saveBtn.textContent = 'Save';
			saveMsg.textContent = '';
			saveMsg.className   = 'cop-ta__save-msg';
		}

		/* +1 / +2 / +3 bump buttons */
		form.querySelectorAll('.cop-ta__bump').forEach(function (btn) {
			btn.addEventListener('click', function () {
				const side = btn.dataset.side;
				const n    = parseInt(btn.dataset.n, 10);
				const inp  = form.querySelector(
					'.cop-ta__score-input[data-side="' + side + '"]'
				);
				if (!inp) return;
				inp.value = Math.max(0, (parseInt(inp.value, 10) || 0) + n);
				markDirty();
			});
		});

		/* Direct score input */
		form.querySelectorAll('.cop-ta__score-input').forEach(function (inp) {
			inp.addEventListener('input', markDirty);
		});

		/* Status toggle buttons */
		form.querySelectorAll('.cop-ta__status-btn').forEach(function (btn) {
			btn.addEventListener('click', function () {
				form.querySelectorAll('.cop-ta__status-btn')
				    .forEach(function (b) { b.classList.remove('is-active'); });
				btn.classList.add('is-active');
				statusIn.value = btn.dataset.status;
				markDirty();
			});
		});

		/* AJAX submit */
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!dirty) return;

			const gameId     = form.dataset.game;
			const awayScore  = form.querySelector('[name="away_score"]').value;
			const homeScore  = form.querySelector('[name="home_score"]').value;
			const status     = statusIn.value;

			saveBtn.disabled    = true;
			saveBtn.textContent = 'Saving…';

			const body = new URLSearchParams({
				action:      'cop_save_score',
				nonce:       nonce,
				game_id:     gameId,
				away_score:  awayScore,
				home_score:  homeScore,
				status:      status,
			});

			fetch(ajax_url, { method: 'POST', body: body })
				.then(function (r) { return r.json(); })
				.then(function (data) {
					saveBtn.disabled = false;
					if (data.success) {
						dirty = false;
						saveBtn.classList.add('is-saved');
						saveBtn.textContent    = 'Saved';
						saveMsg.textContent    = 'Last saved ' + data.data.saved_at + ' · live on the site';
						saveMsg.className      = 'cop-ta__save-msg is-ok';
					} else {
						saveBtn.textContent    = 'Save';
						saveMsg.textContent    = 'Error: ' + (data.data || 'Save failed');
						saveMsg.className      = 'cop-ta__save-msg is-err';
					}
				})
				.catch(function () {
					saveBtn.disabled    = false;
					saveBtn.textContent = 'Save';
					saveMsg.textContent = 'Network error — try again.';
					saveMsg.className   = 'cop-ta__save-msg is-err';
				});
		});
	}

	/* ------------------------------------------------------------------ */
	/* Box score entry                                                      */
	/* ------------------------------------------------------------------ */
	function initBoxForm() {
		const form = document.getElementById('cop-box-form');
		if (!form) return;

		const tbody   = document.getElementById('cop-box-tbody');
		const addBtn  = document.getElementById('cop-add-player');
		const saveBtn = document.getElementById('cop-box-save-btn');
		const saveMsg = document.getElementById('cop-box-save-msg');
		const cols    = window.COP_TA_BOX_COLS    || [];
		const numCols = window.COP_TA_NUMERIC_COLS || [];
		let dirty = false;

		function markDirty() {
			dirty = true;
			saveBtn.classList.remove('is-saved');
			saveBtn.textContent = 'Publish box score';
			saveMsg.textContent = '';
			saveMsg.className   = 'cop-ta__save-msg';
		}

		/* Recalculate totals row */
		function recalcTotals() {
			const rows = tbody.querySelectorAll('.cop-ta__box-row');
			numCols.forEach(function (col) {
				let sum = 0;
				rows.forEach(function (row) {
					const inp = row.querySelector('[name*="[' + col + ']"]');
					if (inp) sum += parseInt(inp.value, 10) || 0;
				});
				const cell = document.querySelector(
					'#cop-box-totals .cop-ta__total-val[data-col="' + col + '"]'
				);
				if (cell) cell.textContent = sum;
			});
		}

		/* Listen for input changes */
		tbody.addEventListener('input', function () {
			markDirty();
			recalcTotals();
		});

		/* Add player row */
		if (addBtn) {
			addBtn.addEventListener('click', function () {
				const existing = tbody.querySelectorAll('.cop-ta__box-row');
				const idx      = existing.length;
				const tr       = document.createElement('tr');
				tr.className   = 'cop-ta__box-row';
				tr.dataset.row = idx;

				/* Player name cell */
				const nameTd = document.createElement('td');
				nameTd.className = 'cop-ta__box-td cop-ta__box-td--player';
				const nameInp = document.createElement('input');
				nameInp.type        = 'text';
				nameInp.className   = 'cop-ta__box-cell cop-ta__box-cell--name';
				nameInp.name        = 'rows[' + idx + '][player]';
				nameInp.placeholder = 'Player name';
				nameTd.appendChild(nameInp);
				tr.appendChild(nameTd);

				/* Stat cells */
				cols.forEach(function (col) {
					const td  = document.createElement('td');
					td.className = 'cop-ta__box-td';
					const inp = document.createElement('input');
					const isNum = numCols.includes(col);
					inp.type        = isNum ? 'number' : 'text';
					inp.className   = 'cop-ta__box-cell' + (isNum ? ' is-numeric' : '');
					inp.name        = 'rows[' + idx + '][' + col + ']';
					inp.value       = '';
					inp.min         = isNum ? '0' : undefined;
					inp.inputMode   = isNum ? 'numeric' : 'text';
					td.appendChild(inp);
					tr.appendChild(td);
				});

				tbody.appendChild(tr);
				nameInp.focus();
				markDirty();
			});
		}

		/* Collect rows from DOM */
		function collectRows() {
			const rows  = [];
			const tRows = tbody.querySelectorAll('.cop-ta__box-row');
			tRows.forEach(function (tr) {
				const playerInp = tr.querySelector('[name*="[player]"]');
				const player    = playerInp ? playerInp.value.trim() : '';
				if (!player) return;
				const row = { player: player };
				cols.forEach(function (col) {
					const inp = tr.querySelector('[name*="[' + col + ']"]');
					row[col]  = inp ? inp.value : '';
				});
				rows.push(row);
			});
			return rows;
		}

		/* AJAX submit */
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!dirty) return;

			const gameId = form.dataset.game;
			const side   = form.dataset.side;
			const rows   = collectRows();

			saveBtn.disabled    = true;
			saveBtn.textContent = 'Saving…';

			const body = new FormData();
			body.append('action',   'cop_save_box');
			body.append('nonce',    nonce);
			body.append('game_id',  gameId);
			body.append('side',     side);
			rows.forEach(function (row, i) {
				Object.keys(row).forEach(function (k) {
					body.append('rows[' + i + '][' + k + ']', row[k]);
				});
			});

			fetch(ajax_url, { method: 'POST', body: body })
				.then(function (r) { return r.json(); })
				.then(function (data) {
					saveBtn.disabled = false;
					if (data.success) {
						dirty = false;
						saveBtn.classList.add('is-saved');
						saveBtn.textContent = 'Published';
						saveMsg.textContent = 'Saved ' + data.data.saved_at + ' · live on the game page';
						saveMsg.className   = 'cop-ta__save-msg is-ok';
					} else {
						saveBtn.textContent = 'Publish box score';
						saveMsg.textContent = 'Error: ' + (data.data || 'Save failed');
						saveMsg.className   = 'cop-ta__save-msg is-err';
					}
				})
				.catch(function () {
					saveBtn.disabled    = false;
					saveBtn.textContent = 'Publish box score';
					saveMsg.textContent = 'Network error — try again.';
					saveMsg.className   = 'cop-ta__save-msg is-err';
				});
		});

		/* Initial totals */
		recalcTotals();
	}

	document.addEventListener('DOMContentLoaded', function () {
		initScoreForm();
		initBoxForm();
	});
})();
