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


?>

<div class="login-box">
  <div class="card">
    <h3 class="login-title"><?= $_please_login ?></h3>
    <div class="card-body">
      <div class="text-center login-brand">
        <img src="img/ale-logo.png" alt="ALE ID">
      </div>
      <div class="text-center">
        <span class="login-badge">Hotspot &middot; Voucher &middot; Billing</span>
      </div>
      <p class="login-desc">Kelola hotspot MikroTik, voucher, dan laporan penjualan dalam satu dashboard.</p>
      <form autocomplete="off" action="" method="post">
        <div class="login-field">
          <i class="fa fa-user"></i>
          <input class="form-control" type="text" name="user" id="_username" placeholder="Username" required="1" autofocus>
        </div>
        <div class="login-field">
          <i class="fa fa-lock"></i>
          <input class="form-control" type="password" name="pass" placeholder="Password" required="1">
        </div>
        <input class="btn-login pointer" type="submit" name="login" value="Login">
        <?= $error; ?>
      </form>
    </div>
  </div>
</div>

</body>
</html>
