@include('ecom.layout.navbar')











<main>
    <section class="page-header">
        <div class="container">
            <h2 class="page-title">Login</h2>
            <p class="page-subtitle">Access your account to track orders and manage your profile</p>
        </div>
    </section>

    <section class="contact-content">
        <div class="container">
            <div class="contact-layout" style="grid-template-columns: 1fr;">
                <div class="contact-form-section">
                    <h3 style="margin-bottom: 0.5rem;">Welcome Back</h3>
                    <p style="color: #666; margin-bottom: 1.5rem;">Please enter your details to continue.</p>

                    <form class="contact-form" action="/login_check" method="post">

                        @csrf


                        <div class="form-group">

                            <label for="email" class="form-label">Email</label>
                            <input type="text" id="email" name="email" class="form-input"
                                placeholder="you@example.com" >

                        </div>
                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-input"
                                placeholder="Your password" >
                        </div>
                        <div class="form-group"
                            style="display:flex; justify-content: space-between; align-items: center;">
                            <label style="display:flex; align-items:center; gap: 8px; color:#333;">
                                <input type="checkbox" name="remember" style="accent-color: var(--color-primary);">
                                <span>Remember me</span>
                            </label>
                            <a href="#" class="btn-text" style="padding:0;">Forgot password?</a>
                        </div>
                        <button type="submit" class="btn btn-primary btn-full">Sign In</button>
                        <p style="text-align:center; margin-top: 0.5rem; color:#666;">Don't have an account? <a
                                href="/register" class="btn-text">Create one</a></p>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>







@include('ecom.layout.footer')
