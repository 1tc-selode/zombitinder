import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { BehaviorSubject, tap, catchError, of } from 'rxjs';
import { Router } from '@angular/router';

const API = 'http://10.1.47.9:8000/api';

@Injectable({ providedIn: 'root' })
export class AuthService {
  private loggedIn$ = new BehaviorSubject<boolean>(false);
  isLoggedIn$ = this.loggedIn$.asObservable();

  constructor(private http: HttpClient, private router: Router) {
    // On startup, verify token with backend
    if (localStorage.getItem('token')) {
      this.http.get<any>(`${API}/me`).pipe(
        catchError(() => {
          this.clearStorage();
          return of(null);
        })
      ).subscribe(user => {
        if (user) {
          this.loggedIn$.next(true);
          localStorage.setItem('user', JSON.stringify(user));
        }
      });
    }
  }

  register(data: { name: string; email: string; password: string; password_confirmation: string }) {
    return this.http.post<any>(`${API}/register`, data).pipe(
      tap(res => {
        localStorage.setItem('token', res.token);
        localStorage.setItem('user', JSON.stringify(res.user));
        this.loggedIn$.next(true);
      })
    );
  }

  login(data: { email: string; password: string }) {
    return this.http.post<any>(`${API}/login`, data).pipe(
      tap(res => {
        localStorage.setItem('token', res.token);
        localStorage.setItem('user', JSON.stringify(res.user));
        this.loggedIn$.next(true);
      })
    );
  }

  logout() {
    return this.http.post(`${API}/logout`, {}).pipe(
      tap(() => {
        this.clearStorage();
        this.loggedIn$.next(false);
        this.router.navigate(['/login']);
      })
    );
  }

  me() {
    return this.http.get<any>(`${API}/me`);
  }

  isLoggedIn(): boolean {
    return this.loggedIn$.value;
  }

  getUser() {
    const u = localStorage.getItem('user');
    return u ? JSON.parse(u) : null;
  }

  private clearStorage() {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
  }
}
