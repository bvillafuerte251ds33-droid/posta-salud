
@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('content')

<style>
    /* ==========================================
       LOGIN - POSTA SALUD SAN JERÓNIMO
    ========================================== */

    .login-container {
        min-height: 78vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 45px 20px;
        background:
            radial-gradient(circle at 10% 15%, rgba(30, 136, 150, .10), transparent 30%),
            radial-gradient(circle at 90% 85%, rgba(30, 91, 145, .12), transparent 32%);
    }

    /* TARJETA PRINCIPAL */
    .login-card {
        width: 100%;
        max-width: 440px;
        background: #ffffff;
        border: 1px solid #e7edf3;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 20px 55px rgba(16, 43, 70, .12);
        animation: loginEntrada .6s ease;
    }

    /* CABECERA INSTITUCIONAL */
    .login-header {
        position: relative;
        overflow: hidden;
        text-align: center;
        padding: 38px 25px 32px;
        color: #ffffff;
        background: linear-gradient(135deg, #102b46, #164e68);
    }

    .login-header::before {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 50%;
        right: -75px;
        top: -105px;
    }

    .login-header::after {
        content: "";
        position: absolute;
        width: 130px;
        height: 130px;
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 50%;
        left: -65px;
        bottom: -75px;
    }

    /* SÍMBOLO MÉDICO */
    .login-symbol {
        position: relative;
        z-index: 1;
        width: 65px;
        height: 65px;
        margin: 0 auto 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 19px;
        background: rgba(255,255,255,.13);
        border: 1px solid rgba(255,255,255,.25);
        color: #ffffff;
        font-size: 43px;
        font-weight: 400;
        box-shadow: 0 8px 20px rgba(0,0,0,.12);
    }

    .login-header h1 {
        position: relative;
        z-index: 1;
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .login-header p {
        position: relative;
        z-index: 1;
        margin: 7px 0 0;
        color: #c8e5ed;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    /* CONTENIDO DEL FORMULARIO */
    .login-body {
        padding: 34px 35px 30px;
    }

    .login-body h2 {
        margin: 0 0 8px;
        color: #102b46;
        font-family: 'Manrope', sans-serif;
        font-size: 25px;
        font-weight: 800;
    }

    .login-body > p {
        margin: 0 0 28px;
        color: #718096;
        font-size: 13px;
        line-height: 1.6;
    }

    /* CAMPOS */
    .login-body .form-group {
        margin-bottom: 21px;
    }

    .login-body label {
        display: block;
        margin-bottom: 9px;
        color: #263c50;
        font-size: 13px;
        font-weight: 700;
    }

    .login-body input {
        width: 100%;
        box-sizing: border-box;
        height: 49px;
        padding: 0 15px;
        border: 1px solid #dce5ed;
        border-radius: 11px;
        outline: none;
        background: #f8fafc;
        color: #102b46;
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
        transition: .25s ease;
    }

    .login-body input:focus {
        border-color: #168c9b;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(22, 140, 155, .11);
    }

    .login-body input::placeholder {
        color: #a0acb9;
    }

    /* BOTÓN INICIAR SESIÓN */
    .login-button {
        width: 100%;
        height: 51px;
        margin-top: 7px;
        border: none;
        border-radius: 11px;
        background: linear-gradient(135deg, #117b8b, #145b78);
        color: #ffffff;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        font-weight: 800;
        letter-spacing: .3px;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(17, 123, 139, .20);
        transition: all .25s ease;
    }

    .login-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(17, 123, 139, .28);
        background: linear-gradient(135deg, #126d7b, #103f5c);
    }

    .login-button:active {
        transform: translateY(0);
    }

    /* MENSAJE DE ERROR */
    .login-body .aviso-error {
        margin-bottom: 20px;
        padding: 12px 14px;
        border: 1px solid #fecaca;
        border-radius: 10px;
        background: #fff1f2;
        color: #b42332;
        font-size: 12px;
        line-height: 1.5;
    }

    /* MENSAJE DE ÉXITO */
    .login-body .aviso-ok {
        margin-bottom: 20px;
        padding: 12px 14px;
        border: 1px solid #b9e5d0;
        border-radius: 10px;
        background: #effaf4;
        color: #18794e;
        font-size: 12px;
        line-height: 1.5;
    }

    /* PIE DE TARJETA */
    .login-footer {
        padding: 17px 20px;
        border-top: 1px solid #edf1f5;
        background: #fbfcfd;
        color: #8a98a8;
        text-align: center;
        font-size: 11px;
    }

    /* ANIMACIÓN */
    @keyframes loginEntrada {
        from {
            opacity: 0;
            transform: translateY(18px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ADAPTACIÓN PARA CELULARES */
    @media (max-width: 520px) {
        .login-container {
            min-height: 75vh;
            padding: 25px 14px;
        }

        .login-card {
            border-radius: 18px;
        }

        .login-body {
            padding: 28px 23px;
        }

        .login-header {
            padding: 32px 20px 27px;
        }

        .login-header h1 {
            font-size: 23px;
        }

        .login-body h2 {
            font-size: 23px;
        }
    }
</style>

<!-- CONTENEDOR PRINCIPAL -->
<div class="login-container">

    <div class="login-card">

        <!-- CABECERA -->
        <div class="login-header">

            <div class="login-symbol">+</div>

            <h1>POSTA SALUD</h1>

            <p>SAN JERÓNIMO · CUSCO</p>

        </div>

        <!-- FORMULARIO -->
        <div class="login-body">

            <h2>Bienvenido</h2>

            <p>
                Ingresa tus credenciales para acceder
                al sistema institucional.
            </p>

            <!-- MENSAJE DE CIERRE DE SESIÓN -->
            @if (session('ok'))
                <div class="aviso-ok">
                    {{ session('ok') }}
                </div>
            @endif

            <!-- MENSAJES DE VALIDACIÓN -->
            @if ($errors->any())
                <div class="aviso-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- FORMULARIO DE ACCESO -->
            <form action="{{ route('login.store') }}" method="POST">

                @csrf

                <div class="form-group">

                    <label for="email">
                        Correo electrónico
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="usuario@posta.test"
                        autocomplete="username"
                        required
                        autofocus
                    >

                </div>

                <div class="form-group">

                    <label for="password">
                        Contraseña
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Ingresa tu contraseña"
                        autocomplete="current-password"
                        required
                    >

                </div>

                <button type="submit" class="login-button">
                    Iniciar sesión
                </button>

            </form>

        </div>

        <!-- PIE -->
        <div class="login-footer">
            Sistema de gestión institucional · 2026
        </div>

    </div>

</div>

@endsection
