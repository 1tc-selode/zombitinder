import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';

const API = 'http://10.1.47.9:8000/api';

@Injectable({ providedIn: 'root' })
export class SwipeService {
  constructor(private http: HttpClient) {}

  swipe(swipedId: number, direction: 'like' | 'dislike') {
    return this.http.post<any>(`${API}/swipe`, { swiped_id: swipedId, direction });
  }
}
