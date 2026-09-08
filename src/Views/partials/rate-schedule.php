<?php
// src/Views/partials/rate-schedule.php
// Reusable rate schedule table. Used on the form view + email confirmations.

declare(strict_types=1);
?>
<section class="rate-schedule" aria-labelledby="rate-schedule-title">
	<div class="section-heading">
		<p class="eyebrow">Rujukan bayaran</p>
		<h2 id="rate-schedule-title">Kadar sewaan kenderaan UiTM</h2>
	</div>

	<div class="payment-notice" role="note">
		<strong>Bayaran melalui Bank Islam</strong>
		<p>No. akaun: <span class="account-number" id="bank-account-number"><?= htmlspecialchars(BANK_ACCOUNT_NUMBER, ENT_QUOTES, 'UTF-8') ?></span> <button class="button button--ghost" type="button" data-copy-target="bank-account-number" aria-label="Salin nombor akaun">Salin</button></p>
		<p>Perkhidmatan sewaan diberikan selepas bayaran dan resit diterima oleh pihak pejabat.</p>
	</div>

	<div class="table-wrap">
		<table>
			<caption>Jadual kadar rasmi bagi pengiraan kos sewaan</caption>
			<thead>
				<tr>
					<th scope="col">Bil.</th>
					<th scope="col">Perkara</th>
					<th scope="col">Kadar</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<th scope="row">1</th>
					<td>Kos penyewaan, termasuk bayaran parking, tol dan elaun pemandu mengikut kelayakan.</td>
					<td>RM <?= number_format(HOURLY_RENTAL_RATE, 2) ?>/jam</td>
				</tr>
				<tr>
					<th scope="row">2</th>
					<td>Kos penyelenggaraan kenderaan bagi setiap kenderaan yang disewa.</td>
					<td>RM <?= number_format(MAINTENANCE_BASE, 2) ?> / perjalanan<br>Hari ke-2 hingga ke-4: +RM <?= number_format(MAINTENANCE_DAY_2_TO_4, 2) ?> / hari<br>Hari ke-5 dan seterusnya: +RM <?= number_format(MAINTENANCE_DAY_5_PLUS, 2) ?> / hari</td>
				</tr>
				<tr>
					<th scope="row">3</th>
					<td>Kos bahan api dikira berdasarkan harga semasa, anggaran jarak perjalanan dan penggunaan <?= FUEL_CONSUMPTION_KM_PER_LITRE ?> km bagi setiap liter.</td>
					<td>(Harga bahan api &times; KM) / <?= FUEL_CONSUMPTION_KM_PER_LITRE ?></td>
				</tr>
			</tbody>
		</table>
	</div>
</section>