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
    username: ['', Validators.required],
    password: ['', Validators.required],
  })
  protected readonly username = this.loginForm.controls.username;
  protected readonly password = this.loginForm.controls.password;
  protected passwordVisible = false;
  protected loginFailed = false;

  protected get usernameInvalid(): boolean {
    return this.username.touched && this.username.invalid;
  }

  protected get passwordInvalid(): boolean {
    return this.password.touched && this.password.invalid;
  }

  protected onSubmit(usernameInput: HTMLInputElement, passwordInput: HTMLInputElement): void {
    this.loginForm.markAllAsTouched();
    this.loginFailed = false;
    if (this.loginForm.invalid) {
      const firstInvalidInput = this.username.invalid ? usernameInput : passwordInput;
      firstInvalidInput.focus();
      return;
    }

    this.auth.login(this.username.value.trim(), this.password.value).subscribe({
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
