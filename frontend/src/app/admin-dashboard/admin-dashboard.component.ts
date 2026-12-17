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
        { name: 'Rövid termékvideó', detail: 'Budapest', status: 'Ellenőrzésre vár' },
        { name: 'Eseményfotózás', detail: 'Debrecen', status: 'Aktív' },
        { name: 'Közösségi média kampány', detail: 'Szeged', status: 'Aktív' },
      ],
    },
    {
      title: 'Felhasználók',
      columns: ['Felhasználónév', 'Szerepkör'],
      rows: [
        { name: 'user', detail: 'Felhasználó', status: 'Aktív' },
        { name: 'admin', detail: 'Adminisztrátor', status: 'Aktív' },
      ],
    },
  ];
}
