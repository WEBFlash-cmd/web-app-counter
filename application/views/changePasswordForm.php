<form method="post" action="/change-pass">
    <h1>Change Password</h1>

    <?php if (isset($msg)): ?>
        <div class="msg"><?= htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <input
        type="password"
        name="current_password"
        placeholder="Current password"
        required
    />
    <input
        type="password"
        name="new_password"
        placeholder="New password"
        required
    />
    <button>Change Password</button>
    <a href="/">Back to home</a>
</form>

<style>
    body {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    form {
        width: 500px;
        border: 1px solid black;
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 10px;
    }

    .msg {
        color: blue;
    }

    .error {
        color: red;
    }
</style>
