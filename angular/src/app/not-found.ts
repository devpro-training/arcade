import { Component } from '@angular/core';
import { RouterLink } from '@angular/router';

@Component({
  selector: 'app-not-found',
  imports: [RouterLink],
  template: `
    <h2>Wrong way</h2>
    <p>There is no page at this address.</p>
    <a routerLink="/">All the mazes</a>
  `,
})
export class NotFound {}
