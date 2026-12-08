<?php
/**
 * Branded wp-login.php: Dany Maid logo (assets/images/logo-color-640.webp, from uploads/2026/11/DANY-LOGO.png)
 * in place of the WordPress logo, linking to the site, plus brand colors on the button, links and focus rings.
 */

add_action('login_enqueue_scripts', function () {
  $logo = esc_url(dm_versioned_asset('assets/images/logo-color-640.webp'));
  ?>
  <style>
    body.login {
      background: #eef8fb;
      --wp-admin-theme-color: #276878;
      --wp-admin-theme-color-darker-10: #215564;
      --wp-admin-theme-color-darker-20: #1c4553;
    }
    #login h1 a, .login h1 a {
      background-image: url("<?php echo $logo; ?>");
      background-size: contain;
      background-position: center;
      width: 100%;
      max-width: 260px;
      height: 124px;
      margin-bottom: 24px;
    }
    body.login #loginform, body.login #lostpasswordform { border: 0; border-radius: 16px; box-shadow: 0 10px 30px rgba(15, 43, 54, 0.08); }
    .login input[type="text"]:focus, .login input[type="password"]:focus, .login input[type="email"]:focus, .login input[type="checkbox"]:focus {
      border-color: #276878;
      box-shadow: 0 0 0 1px #276878;
    }
    body.login .wp-core-ui .button-primary, body.login #wp-submit {
      background: #276878;
      border-color: #276878;
      border-radius: 999px;
      padding: 0 20px;
    }
    body.login .wp-core-ui .button-primary:hover, body.login .wp-core-ui .button-primary:focus, body.login #wp-submit:hover, body.login #wp-submit:focus {
      background: #215564;
      border-color: #215564;
    }
    body.login #wp-submit:focus { box-shadow: 0 0 0 1px #fff, 0 0 0 3px #276878; }
    .login .button.wp-hide-pw .dashicons, .login #nav a:hover, .login #backtoblog a:hover, .login .privacy-policy-link { color: #276878; }
    .login input[type="checkbox"]:checked::before { content: url("data:image/svg+xml;utf8,%3Csvg%20xmlns%3D%27http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%27%20viewBox%3D%270%200%2020%2020%27%3E%3Cpath%20d%3D%27M14.83%204.89l1.34.94-5.81%208.38H9.02L5.78%209.67l1.34-1.25%202.57%202.4z%27%20fill%3D%27%23276878%27%2F%3E%3C%2Fsvg%3E"); }
  </style>
  <?php
});

add_filter('login_headerurl', fn() => home_url('/'));
add_filter('login_headertext', fn() => get_bloginfo('name'));
