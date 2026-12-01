<div class="PagePanel">
    <div class="head"><h5 class="iUser">Change Password</h5></div>

    <?php if (!empty($success_message)): ?>
        <div class="success-message" style="color: green; padding: 10px; margin: 10px 0; border: 1px solid green; background-color: #e8f5e8;">
            <?= htmlspecialchars($success_message) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error_message)): ?>
        <div class="error-message" style="color: red; padding: 10px; margin: 10px 0; border: 1px solid red; background-color: #ffe8e8;">
            <?= $error_message ?>
        </div>
    <?php endif; ?>

    <form action="/profile/" method="POST" class="mainForm">
        <?= $csrf->field() ?>
        <fieldset>
            <div class="PageRow noborder">
                <label for="current_password">Current Password:</label>
                <div class="PageInput">
                    <input type="password" data-send-as-hex name="current_password" id="current_password" class="validate[required]" required />
                </div>
                <div class="fix"></div>
            </div>

            <div class="PageRow noborder">
                <label for="new_password">New Password:</label>
                <div class="PageInput">
                    <input type="password" data-send-as-hex name="new_password" id="new_password" class="validate[required]" required minlength="<?= \Auth\PasswordPolicy::MIN_CHARACTERS ?>" autocomplete="new-password" />
                </div>
                <div class="fix">At least <?= \Auth\PasswordPolicy::MIN_CHARACTERS ?> characters. Several unrelated words work well.</div>
            </div>

            <div class="PageRow noborder">
                <label for="confirm_password">Confirm New Password:</label>
                <div class="PageInput">
                    <input type="password" data-send-as-hex name="confirm_password" id="confirm_password" class="validate[required]" required />
                </div>
                <div class="fix"></div>
            </div>

            <div class="PageRow noborder">
                <input type="submit" value="Change Password" class="greyishBtn submitForm" />
                <div class="fix"></div>
            </div>
        </fieldset>
    </form>
</div>

<div class="PagePanel">
    <p>Logged in as: <strong><?= htmlspecialchars($username) ?></strong></p>
    <p><a href="/profile/devices/">Signed-in devices</a></p>
    <form action="/logout/" method="POST" class="LogoutForm">
        <?= $csrf->field() ?>
        <button type="submit">Logout</button>
    </form>
</div>
