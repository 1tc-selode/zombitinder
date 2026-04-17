import { Pipe, PipeTransform } from '@angular/core';

@Pipe({ name: 'zombieStatus', standalone: true })
export class ZombieStatusPipe implements PipeTransform {
  transform(value: string): string {
    switch (value) {
      case 'zombie': return '🧟 Zombi';
      case 'survivor': return '🏃 Túlélő';
      case 'alive': return '💚 Élő';
      case 'dead': return '💀 Halott';
      default: return value;
    }
  }
}
