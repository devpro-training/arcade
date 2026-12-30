import { HttpErrorResponse, HttpInterceptorFn } from '@angular/common/http';
import { retry, timer } from 'rxjs';

export const patience: HttpInterceptorFn = (request, next) => {
  if (request.method !== 'GET') {
    return next(request);
  }

  return next(request).pipe(
    retry({
      count: 5,
      delay: (error: HttpErrorResponse, attempt) => {
        if (error.status >= 400 && error.status < 500) {
          throw error;
        }

        return timer(attempt * 1000);
      },
    }),
  );
};
