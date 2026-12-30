import { Component, OnDestroy, computed, output, signal } from '@angular/core';

@Component({
  selector: 'app-continue',
  template: `
    <p>{{ message() }}</p>
    <button type="button" (click)="coin.emit()">Insert coin</button>
  `,
})
export class Continue implements OnDestroy {
  readonly coin = output();

  protected readonly seconds = signal(9);
  protected readonly message = computed(() =>
    this.seconds() > 0 ? `Continue? ${this.seconds()}` : 'Game over',
  );

  private readonly timer = setInterval(
    () => this.seconds.update((seconds) => Math.max(0, seconds - 1)),
    1000,
  );

  ngOnDestroy() {
    clearInterval(this.timer);
  }
}
