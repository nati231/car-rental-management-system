
<?php include "../includes/header.php"; ?>

<section class="auth-page">

    <div class="auth-card">

        <div class="auth-heading">
            <span class="auth-badge">WELCOME BACK</span>
            <h1>Login to <span>DriveEase</span></h1>
            <p>Access your account and manage your vehicle reservations.</p>
        </div>

        <form action="#" method="POST" class="auth-form">

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="you@example.com"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <button type="submit" class="auth-submit">
                Login to Account →
            </button>

        </form>

        <div class="auth-footer">
            <p>Don't have an account?
                <a href="register.php">Create Account</a>
            </p>
        </div>

        

    </div>

</section>

<?php include "../includes/footer.php"; ?>
