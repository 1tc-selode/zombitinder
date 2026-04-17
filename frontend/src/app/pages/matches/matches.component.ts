import { Component, OnInit, ChangeDetectionStrategy, ChangeDetectorRef } from '@angular/core';
import { CommonModule } from '@angular/common';
import { Router } from '@angular/router';
import { MatchService } from '../../services/match.service';
import { ZombieStatusPipe } from '../../pipes/zombie-status.pipe';
import { AuthService } from '../../services/auth.service';

@Component({
  selector: 'app-matches',
  standalone: true,
  imports: [CommonModule, ZombieStatusPipe],
  templateUrl: './matches.component.html',
  styleUrl: './matches.component.css',
  changeDetection: ChangeDetectionStrategy.OnPush
})
export class MatchesComponent implements OnInit {
  matches: any[] = [];
  myType = '';

  constructor(private matchService: MatchService, private auth: AuthService, private cdr: ChangeDetectorRef, private router: Router) {}

  ngOnInit() {
    this.matchService.getMatches().subscribe(m => { this.matches = m; this.cdr.markForCheck(); });
    this.auth.me().subscribe(u => { this.myType = u.profile?.type; this.cdr.markForCheck(); });
  }

  goToChat(matchId: number) {
    this.router.navigate(['/chat', matchId]);
  }

  canEat(m: any): boolean {
    return this.myType === 'zombie' && m.profile?.type === 'survivor' && m.profile?.status === 'alive';
  }

  eat(event: Event, m: any) {
    event.preventDefault();
    event.stopPropagation();
    if (confirm(`Biztosan meg akarod enni ${m.profile?.name}-t? 🧟`)) {
      this.matchService.eat(m.partner.id).subscribe({
        next: () => {
          m.profile.status = 'dead';
          this.cdr.markForCheck();
          alert('Nyam nyam! 🧟 A túlélőt megetted!');
        },
        error: (err) => alert(err.error?.message || 'Nem lehet megenni ezt a túlélőt')
      });
    }
  }
}
