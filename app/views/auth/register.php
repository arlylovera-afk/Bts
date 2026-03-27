<div class="container d-flex justify-content-center align-items-center flex-grow-1 py-4">
    <div style="width:100%; max-width:550px; background:#ffffff; border-radius:16px; padding:2.5rem 2rem; box-shadow:0 8px 32px rgba(75,0,130,.2); border:1px solid #e0d0f5;">

        <div class="text-center mb-4">
            <img src="<?= BASE_URL ?>/public/img/logo.png?v=<?= time() ?>" alt="Logo BTS" class="img-fluid mb-3"
                style="max-height:100px; border-radius:10px;">
            <h3 style="font-family:'Segoe UI', sans-serif; color:#7b2fff; font-size:1.8rem; font-weight:700; margin-bottom:.2rem;">
                Registro de usuario
            </h3>
            <p style="color:#9b4dca; font-size:.78rem; letter-spacing:3px; text-transform:uppercase; margin:0;">Bangtan Sonyeondan</p>
        </div>

        <?php if (!empty($data['error'])): ?>
            <div style="background:rgba(107,13,173,.1); border:1px solid rgba(155,77,202,.3); color:#6a0dad; border-radius:8px; padding:.7rem 1rem; margin-bottom:1.2rem; text-align:center; font-size:.88rem;">
                <?= htmlspecialchars($data['error']) ?>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/process_register" method="POST" id="formRegistro" onsubmit="return validarRegistro()">

            <div class="row">
                <div class="col-md-6" style="margin-bottom:1.1rem;">
                    <label style="display:block; color:#444; font-size:.85rem; font-family:'Segoe UI', sans-serif; margin-bottom:.5rem;">Nombre(s)</label>
                    <input type="text" name="first_name" id="first_name" required
                        class="text-uppercase"
                        style="width:100%; background:#fff; border:1px solid #c9a0f5; border-radius:8px; color:#333; padding:.65rem 1rem; font-family:'Segoe UI', sans-serif; font-size:.95rem; outline:none; transition:border-color .2s;"
                        onfocus="this.style.borderColor='#d850d3'" onblur="this.style.borderColor='#c9a0f5'">
                </div>
                <div class="col-md-6" style="margin-bottom:1.1rem;">
                    <label style="display:block; color:#444; font-size:.85rem; font-family:'Segoe UI', sans-serif; margin-bottom:.5rem;">Apellidos</label>
                    <input type="text" name="last_name" id="last_name" required
                        class="text-uppercase"
                        style="width:100%; background:#fff; border:1px solid #c9a0f5; border-radius:8px; color:#333; padding:.65rem 1rem; font-family:'Segoe UI', sans-serif; font-size:.95rem; outline:none; transition:border-color .2s;"
                        onfocus="this.style.borderColor='#d850d3'" onblur="this.style.borderColor='#c9a0f5'">
                </div>
            </div>

            <div style="margin-bottom:1.1rem;">
                <label style="display:block; color:#444; font-size:.85rem; font-family:'Segoe UI', sans-serif; margin-bottom:.5rem;">Correo electrónico</label>
                <input type="email" name="email" id="email" required placeholder="correo@ejemplo.com"
                    style="width:100%; background:#fff; border:1px solid #c9a0f5; border-radius:8px; color:#333; padding:.65rem 1rem; font-family:'Segoe UI', sans-serif; font-size:.95rem; outline:none; transition:border-color .2s;"
                    onfocus="this.style.borderColor='#d850d3'" onblur="this.style.borderColor='#c9a0f5'">
            </div>

            <div style="margin-bottom:1.8rem;">
                <label style="display:block; color:#444; font-size:.85rem; font-family:'Segoe UI', sans-serif; margin-bottom:.5rem;">Contraseña</label>
                <input type="password" name="password" id="password" required
                    style="width:100%; background:#fff; border:1px solid #c9a0f5; border-radius:8px; color:#333; padding:.65rem 1rem; font-family:'Segoe UI', sans-serif; font-size:.95rem; outline:none; transition:border-color .2s;"
                    onfocus="this.style.borderColor='#d850d3'" onblur="this.style.borderColor='#c9a0f5'">
                <p style="color:#999; font-size:.78rem; margin:.5rem 0 0;">Mínimo 6 caracteres, una mayúscula, una minúscula y un número.</p>
            </div>

            <button type="submit"
                style="width:100%; background:#7b2fff; border:none; border-radius:10px; color:#fff; padding:.8rem; font-family:'Segoe UI', sans-serif; font-size:1rem; font-weight:600; letter-spacing:1px; cursor:pointer; box-shadow:0 4px 20px rgba(123,47,255,.4); transition:opacity .2s, transform .15s;"
                onmouseover="this.style.opacity='.85';this.style.transform='translateY(-1px)'"
                onmouseout="this.style.opacity='1';this.style.transform='translateY(0)'">
                Crear cuenta
            </button>
        </form>

        <div style="text-align:center; margin-top:1.5rem;">
            <p style="color:#888; font-family:'Segoe UI', sans-serif; font-size:.88rem; margin:0;">
                ¿Ya tienes cuenta?
                <a href="<?= BASE_URL ?>/login" style="color:#7b2fff; font-weight:700; text-decoration:none;">
                    Inicia sesión
                </a>
            </p>
        </div>

    </div>
</div>

<style>
body {
    background: #f0e8ff !important;
}
</style>