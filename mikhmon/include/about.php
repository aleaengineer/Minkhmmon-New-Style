<?php
/*
 *  Copyright (C) 2018 Laksamadi Guko.
 *
 *  This program is free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 2 of the License, or
 *  (at your option) any later version.
 *
 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  You should have received a copy of the GNU General Public License
 *  along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */
session_start();
// hide all error
error_reporting(0);
if (!isset($_SESSION["mikhmon"])) {
  header("Location:../admin.php?id=login");
} else {
}
?>
<style>
.iFWrapper {
	position: relative;
	padding-bottom: 56.25%; /* 16:9 */
	padding-top: 25px;
	height: 0;
}
.iFWrapper iframe {
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
  height: 100%;
  border :none;
}
.about-head{display:flex;align-items:center;gap:14px;margin:0 0 16px}
.about-head img{width:54px;height:54px;border-radius:13px;flex:0 0 auto}
.about-head h3{margin:0}
.about-tagline{font-size:11px;letter-spacing:.14em;text-transform:uppercase;opacity:.65}
.about-credit{font-size:12px;opacity:.8}
</style>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3><i class="fa fa-info-circle"></i> About</h3>
      </div>
      <div class="card-body">
        <div class="about-head">
          <img src="img/ale-mark.png" alt="ALE ID">
          <div>
            <h3>ALE ID <small class="text-muted">v<?= $_SESSION['v']; ?></small></h3>
            <div class="about-tagline">MikroTik Hotspot Manager</div>
          </div>
        </div>
<p>
  ALE ID adalah aplikasi monitoring dan manajemen hotspot MikroTik untuk memudahkan
  pengelolaan user, voucher, laporan, dan trafik jaringan. Dibuat untuk pengusaha
  hotspot di manapun Anda berada.
</p>
<p>
  <ul>
    <li>
      Author : ALE ID
    </li>
    <li>
      Website : <a href="https://farhanale.web.id" target="_blank" rel="noopener">farhanale.web.id</a>
    </li>
    <li>
      Licence : <a href="https://www.gnu.org/licenses/old-licenses/gpl-2.0.html" target="_blank" rel="noopener">GPLv2</a>
    </li>
    <li>
      API Class : <a href="https://github.com/BenMenking/routeros-api" target="_blank" rel="noopener">routeros-api</a>
    </li>
  </ul>
</p>
<p class="about-credit">
  ALE ID dikembangkan dari <a href="https://github.com/laksa19/mikhmonv3" target="_blank" rel="noopener">Mikhmon v3</a>
  oleh Laksamadi Guko dan tetap didistribusikan di bawah lisensi GPLv2.
</p>
<div>
    <i>Copyright &copy; 2026 ALE ID</i>
</div>
</div>
</div>
</div>
<div class="col-12">
<div class="card">
  <div class="card-header">
  <h3><i class="fa fa-list-alt"></i> Changelog Mikhmon</h3>
  </div>
  <div class="card-body about-changelog">
    <p>ALE ID dibangun dari Mikhmon v3. Riwayat versi dan pembaruan upstream tersedia di halaman resmi proyek.</p>
    <a class="btn bg-primary" href="https://laksa19.github.io/mikhmonv3" target="_blank" rel="noopener"><i class="fa fa-external-link"></i> Buka Changelog Upstream</a>
  </div>
</div>
</div>
</div>
