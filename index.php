<?php
require_once 'functions.php';

if (is_logged_in()) {
    redirect(is_admin() ? 'dashboard.php' : 'profile.php');
}
redirect('login.php');
