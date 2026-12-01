
<?php
$roles = $roles ?? [];
$csrfToken = $csrfToken ?? '';
?>

<div class="container">

    <h2>Add New User</h2>
    <p>Create a new \AIS system account.</p>

    <form action="/AIS/users/store" method="POST">

        <!-- CSRF Security Token -->
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
        >

        <!-- Username -->
        <div class="form-group mb-3">
            <label for="username">Username</label>
            <input
                type="text"
                name="username"
                id="username"
                class="form-control"
                maxlength="100"
                autocomplete="username"
                required
            >
        </div>

        <!-- Email -->
        <div class="form-group mb-3">
            <label for="email">Email Address</label>
            <input
                type="email"
                name="email"
                id="email"
                class="form-control"
                maxlength="150"
                autocomplete="email"
            >
        </div>

        <!-- Password -->
        <div class="form-group mb-3">
            <label for="password">Password</label>
            <input
                type="password"
                name="password"
                id="password"
                class="form-control"
                minlength="8"
                autocomplete="new-password"
                required
            >
            <small class="text-muted">
                Password must contain at least 8 characters.
            </small>
        </div>

        <!-- User Role -->
        <div class="form-group mb-3">
            <label for="role_id">User Role</label>

            <select
                name="role_id"
                id="role_id"
                class="form-control"
                required
            >
                <option value="">Select Role</option>

                <?php foreach ($roles as $role): ?>
                    <option value="<?= (int) $role['role_id'] ?>">
                        <?= htmlspecialchars(
                            $role['role_name'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <!-- Account Status -->
        <div class="form-group mb-3">
            <label for="account_status">Account Status</label>

            <select
                name="account_status"
                id="account_status"
                class="form-control"
                required
            >
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="locked">Locked</option>
            </select>
        </div>

        <!-- Buttons -->
        <button type="submit" class="btn btn-primary">
            Create User
        </button>

        <a href="/AIS/users" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>
