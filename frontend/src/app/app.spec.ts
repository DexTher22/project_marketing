import { provideHttpClient } from '@angular/common/http';
import { ComponentFixture, TestBed } from '@angular/core/testing';
import { provideRouter, Router } from '@angular/router';
import { App } from './app';
import { routes } from './app.routes';

describe('App', () => {
  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [App],
      providers: [provideRouter(routes), provideHttpClient()],
    }).compileComponents();
  });

  it('should create the app', () => {
    const fixture = TestBed.createComponent(App);
    const app = fixture.componentInstance;
    expect(app).toBeTruthy();
  });

  it('should render the login page through the router outlet', async () => {
    const fixture = TestBed.createComponent(App);
    fixture.detectChanges();
    await TestBed.inject(Router).navigateByUrl('/login');
    fixture.detectChanges();
    const compiled = fixture.nativeElement as HTMLElement;
    expect(compiled.querySelector('h1')?.textContent).toBe('Bejelentkezés');
  });
});

describe('Demo login', () => {
  let router: Router;
  let page: HTMLElement;
  let fixture: ComponentFixture<App>;

  beforeEach(async () => {
    sessionStorage.removeItem('pm.demoRole');
    TestBed.configureTestingModule({
      imports: [App],
      providers: [provideRouter(routes), provideHttpClient()],
    });
    fixture = TestBed.createComponent(App);
    page = fixture.nativeElement;
    router = TestBed.inject(Router);
    fixture.detectChanges();
    await router.navigateByUrl('/login');
    fixture.detectChanges();
  });

  afterEach(() => sessionStorage.removeItem('pm.demoRole'));

  async function submit(username: string, password: string) {
    for (const [name, value] of Object.entries({ username, password })) {
      const field = page.querySelector<HTMLInputElement>('input[name="' + name + '"]')!;
      field.value = value;
      field.dispatchEvent(new Event('input'));
    }
    page.querySelector<HTMLButtonElement>('button[type="submit"]')!.click();
    await fixture.whenStable();
    fixture.detectChanges();
  }

  it('opens the regular dashboard and keeps users out of admin', async () => {
    await submit('user', 'User1234');
    expect(router.url).toBe('/home');
    await router.navigateByUrl('/admin-dashboard');
    expect(router.url).toBe('/home');
  });

  it('shows two admin tables with disabled actions and clears access on logout', async () => {
    await submit('admin', 'Admin1234');
    expect(router.url).toBe('/admin-dashboard');
    expect(page.querySelectorAll('table').length).toBe(2);
    expect(page.querySelectorAll('tbody button:enabled').length).toBe(0);
    page.querySelector<HTMLButtonElement>('header button')!.click();
    await fixture.whenStable();
    expect(router.url).toBe('/login');
    await router.navigateByUrl('/admin-dashboard');
    expect(router.url).toBe('/login');
  });

  it('rejects mismatched credentials', async () => {
    await submit('admin', 'User1234');
    expect(router.url).toBe('/login');
    expect(page.textContent).toContain('Hibás felhasználónév vagy jelszó.');
    expect(sessionStorage.getItem('pm.demoRole')).toBeNull();
  });
});
