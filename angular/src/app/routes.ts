import { Routes } from '@angular/router';
import { Lobby } from './lobby';
import { MazePage } from './maze-page';
import { NotFound } from './not-found';
import { signedIn } from './signed-in';

export const routes: Routes = [
  { path: '', component: Lobby, title: 'Arcade' },
  { path: 'mazes/:name', component: MazePage, title: 'Play - Arcade' },
  { path: 'scores', loadComponent: () => import('./score-table'), title: 'Scores - Arcade' },
  {
    path: 'replay/:name/:moves',
    loadComponent: () => import('./replay'),
    title: 'Replay - Arcade',
  },
  { path: 'sign-in', loadComponent: () => import('./sign-in'), title: 'Sign in - Arcade' },
  { path: 'register', loadComponent: () => import('./register'), title: 'Register - Arcade' },
  {
    path: 'account',
    loadComponent: () => import('./player-card'),
    canActivate: [signedIn],
    title: 'Account - Arcade',
  },
  { path: '**', component: NotFound, title: 'Not found - Arcade' },
];
