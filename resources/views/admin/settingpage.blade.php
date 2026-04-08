<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Settings – Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      --primary: #000613;
      --primary-blue: #0041c8;
      --primary-dark: #002f9a;
      --surface: #f4f5f7;
      --white: #ffffff;
      --on-surface: #1a1c1e;
      --on-variant: #43474e;
      --outline: #c4c6cf;
      --error: #ba1a1a;
      --success: #198754;
      --radius: 0.5rem;
      --radius-lg: 0.75rem;
      --shadow: 0 2px 12px rgba(0, 0, 0, 0.07);
      --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.12);
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--surface);
      color: var(--on-surface);
      min-height: 100vh;
    }

    .material-symbols-outlined {
      font-size: 18px;
      font-variation-settings: 'FILL' 0, 'wght' 400;
      display: inline-block;
      line-height: 1;
    }

    .topbar {
      background: var(--white);
      border-bottom: 1px solid var(--outline);
      padding: 0 2rem;
      height: 64px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 50;
      box-shadow: var(--shadow);
    }

    .btn-back {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      padding: 7px 15px;
      border-radius: var(--radius);
      font-family: 'Manrope', sans-serif;
      font-weight: 700;
      font-size: 0.75rem;
      cursor: pointer;
      transition: 0.2s;
      text-decoration: none;
      border: none;
      background: #01040a;
      color: #ffffff;
    }

    .btn-back:hover {
      opacity: 0.85;
      transform: translateY(-1px);
    }

    .topbar-center h1 {
      font-family: 'Manrope', sans-serif;
      font-size: 1.4rem;
      font-weight: 800;
      color: var(--primary);
      letter-spacing: -0.03em;
    }

    .wrapper {
      max-width: 680px;
      margin: 0 auto;
      padding: 2rem 1.5rem;
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .settings-card {
      background: var(--white);
      border-radius: var(--radius-lg);
      border: 1px solid var(--outline);
      box-shadow: var(--shadow);
      overflow: hidden;
    }

    .card-header {
      padding: 1.25rem 1.75rem;
      border-bottom: 1px solid var(--outline);
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .card-header-icon {
      width: 36px;
      height: 36px;
      border-radius: var(--radius);
      background: #eef2ff;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .card-header-icon .material-symbols-outlined {
      font-size: 18px;
      color: var(--primary-blue);
    }

    .card-header h2 {
      font-family: 'Manrope', sans-serif;
      font-size: 0.95rem;
      font-weight: 800;
      color: var(--on-surface);
    }

    .card-header p {
      font-size: 0.75rem;
      color: var(--on-variant);
    }

    .card-body {
      padding: 1.75rem;
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
    }

    .input-wrap {
      position: relative;
      display: flex;
      align-items: center;
      width: 100%;
    }

    .input-wrap input,
    .input-wrap select {
      width: 100%;
      padding-right: 45px !important;
      padding-left: 40px !important;
      height: 45px;
      border: 1px solid var(--outline);
      border-radius: var(--radius);
      outline: none;
      font-family: 'Inter', sans-serif;
      font-size: 0.88rem;
      background: #fcfcfc;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .input-wrap input:focus,
    .input-wrap select:focus {
      border-color: var(--primary-blue);
      box-shadow: 0 0 0 3px rgba(0, 65, 200, 0.07);
      background: var(--white);
    }

    .input-wrap>.material-symbols-outlined:first-child {
      position: absolute;
      left: 12px;
      color: var(--on-variant);
      font-size: 20px;
      pointer-events: none;
    }

    .toggle-password {
      position: absolute;
      right: 12px;
      background: none;
      border: none;
      padding: 0;
      margin: 0;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--on-variant);
      z-index: 10;
      height: 100%;
    }

    .toggle-password:hover {
      color: var(--primary-blue);
    }

    .toggle-password span {
      font-size: 20px;
    }

    .avatar-section {
      display: flex;
      align-items: center;
      gap: 1.25rem;
      padding-bottom: 1.25rem;
      border-bottom: 1px solid var(--outline);
    }

    .avatar-wrap {
      position: relative;
      width: 72px;
      height: 72px;
      flex-shrink: 0;
    }

    .avatar-placeholder {
      width: 72px;
      height: 72px;
      border-radius: 50%;
      background: linear-gradient(135deg, #eef2ff, #dce1ff);
      border: 3px solid var(--outline);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Manrope', sans-serif;
      font-weight: 800;
      font-size: 1.5rem;
      color: var(--primary-blue);
    }

    .avatar-edit-btn {
      position: absolute;
      bottom: 0;
      right: 0;
      width: 24px;
      height: 24px;
      border-radius: 50%;
      background: var(--primary-blue);
      border: 2px solid var(--white);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }

    .avatar-edit-btn .material-symbols-outlined {
      font-size: 12px;
      color: var(--white);
    }

    .avatar-edit-btn input {
      position: absolute;
      inset: 0;
      opacity: 0;
      cursor: pointer;
      border-radius: 50%;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 0.35rem;
    }

    label {
      font-family: 'Manrope', sans-serif;
      font-size: 0.65rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--on-variant);
    }

    .btn-save {
      background: linear-gradient(135deg, var(--primary-blue), var(--primary-dark));
      color: var(--white);
      border: none;
      padding: 0.85rem 2.5rem;
      border-radius: var(--radius);
      font-family: 'Manrope', sans-serif;
      font-weight: 700;
      font-size: 0.9rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      transition: all 0.2s;
      box-shadow: 0 4px 12px rgba(0, 65, 200, 0.25);
      align-self: flex-end;
    }

    .btn-save:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 18px rgba(0, 65, 200, 0.3);
    }

    @media (max-width: 600px) {
      .form-row {
        grid-template-columns: 1fr;
      }

      .wrapper {
        padding: 1rem;
      }

      .btn-save {
        width: 100%;
        justify-content: center;
      }
    }
  </style>
</head>

<body>

  <div class="topbar">
    <a href="/admin" class="btn-back">
      <span class="material-symbols-outlined">arrow_back</span>
      Back
    </a>
    <div class="topbar-center">
      <h1>Settings</h1>
    </div>
    <div style="width:100px;"></div>
  </div>

  <div class="wrapper">

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="settings-card">
        <div class="card-header">
          <div class="card-header-icon"><span class="material-symbols-outlined">person</span></div>
          <div>
            <h2>Profile Information</h2>
            <p>Update your personal details</p>
          </div>
        </div>

        <div class="card-body">
          <div class="avatar-section">
            <div class="avatar-wrap">
              @if($admin->profile_photo)
              <img id="avatarImg" src="{{ asset('storage/profiles/' . $admin->profile_photo) }}" alt="Avatar" style="width:72px; height:72px; border-radius:50%; object-fit:cover; border:3px solid var(--outline);" />
              @else
              <div class="avatar-placeholder" id="avatarPlaceholder">{{ substr($admin->fullname, 0, 1) }}</div>
              <img id="avatarImg" src="" alt="Avatar" style="display:none; width:72px; height:72px; border-radius:50%; object-fit:cover; border:3px solid var(--outline);" />
              @endif
              <div class="avatar-edit-btn">
                <span class="material-symbols-outlined">edit</span>
                <input type="file" name="profile_photo" accept="image/*" onchange="loadAvatar(this)" />
              </div>
            </div>
            @error('profile_photo') <small style="color: var(--error); display:block; margin-top:5px;">{{ $message }}</small> @enderror
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Full Name</label>
              <div class="input-wrap">
                <span class="material-symbols-outlined">badge</span>
                <input type="text" name="fullname" value="{{ old('fullname', $admin->fullname) }}" placeholder="Your full name">
              </div>
              @error('fullname') <small style="color: var(--error);">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
              <label>Username</label>
              <div class="input-wrap">
                <span class="material-symbols-outlined">alternate_email</span>
                <input type="text" name="username" value="{{ old('username', $admin->username) }}" placeholder="@username">
              </div>
              @error('username') <small style="color: var(--error);">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
              <label>Email Address</label>
              <div class="input-wrap">
                <span class="material-symbols-outlined">mail</span>
                <input type="email" name="email" value="{{ old('email', $admin->email) }}" placeholder="email@example.com">
              </div>
              @error('email') <small style="color: var(--error);">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
              <label>Gender</label>
              <div class="input-wrap">
                <span class="material-symbols-outlined">wc</span>
                <select name="identity">
                  <option value="">Select Gender</option>
                  <option value="Male" {{ $admin->gender == 'Male' ? 'selected' : '' }}>Male</option>
                  <option value="Female" {{ $admin->gender == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
              </div>
              @error('identity') <small style="color: var(--error);">{{ $message }}</small> @enderror
            </div>
          </div>

          <button type="submit" class="btn-save">
            <span class="material-symbols-outlined">save</span> Save Profile
          </button>
        </div>
      </div>
    </form>

    <form action="{{ route('admin.password.update') }}" method="POST">
      @csrf
      @method('PUT')

      <div class="settings-card">
        <div class="card-header">
          <div class="card-header-icon" style="background:#fff0f0;">
            <span class="material-symbols-outlined" style="color:var(--error);">lock</span>
          </div>
          <div>
            <h2>Change Password</h2>
            <p>Keep your account secure</p>
          </div>
        </div>

        <div class="card-body">
          <div class="form-group">
            <label>Current Password</label>
            <div class="input-wrap">
              <span class="material-symbols-outlined">lock</span>
              <input type="password" name="current_password" id="current_password" placeholder="Enter current password">
              <button type="button" class="toggle-password" onclick="togglePass('current_password', this)" tabindex="-1">
                <span class="material-symbols-outlined">visibility</span>
              </button>
            </div>
            @error('current_password')
            <small style="color: var(--error); font-size: 12px; margin-top: 5px; display: block;">{{ $message }}</small>
            @enderror
          </div>

          <div class="form-group">
            <label>New Password</label>
            <div class="input-wrap">
              <span class="material-symbols-outlined">lock_open</span>
              <input type="password" name="new_password" id="new_password" placeholder="Enter new password">
              <button type="button" class="toggle-password" onclick="togglePass('new_password', this)" tabindex="-1">
                <span class="material-symbols-outlined">visibility</span>
              </button>
            </div>
            @error('new_password')
            <small style="color: var(--error); font-size: 12px; margin-top: 5px; display: block;">{{ $message }}</small>
            @enderror
          </div>

          <div class="form-group">
            <label>Confirm New Password</label>
            <div class="input-wrap">
              <span class="material-symbols-outlined">lock_open</span>
              <input type="password" name="new_password_confirmation" id="new_password_confirmation" placeholder="Confirm new password">
            </div>
          </div>

          <button type="submit" class="btn-save" style="background:linear-gradient(135deg,#ba1a1a,#8b0000); margin-top: 10px;">
            <span class="material-symbols-outlined">lock_reset</span> Update Password
          </button>
        </div>
      </div>
    </form>

  </div>

  <script>
    function loadAvatar(input) {
      if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
          var placeholder = document.getElementById('avatarPlaceholder');
          if (placeholder) placeholder.style.display = 'none';
          var img = document.getElementById('avatarImg');
          img.src = e.target.result;
          img.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
      }
    }

    const successMessage = "{{ session('success') }}";
    if (successMessage && successMessage !== "") {
      Swal.fire({
        icon: 'success',
        title: 'Saved!',
        text: successMessage,
        timer: 3000,
        showConfirmButton: false,
        toast: true,
        position: 'center',
        timerProgressBar: true,
        background: '#ffffff',
        iconColor: '#28a745'
      });
    }

    function togglePass(id, btn) {
      const input = document.getElementById(id);
      const icon = btn.querySelector('.material-symbols-outlined');
      if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = 'visibility_off';
      } else {
        input.type = 'password';
        icon.textContent = 'visibility';
      }
    }
  </script>
</body>

</html>