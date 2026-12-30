import { Component, inject } from '@angular/core';
import { ArcadeApi } from './arcade-api';

@Component({
  selector: 'app-waiting',
  template: `
    @if (mazes.hasValue()) {
      <ng-content />
    } @else if (mazes.error()) {
      <p role="alert">The arcade does not answer.</p>
      <button type="button" (click)="api.reload()">Try again</button>
    } @else {
      <p>The mazes are on their way.</p>
    }
  `,
})
export class Waiting {
  protected readonly api = inject(ArcadeApi);
  protected readonly mazes = this.api.mazes;
}
