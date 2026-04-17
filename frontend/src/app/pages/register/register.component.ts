import { Component, ChangeDetectionStrategy, ChangeDetectorRef } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ReactiveFormsModule, FormBuilder, FormGroup, Validators } from '@angular/forms';
import { Router, RouterLink } from '@angular/router';
import { AuthService } from '../../services/auth.service';
import { ProfileService } from '../../services/profile.service';

@Component({
  selector: 'app-register',
  standalone: true,
  imports: [CommonModule, ReactiveFormsModule, RouterLink],
  templateUrl: './register.component.html',
  styleUrl: './register.component.css',
  changeDetection: ChangeDetectionStrategy.OnPush
})
export class RegisterComponent {
  step = 1;
  error = '';
  regForm: FormGroup;
  profileForm: FormGroup;
  avatarFile: File | null = null;
  avatarPreview: string | null = null;

  constructor(
    private fb: FormBuilder,
    private auth: AuthService,
    private profileService: ProfileService,
    private router: Router,
    private cdr: ChangeDetectorRef
  ) {
    this.regForm = this.fb.group({
      name: ['', Validators.required],
      email: ['', [Validators.required, Validators.email]],
      password: ['', [Validators.required, Validators.minLength(6)]],
      password_confirmation: ['', Validators.required]
    });
    this.profileForm = this.fb.group({
      type: ['zombie', Validators.required],
      bio: [''],
      age: [null],
      location: ['']
    });
  }

  registerStep() {
    this.auth.register(this.regForm.value).subscribe({
      next: () => { this.step = 2; this.cdr.markForCheck(); },
      error: (err) => { this.error = err.error?.message || 'Registration failed'; this.cdr.markForCheck(); }
    });
  }

  onAvatarSelected(event: Event) {
    const file = (event.target as HTMLInputElement).files?.[0];
    if (file) {
      this.avatarFile = file;
      const reader = new FileReader();
      reader.onload = () => { this.avatarPreview = reader.result as string; this.cdr.markForCheck(); };
      reader.readAsDataURL(file);
    }
  }

  createProfile() {
    const data = { ...this.profileForm.value, name: this.regForm.value.name };
    this.profileService.saveProfile(data, this.avatarFile || undefined).subscribe({
      next: () => this.router.navigate(['/swipe']),
      error: (err) => { this.error = err.error?.message || 'Profile creation failed'; this.cdr.markForCheck(); }
    });
  }
}
