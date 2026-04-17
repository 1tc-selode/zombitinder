import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';

const API = 'http://10.1.47.9:8000/api';

@Injectable({ providedIn: 'root' })
export class MatchService {
  constructor(private http: HttpClient) {}

  getMatches() {
    return this.http.get<any[]>(`${API}/matches`);
  }

  getMessages(matchId: number) {
    return this.http.get<any[]>(`${API}/matches/${matchId}/messages`);
  }

  sendMessage(matchId: number, body: string) {
    return this.http.post<any>(`${API}/matches/${matchId}/messages`, { body });
  }

  eat(survivorId: number) {
    return this.http.post<any>(`${API}/events/eat`, { survivor_id: survivorId });
  }
}
