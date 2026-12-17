import { inject, Injectable } from '@angular/core';
import { Router } from '@angular/router';
import { Observable, of, throwError } from 'rxjs';

interface LoginResponse {
  data: { isAdmin: 0 | 1 };
}

// Ideiglenes demófiókok a backend bekötéséig.
const accounts = [
  { email: 'user@test.lan', password: 'User1234', isAdmin: 0 },
  { email: 'admin@test.lan', password: 'Admin1234', isAdmin: 1 },
] as const;

@Injectable({ providedIn: 'root' })
export class AuthService {
  private readonly router = inject(Router);

  get role() {
    return sessionStorage.getItem('pm.demoRole');
  }

  login(email: string, password: string): Observable<LoginResponse> {
    const account = accounts.find(a => a.email === email && a.password === password);
    if (!account) return throwError(() => new Error('Hibás belépési adatok'));

    return of({ data: { isAdmin: account.isAdmin } });
  }

  loginSuccess(data: LoginResponse['data']) {
    const role = data.isAdmin === 1 ? 'admin' : 'user';
    sessionStorage.setItem('pm.demoRole', role);
    return role;
  }

  logout() {
    sessionStorage.removeItem('pm.demoRole');
    this.router.navigateByUrl('/login');
  }
}
