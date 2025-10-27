<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f39c12, #d35400);
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            overflow: hidden;
        }

        .register-container {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.15);
            width: 340px;
            padding: 1.2rem 1.5rem;
            text-align: center;
        }

        .register-container h1 {
            margin-bottom: 0.5rem;
            font-size: 1.4rem;
            font-weight: 700;
            color: #2c3e50;
        }

        .register-container p {
            margin-bottom: 1.2rem;
            font-size: 0.9rem;
            color: #7f8c8d;
        }

        .register-container form {
            display: flex;
            flex-direction: column;
        }

        .register-container input,
        .register-container select {
            margin-bottom: 0.7rem;
            padding: 0.6rem 0.9rem;
            border: 1px solid #dcdfe3;
            border-radius: 6px;
            font-size: 0.9rem;
            color: #333;
        }

        .register-container input:focus,
        .register-container select:focus {
            border-color: #27ae60;
            outline: none;
            box-shadow: 0 0 4px rgba(39, 174, 96, 0.4);
        }

        .register-container button {
            background-color: #27ae60;
            color: white;
            padding: 0.6rem;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .register-container button:hover {
            background-color: #1f8a4d;
        }

        .register-container a {
            display: block;
            margin-top: 0.8rem;
            font-size: 0.85rem;
            color: #27ae60;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .register-container a:hover {
            color: #2c3e50;
        }

        .footer {
            margin-top: 1.2rem;
            font-size: 0.8rem;
            color: #bdc3c7;
        }

        .footer a {
            color: #27ae60;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .decorative-elements {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: move 8s infinite ease-in-out;
        }

        .circle.one {
            width: 80px;
            height: 80px;
            top: 15%;
            left: 10%;
        }

        .circle.two {
            width: 120px;
            height: 120px;
            top: 40%;
            left: 70%;
        }

        .circle.three {
            width: 100px;
            height: 100px;
            top: 75%;
            left: 30%;
        }

        @keyframes move {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(10px, -10px); }
        }
    </style>
</head>
<body>
    <div class="decorative-elements">
        <div class="circle one"></div>
        <div class="circle two"></div>
        <div class="circle three"></div>
    </div>

    <div class="register-container">
        <h1>Créer un compte</h1>
        <p>Remplissez le formulaire pour vous inscrire.</p>

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error )
                <li>
                    {{ $error }}
                </li>

                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ url('/register') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Nom complet" required>
            @error('name')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            <input type="text" name="phone" placeholder="Numéro de téléphone" required>
            @error('phone')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            <input type="email" name="email" placeholder="Adresse e-mail" required>
            @error('email')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            <input type="text" name="password" placeholder="mot de passe" required>
            @error('password')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            <input type="text" name="password_confirmation" placeholder="confirmation mot de passe" required>
            @error('password_confirmation')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror

           {{-- Sélection du rôle --}}
<select name="role" id="role" required>
    <option value="" disabled selected>-- Sélectionnez votre rôle --</option>
    <option value="admin">Administrateur</option>
    <option value="agent">Agent</option>
    <option value="manager">Manager</option>
    <option value="microfinance">Microfinance</option>
    <option value="beneficiaire">Bénéficiaire</option>
</select>

@error('role')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

{{-- Bloc Microfinance + Agence (caché au départ) --}}
<div id="mf-wrapper" style="display: none; margin-top:8px;">
    <select name="microfinance_id" id="microfinance">
        <option value="">-- Sélectionnez une microfinance --</option>
        @foreach($microfinances as $microfinance)
            <option value="{{ $microfinance->id }}">{{ $microfinance->nom }}</option>
        @endforeach
    </select>

    <select name="agence_id" id="agence" disabled>
        <option value="">-- Sélectionnez une agence --</option>
    </select>
</div>

{{-- Bouton d'inscription --}}
<button type="submit">S'inscrire</button>

        </form>

        <a href="{{ url('/login') }}">Déjà un compte ? Connectez-vous</a>

        <div class="footer">
            <p>&copy; 2025 Intranet Entreprise. <a href="#">Conditions d'utilisation</a></p>
        </div>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function () {
    const roleSelect = document.getElementById('role');
    const mfWrapper = document.getElementById('mf-wrapper');
    const microfinanceSelect = document.getElementById('microfinance');
    const agenceSelect = document.getElementById('agence');

    // Fonction d’affichage/masquage
    function toggleFields() {
        const role = roleSelect.value;

        if (role === 'microfinance') {
            mfWrapper.style.display = 'block';
            microfinanceSelect.required = true;
            agenceSelect.required = true;
        } else {
            mfWrapper.style.display = 'none';
            microfinanceSelect.required = false;
            agenceSelect.required = false;
        }
    }

    // Quand le rôle change
    roleSelect.addEventListener('change', toggleFields);

    // Charger les agences selon la microfinance choisie
    microfinanceSelect.addEventListener('change', function () {
        const microfinanceId = this.value;
        agenceSelect.innerHTML = '<option value="">Chargement...</option>';
        agenceSelect.disabled = true;

        if (microfinanceId) {
            fetch(`/get-agences/${microfinanceId}`)
                .then(response => response.json())
                .then(data => {
                    agenceSelect.innerHTML = '<option value="">-- Sélectionnez une agence --</option>';
                    data.forEach(agence => {
                        agenceSelect.innerHTML += `<option value="${agence.id}">${agence.nom}</option>`;
                    });
                    agenceSelect.disabled = false;
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    agenceSelect.innerHTML = '<option value="">Erreur de chargement</option>';
                });
        } else {
            agenceSelect.innerHTML = '<option value="">-- Sélectionnez une agence --</option>';
            agenceSelect.disabled = true;
        }
    });

    // Appliquer le bon affichage au chargement initial
    toggleFields();
});
</script>



</body>
</html>
