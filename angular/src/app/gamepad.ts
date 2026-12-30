import { Component, output } from '@angular/core';
import { Direction } from './round';

@Component({
  selector: 'app-gamepad',
  template: `
    @for (button of buttons; track button.direction) {
      <button type="button" (click)="move.emit(button.direction)">{{ button.name }}</button>
    }
  `,
})
export class Gamepad {
  readonly move = output<Direction>();

  protected readonly buttons: readonly { name: string; direction: Direction }[] = [
    { name: 'Left', direction: 'L' },
    { name: 'Up', direction: 'U' },
    { name: 'Down', direction: 'D' },
    { name: 'Right', direction: 'R' },
  ];
}
