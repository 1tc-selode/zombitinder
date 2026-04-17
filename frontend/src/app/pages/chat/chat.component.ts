import { Component, OnInit, ChangeDetectionStrategy, ChangeDetectorRef } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ActivatedRoute } from '@angular/router';
import { FormsModule } from '@angular/forms';
import { MatchService } from '../../services/match.service';
import { AuthService } from '../../services/auth.service';

@Component({
  selector: 'app-chat',
  standalone: true,
  imports: [CommonModule, FormsModule],
  templateUrl: './chat.component.html',
  styleUrl: './chat.component.css',
  changeDetection: ChangeDetectionStrategy.OnPush
})
export class ChatComponent implements OnInit {
  messages: any[] = [];
  newMessage = '';
  matchId = 0;
  myId = 0;

  constructor(
    private route: ActivatedRoute,
    private matchService: MatchService,
    private auth: AuthService,
    private cdr: ChangeDetectorRef
  ) {}

  ngOnInit() {
    this.matchId = +this.route.snapshot.params['matchId'];
    const user = this.auth.getUser();
    this.myId = user?.id;
    this.loadMessages();
  }

  loadMessages() {
    this.matchService.getMessages(this.matchId).subscribe(m => { this.messages = m; this.cdr.markForCheck(); });
  }

  send() {
    if (!this.newMessage.trim()) return;
    this.matchService.sendMessage(this.matchId, this.newMessage).subscribe({
      next: (msg) => {
        this.messages.push(msg);
        this.newMessage = '';
        this.cdr.markForCheck();
      }
    });
  }
}
