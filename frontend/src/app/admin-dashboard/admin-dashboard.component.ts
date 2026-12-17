import { Component, inject } from '@angular/core';
import { AuthService } from '../services/auth-service';

@Component({
  selector: 'app-admin-dashboard',
  templateUrl: './admin-dashboard.component.html',
  styleUrls: ['../dashboard/dashboard.component.css', './admin-dashboard.component.css'],
})
export class AdminDashboardComponent {
  protected readonly auth = inject(AuthService);
  protected readonly sections = [
    {
      title: 'Hirdetések',
      columns: ['Hirdetés címe', 'Helyszín'],
      rows: [
        { email: 'Rövid termékvideó', detail: 'Budapest', status: 'Ellenőrzésre vár' },
        { email: 'Eseményfotózás', detail: 'Debrecen', status: 'Aktív' },
        { email: 'Közösségi média kampány', detail: 'Szeged', status: 'Aktív' },
      ],
    },
    {
      title: 'Felhasználók',
      columns: ['E-mail cím', 'Szerepkör'],
      rows: [
        { email: 'user@test.lan', detail: 'Felhasználó', status: 'Aktív' },
        { email: 'admin@test.lan', detail: 'Adminisztrátor', status: 'Aktív' },
      ],
    },
  ];
}
