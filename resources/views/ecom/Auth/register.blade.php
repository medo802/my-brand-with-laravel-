@include('ecom.layout.navbar')










<main>
    <section class="page-header">
        <div class="container">
            <h2 class="page-title">Create Account</h2>
            <p class="page-subtitle">Join Medo Brand for faster checkout and order tracking</p>
        </div>
    </section>

    <section class="contact-content">
        <div class="container">
            <div class="contact-layout" style="grid-template-columns: 1fr;">
                <div class="contact-form-section">
                    <h3 style="margin-bottom: 0.5rem;">Let's get started</h3>
                    <p style="color: #666; margin-bottom: 1.5rem;">Please fill in the details below.</p>



                    <form class="contact-form" action="{{route('customer.store')}}" method="post">
                        @csrf

                        <input type="hidden" name="role" value="customer">
                        <input type="hidden" name="num_of_purchases" value="0">

                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 1rem;">

                            <div class="form-group">
                                @error('name')
                                    <div class="alert alert-danger" style="color: red"  >{{$message}}</div>
                                @enderror
                                <label for="firstName" class="form-label"> Name</label>
                                <input type="text" id="firstName" name="name" class="form-input"
                                    placeholder="John" >
                            </div>
                        </div>
                        <div class="form-group">
                             @error('email')
                                    <div class="alert alert-danger" style="color: red">{{$message}}</div>
                                @enderror
                            <label for="email" class="form-label">Email</label>
                            <input type="text" id="email" name="email" class="form-input"
                                placeholder="you@example.com" >
                        </div>

                        <div class="form-group">
                             @error('password')
                                    <div class="alert alert-danger" style="color: red">{{$message}}</div>
                                @enderror
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-input"
                                placeholder="Create a password"  >
                        </div>

                          <div class="form-group">
                             @error('phone')
                                    <div class="alert alert-danger" style="color: red">{{$message}}</div>
                                @enderror
                            <label for="phone" class="form-label">phone</label>
                            <input type="phone" id="phone" name="phone" class="form-input"
                                placeholder="phone"  >
                        </div>


                         <div class="form-group">
                            @error('gender')
                                    <div class="alert alert-danger" style="color: red">{{$message}}</div>
                                @enderror
                            <label for="gender" class="form-label">gender</label>
                             <select name="gender" id="">
                                 <option value="male">male</option>
                                 <option value="female">female</option>
                            </select>
                        </div>


                        <div class="form-group" style="display:flex; align-items:center; gap: 10px;">
                            <input type="checkbox" id="terms"  style="accent-color: var(--color-primary);">
                            <label for="terms" style="color:#333;">I agree to the <a href="#" class="btn-text"
                                    style="padding:0;">Terms & Privacy</a></label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-full">Create Account</button>
                        <p style="text-align:center; margin-top: 0.5rem; color:#666;">Already have an account? <a
                                href="/login" class="btn-text">Sign in</a></p>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>









@include('ecom.layout.footer')
