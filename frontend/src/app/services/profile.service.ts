import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';

const API = 'http://10.1.47.9:8000/api';

@Injectable({ providedIn: 'root' })
export class ProfileService {
  constructor(private http: HttpClient) {}

  getMyProfile() {
    return this.http.get<any>(`${API}/profile`);
  }

  saveProfile(data: any, avatarFile?: File) {
    const formData = new FormData();
    Object.keys(data).forEach(key => {
      if (data[key] !== null && data[key] !== undefined) {
        formData.append(key, data[key]);
      }
    });
    if (avatarFile) {
      formData.append('avatar', avatarFile);
    }
    return this.http.post<any>(`${API}/profile`, formData);
  }

  getProfiles() {
    return this.http.get<any[]>(`${API}/profiles`);
  }

  getProfilesRefresh() {
    return this.http.get<any[]>(`${API}/profiles?refresh=1`);
  }
}
