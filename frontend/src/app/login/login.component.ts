import { Component, inject } from '@angular/core';
import { FormBuilder, ReactiveFormsModule, Validators } from '@angular/forms';
import { AuthService } from '../services/auth-service';
import { Router, RouterLink } from '@angular/router';

@Component({
  imports: [ReactiveFormsModule, RouterLink],
  selector: 'app-login',
  styleUrl: './login.component.css',
  templateUrl: './login.component.html',
})
export class LoginComponent {
  builder = inject(FormBuilder)
  auth = inject(AuthService)
  router = inject(Router)

  loginForm = this.builder.nonNullable.group({
    email: ['', [Validators.required, Validators.email]],
    password: ['', Validators.required],
  })
  protected readonly email = this.loginForm.controls.email;
  protected readonly password = this.loginForm.controls.password;
  protected passwordVisible = false;
  protected loginFailed = false;

  protected get emailInvalid(): boolean {
    return this.email.touched && this.email.invalid;
  }

  protected get passwordInvalid(): boolean {
    return this.password.touched && this.password.invalid;
  }

  protected onSubmit(emailInput: HTMLInputElement, passwordInput: HTMLInputElement): void {
    this.loginForm.markAllAsTouched();
    this.loginFailed = false;
    if (this.loginForm.invalid) {
      const firstInvalidInput = this.email.invalid ? emailInput : passwordInput;
      firstInvalidInput.focus();
      return;
    }

    this.auth.login(this.email.value.trim(), this.password.value).subscribe({
      next: (res) => {
        const role = this.auth.loginSuccess(res.data);
        this.router.navigateByUrl(role === 'admin' ? '/admin-dashboard' : '/home');
      },
      error: () => {
        this.loginFailed = true;
      },
    });
  }
}
