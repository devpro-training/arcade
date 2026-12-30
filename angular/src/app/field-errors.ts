import { Component, input } from '@angular/core';
import { FieldTree } from '@angular/forms/signals';

@Component({
  selector: 'app-field-errors',
  template: `
    @if (field()().touched()) {
      @for (error of field()().errors(); track $index) {
        <p role="alert">{{ error.message }}</p>
      }
    }
  `,
})
export class FieldErrors {
  readonly field = input.required<FieldTree<string>>();
}
