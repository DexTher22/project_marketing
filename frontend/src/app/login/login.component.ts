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
  protected formChecked = false;

  protected get emailInvalid(): boolean {
    return this.email.touched && this.email.invalid;
  }

  protected get passwordInvalid(): boolean {
    return this.password.touched && this.password.invalid;
  }

  protected onSubmit(emailInput: HTMLInputElement, passwordInput: HTMLInputElement): void {
    this.loginForm.markAllAsTouched();
    this.formChecked = this.loginForm.valid;
    if (!this.formChecked) {
      const firstInvalidInput = this.email.invalid ? emailInput : passwordInput;
      firstInvalidInput.focus();
      return;
    }
    this.login();
  }

  login() {
    console.log("Belépés...")
    console.log(this.loginForm.value)

    this.auth.login({ name: this.email.value, password: this.password.value }).subscribe({
      next: (res: any) => {
        console.log(res)
        localStorage.setItem("token", res.data.token)
        this.auth.loginSuccess()
        this.router.navigate(['home'])
      },
      error: (err) => {
        console.error(err)
      }
    })
  }
}
