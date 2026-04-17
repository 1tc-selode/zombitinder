import { Component, OnInit, ChangeDetectionStrategy, ChangeDetectorRef } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ProfileService } from '../../services/profile.service';
import { SwipeService } from '../../services/swipe.service';
import { ZombieStatusPipe } from '../../pipes/zombie-status.pipe';

@Component({
  selector: 'app-swipe',
  standalone: true,
  imports: [CommonModule, ZombieStatusPipe],
  templateUrl: './swipe.component.html',
  styleUrl: './swipe.component.css',
  changeDetection: ChangeDetectionStrategy.OnPush
})
export class SwipeComponent implements OnInit {
  profiles: any[] = [];
  index = 0;
  loaded = false;
  matchAlert = false;
  lastMatchName = '';

  constructor(private profileService: ProfileService, private swipeService: SwipeService, private cdr: ChangeDetectorRef) {}

  ngOnInit() {
    this.loadProfiles();
  }

  loadProfiles() {
    this.profileService.getProfiles().subscribe(p => {
      this.profiles = p;
      this.index = 0;
      this.loaded = true;
      this.cdr.markForCheck();
    });
  }

  currentProfile() {
    return this.profiles[this.index] || {};
  }

  swipeDirection: 'like' | 'dislike' | null = null;
  animating = false;

  swipe(direction: 'like' | 'dislike') {
    if (this.animating) return;
    this.animating = true;
    this.swipeDirection = direction;
    this.cdr.markForCheck();

    const profile = this.profiles[this.index];

    setTimeout(() => {
      this.swipeService.swipe(profile.user_id, direction).subscribe({
        next: (res) => {
          if (res.matched) {
            this.lastMatchName = profile.name;
            this.matchAlert = true;
          }
          this.index++;
          if (this.index >= this.profiles.length) {
            this.profiles = [];
            this.loaded = true;
          }
          this.swipeDirection = null;
          this.animating = false;
          this.cdr.detectChanges();
        }
      });
    }, 400);
  }

  refresh() {
    this.loaded = false;
    this.cdr.markForCheck();
    this.profileService.getProfilesRefresh().subscribe(p => {
      this.profiles = p;
      this.index = 0;
      this.loaded = true;
      this.cdr.markForCheck();
    });
  }
}
