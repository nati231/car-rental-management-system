
<?php include "../includes/header.php"; ?>

<section class="auth-page">

    <div class="auth-card">

        <div class="auth-heading">
            <span class="auth-badge">JOIN DRIVE EASE</span>
            <h1>Create Your <span>Account</span></h1>
            <p>Register to explore vehicles and manage your reservations.</p>
        </div>

        <form action="#" method="POST" class="auth-form">

            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input
                    type="text"
                    id="fullname"
                    name="fullname"
                    placeholder="Enter your full name"
                    required
                >
            </div>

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
                <label for="phone">Phone Number</label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    placeholder="+251 9..."
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                    minlength="8"
                    required
                >
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Repeat your password"
                    minlength="8"
                    required
                >
            </div>

            <button type="submit" class="auth-submit">
                Create Account →
            </button>

        </form>

        <div class="auth-footer">
            <p>Already have an account?
                <a href="login.php">Login</a>
            </p>
        </div>

        

    </div>

</section>

<?php include "../includes/footer.php"; ?>
