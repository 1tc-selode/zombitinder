import { Component, OnInit, ChangeDetectionStrategy, ChangeDetectorRef } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ReactiveFormsModule, FormBuilder, FormGroup, Validators } from '@angular/forms';
import { ProfileService } from '../../services/profile.service';
import { ZombieStatusPipe } from '../../pipes/zombie-status.pipe';

@Component({
  selector: 'app-profile',
  standalone: true,
  imports: [CommonModule, ReactiveFormsModule, ZombieStatusPipe],
  templateUrl: './profile.component.html',
  styleUrl: './profile.component.css',
  changeDetection: ChangeDetectionStrategy.OnPush
})
export class ProfileComponent implements OnInit {
  form: FormGroup;
  profile: any = null;
  success = false;
  error = '';
  avatarFile: File | null = null;
  avatarPreview: string | null = null;

  constructor(private fb: FormBuilder, private profileService: ProfileService, private cdr: ChangeDetectorRef) {
    this.form = this.fb.group({
      name: ['', Validators.required],
      type: ['zombie', Validators.required],
      bio: [''],
      age: [null],
      location: ['']
    });
  }

  ngOnInit() {
    this.profileService.getMyProfile().subscribe({
      next: (p) => {
        this.profile = p;
        this.form.patchValue(p);
        this.cdr.markForCheck();
      },
      error: () => {}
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

  save() {
    this.success = false;
    this.error = '';
    this.profileService.saveProfile(this.form.value, this.avatarFile || undefined).subscribe({
      next: (p) => { this.profile = p; this.success = true; this.cdr.markForCheck(); },
      error: (err) => { this.error = err.error?.message || 'Failed to save'; this.cdr.markForCheck(); }
    });
  }
}
