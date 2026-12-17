import { Component, inject } from '@angular/core';
import { FormBuilder, ReactiveFormsModule, Validators } from '@angular/forms';
import { RouterLink } from '@angular/router';


@Component({
  selector: 'app-register',
  imports: [ReactiveFormsModule, RouterLink],
  templateUrl: './register.component.html',
  styleUrl: './register.component.css',
})
export class RegisterComponent {

  builder = inject(FormBuilder);
  protected passwordVisible = false;
  protected passwordConfirmVisible = false;
  readonly roles = [
    { value: 'advertiser', label: 'Cég / Hirdető' },
    { value: 'creator', label: 'Kreatív / Influenszer' },
  ] as const;

  registerForm = this.builder.group({
    email: ['',[Validators.required, Validators.email]],
    password: ['',[Validators.required, Validators.minLength(8)]],
    password_confirm: ['',[Validators.required]],
    role: ['', [Validators.required]],
    privacyAccepted: this.builder.nonNullable.control(false, Validators.requiredTrue),
  });

  protected get email() {
    return this.registerForm.controls.email;
  }

  protected get password() {
    return this.registerForm.controls.password;
  }

  protected get passwordConfirm() {
    return this.registerForm.controls.password_confirm;
  }

  protected get emailInvalid(): boolean {
    return this.email.touched && this.email.invalid;
  }

  protected get passwordInvalid(): boolean {
    return this.password.touched && this.password.invalid;
  }

  protected get passwordConfirmInvalid(): boolean {
    return this.passwordConfirm.touched && (this.passwordConfirm.invalid || !this.passwordMatch());
  }

  protected get roleInvalid(): boolean {
    return this.registerForm.controls.role.touched && this.registerForm.controls.role.invalid;
  }

  protected get privacyInvalid(): boolean {
    return this.registerForm.controls.privacyAccepted.touched && this.registerForm.controls.privacyAccepted.invalid;
  }

  protected onSubmit(
    roleOptions: HTMLDivElement,
    emailInput: HTMLInputElement,
    passwordInput: HTMLInputElement,
    passwordConfirmInput: HTMLInputElement,
    privacyInput: HTMLInputElement,
  ): void {
    this.registerForm.markAllAsTouched();

    if (this.registerForm.invalid || !this.passwordMatch()) {
      if (this.registerForm.controls.role.invalid) {
        roleOptions.focus();
      } else if (this.email.invalid) {
        emailInput.focus();
      } else if (this.password.invalid) {
        passwordInput.focus();
      } else if (this.passwordConfirmInvalid) {
        passwordConfirmInput.focus();
      } else {
        privacyInput.focus();
      }

      return;
    }

    console.log(this.registerForm.value);
  }

  protected passwordMatch(): boolean {
    return this.password.value === this.passwordConfirm.value;
  }
}
