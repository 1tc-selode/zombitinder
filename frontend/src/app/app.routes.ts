import { Routes } from '@angular/router';
import { authGuard } from './guards/auth.guard';

export const routes: Routes = [
  { path: '', redirectTo: 'login', pathMatch: 'full' },
  { path: 'login', loadComponent: () => import('./pages/login/login.component').then(m => m.LoginComponent) },
  { path: 'register', loadComponent: () => import('./pages/register/register.component').then(m => m.RegisterComponent) },
  { path: 'swipe', loadComponent: () => import('./pages/swipe/swipe.component').then(m => m.SwipeComponent), canActivate: [authGuard] },
  { path: 'matches', loadComponent: () => import('./pages/matches/matches.component').then(m => m.MatchesComponent), canActivate: [authGuard] },
  { path: 'chat/:matchId', loadComponent: () => import('./pages/chat/chat.component').then(m => m.ChatComponent), canActivate: [authGuard] },
  { path: 'profile', loadComponent: () => import('./pages/profile/profile.component').then(m => m.ProfileComponent), canActivate: [authGuard] },
  { path: '**', redirectTo: 'login' }
];
