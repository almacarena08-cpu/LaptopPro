<?php
$registerActive = $authMode === 'register';
$loginUrl = url('/cuenta/ingresar.php?next=' . rawurlencode($next));
$registerUrl = url('/cuenta/registro.php?next=' . rawurlencode($next));
$googleOAuthConfigured = ($appConfig['google_oauth_client_id'] ?? '') !== ''
    && ($appConfig['google_oauth_client_secret'] ?? '') !== '';
?>
<main id="main" class="auth-shell auth-shell--switcher">
  <div class="auth-card auth-switcher<?= $registerActive ? ' auth-switcher--register' : '' ?>" data-auth-switcher data-auth-mode="<?= $registerActive ? 'register' : 'login' ?>">
    <div class="auth-form-stage">
      <section class="auth-form-panel auth-form-panel--login" data-auth-panel="login" aria-labelledby="auth-login-title" aria-hidden="<?= $registerActive ? 'true' : 'false' ?>"<?= $registerActive ? ' inert' : '' ?>>
        <div class="auth-form-panel-inner">
          <a class="auth-brand" href="<?= h(url('/')) ?>" aria-label="LaptopPro, inicio">
            <img src="<?= h(url('/assets/images/laptoppro-logo-brand.png')) ?>" alt="" width="794" height="192">
          </a>
          <p class="auth-kicker">Tu espacio LaptopPro</p>
          <h1 id="auth-login-title" tabindex="-1">Iniciar sesión</h1>
          <p class="auth-intro">Ingresá para consultar tus pedidos y tener tus datos a mano.</p>
          <?php if ($loginErrors !== []): ?><div class="form-errors" role="alert"><strong>No se pudo iniciar sesión.</strong><ul><?php foreach ($loginErrors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
          <form action="<?= h(url('/cuenta/ingresar.php')) ?>" method="post" class="auth-form" autocomplete="on">
            <?= csrf_field() ?><input type="hidden" name="next" value="<?= h($next) ?>">
            <div class="field auth-field">
              <label for="identifier">Usuario o correo electrónico</label>
              <div class="auth-input-wrap"><?= icon('user', 18) ?><input id="identifier" name="identifier" type="text" autocomplete="username" placeholder="Tu usuario o correo" required value="<?= h($identifier) ?>"></div>
            </div>
            <div class="field auth-field">
              <label for="login-password">Contraseña</label>
              <div class="auth-input-wrap"><?= icon('shield', 18) ?><input id="login-password" name="password" type="password" autocomplete="current-password" placeholder="Tu contraseña" required></div>
            </div>
            <button class="button button--primary button--block auth-submit" type="submit">Iniciar sesión <span aria-hidden="true">→</span></button>
          </form>
          <div class="auth-google">
            <div class="auth-provider-divider"><span>o continuá con</span></div>
            <a class="auth-google-button" href="<?= h(url('/cuenta/google.php?next=' . rawurlencode($next))) ?>"<?= $googleOAuthConfigured ? '' : ' aria-describedby="auth-google-note"' ?>>
              <span class="auth-google-mark" aria-hidden="true">G</span>
              <span>Continuar con Google</span>
            </a>
            <?php if (!$googleOAuthConfigured): ?><p class="auth-google-note" id="auth-google-note">El acceso con Google requiere configurar las credenciales del sitio.</p><?php endif; ?>
          </div>
          <p class="auth-switch">¿No tenés cuenta? <a href="<?= h($registerUrl) ?>" data-auth-mode="register">Crear cuenta</a></p>
          <p class="auth-help">¿Necesitás ayuda? <a href="<?= h(url('/contacto/')) ?>">Contactanos</a></p>
        </div>
      </section>
      <section class="auth-form-panel auth-form-panel--register" data-auth-panel="register" aria-labelledby="auth-register-title" aria-hidden="<?= $registerActive ? 'false' : 'true' ?>"<?= $registerActive ? '' : ' inert' ?>>
        <div class="auth-form-panel-inner">
          <a class="auth-brand" href="<?= h(url('/')) ?>" aria-label="LaptopPro, inicio">
            <img src="<?= h(url('/assets/images/laptoppro-logo-brand.png')) ?>" alt="" width="794" height="192">
          </a>
          <p class="auth-kicker">Empezá por acá</p>
          <h1 id="auth-register-title" tabindex="-1">Crear cuenta</h1>
          <p class="auth-intro">Un solo lugar para tus datos y tus compras.</p>
          <?php if ($registerErrors !== []): ?><div class="form-errors" role="alert"><strong>Revisá estos datos:</strong><ul><?php foreach ($registerErrors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
          <form action="<?= h(url('/cuenta/registro.php')) ?>" method="post" class="auth-form auth-register-form" autocomplete="on">
            <?= csrf_field() ?><input type="hidden" name="next" value="<?= h($next) ?>">
            <div class="auth-register-fields">
              <div class="field auth-field"><label for="full-name">Nombre y apellido</label><input id="full-name" name="full_name" type="text" maxlength="100" autocomplete="name" placeholder="Tu nombre" required value="<?= h($registerValues['full_name']) ?>"></div>
              <div class="field auth-field"><label for="username">Nombre de usuario</label><input id="username" name="username" type="text" minlength="3" maxlength="30" pattern="[A-Za-z0-9_.-]{3,30}" autocomplete="username" placeholder="Elegí un usuario" required value="<?= h($registerValues['username']) ?>"></div>
              <div class="field auth-field field--full"><label for="email">Correo electrónico</label><input id="email" name="email" type="email" maxlength="160" autocomplete="email" placeholder="Tu correo" required value="<?= h($registerValues['email']) ?>"></div>
              <div class="field auth-field"><label for="register-password">Contraseña</label><input id="register-password" name="password" type="password" minlength="10" maxlength="72" autocomplete="new-password" placeholder="Mínimo 10 caracteres" required></div>
              <div class="field auth-field"><label for="password-confirmation">Repetí la contraseña</label><input id="password-confirmation" name="password_confirmation" type="password" minlength="10" maxlength="72" autocomplete="new-password" placeholder="Confirmá tu contraseña" required></div>
            </div>
            <p class="auth-private-note">Usá datos ficticios: la tienda de demostración guarda la información en la base local.</p>
            <button class="button button--primary button--block auth-submit" type="submit">Crear mi cuenta <span aria-hidden="true">→</span></button>
          </form>
          <p class="auth-switch">¿Ya tenés cuenta? <a href="<?= h($loginUrl) ?>" data-auth-mode="login">Iniciar sesión</a></p>
        </div>
      </section>
    </div>
    <aside class="auth-toggle-overlay" aria-label="Cambiar entre iniciar sesión y crear cuenta">
      <img class="auth-toggle-art" src="<?= h(url('/assets/images/auth-dashboard.svg')) ?>" alt="" width="520" height="360">
      <div class="auth-toggle-copy auth-toggle-copy--login<?= $registerActive ? '' : ' is-active' ?>" aria-hidden="<?= $registerActive ? 'true' : 'false' ?>"<?= $registerActive ? ' inert' : '' ?>>
        <p class="auth-toggle-kicker">Bienvenido a LaptopPro</p>
        <h2>Tu tecnología, a un paso.</h2>
        <p>Creá tu cuenta y tené tus compras organizadas en un solo lugar.</p>
        <a class="button button--white" href="<?= h($registerUrl) ?>" data-auth-mode="register">Crear cuenta <span aria-hidden="true">→</span></a>
      </div>
      <div class="auth-toggle-copy auth-toggle-copy--register<?= $registerActive ? ' is-active' : '' ?>" aria-hidden="<?= $registerActive ? 'false' : 'true' ?>"<?= $registerActive ? '' : ' inert' ?>>
        <p class="auth-toggle-kicker">Qué bueno verte de nuevo</p>
        <h2>Todo listo para continuar.</h2>
        <p>Ingresá y retomá donde lo dejaste.</p>
        <a class="button button--white" href="<?= h($loginUrl) ?>" data-auth-mode="login">Iniciar sesión <span aria-hidden="true">→</span></a>
      </div>
    </aside>
  </div>
</main>
