<div wire:poll.10s>
    <div class="page-header">
        <h1>Kitchen Display System</h1>
        <p>Monitor dan kelola pesanan dapur secara real-time</p>
    </div>

    <!-- KDS Stats -->
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:14px;margin-bottom:24px;">
        <div class="stat-card olive-card">
            <div class="stat-icon"><i class="fas fa-hourglass-start"></i></div>
            <div class="stat-value">{{ $pendingItems->count() }}</div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card salmon-card">
            <div class="stat-icon"><i class="fas fa-fire"></i></div>
            <div class="stat-value">{{ $cookingItems->count() }}</div>
            <div class="stat-label">Sedang Dimasak</div>
        </div>
        <div class="stat-card lime-card">
            <div class="stat-icon"><i class="fas fa-check-double"></i></div>
            <div class="stat-value">{{ $finishedItems->count() }}</div>
            <div class="stat-label">Selesai Hari Ini</div>
        </div>
    </div>

    <!-- PENDING ORDERS -->
    @if($pendingItems->count() > 0)
    <div style="margin-bottom:28px;">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
            <div style="width:10px;height:10px;background:#d97706;border-radius:50%;animation:pulse 1.5s infinite;"></div>
            <h2 style="font-size:16px;font-weight:700;color:var(--olive-dark);">Pesanan Masuk — Pending</h2>
            <span class="badge badge-pending">{{ $pendingItems->count() }}</span>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px;">
            @foreach($pendingItems as $item)
                <div class="kitchen-order-card pending">
                    <div class="card-header">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div style="width:30px;height:30px;background:var(--olive);border-radius:8px;display:flex;align-items:center;justify-content:center;color:white;font-size:13px;font-weight:700;font-family:'Roboto Mono',monospace;">
                                {{ $item->order->table->number }}
                            </div>
                            <span style="font-size:13px;font-weight:700;color:var(--olive-dark);">Meja {{ $item->order->table->number }}</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:4px;font-size:12px;color:#b45309;font-family:'Roboto Mono',monospace;">
                            <i class="fas fa-clock"></i> {{ $item->menu->cook_time * $item->quantity }} menit
                        </div>
                    </div>
                    <div style="padding:14px;">
                        <div style="font-size:15px;font-weight:700;color:var(--olive-dark);margin-bottom:4px;">
                            {{ $item->menu->name }}
                        </div>
                        <div style="font-size:13px;color:#9a7060;margin-bottom:14px;">
                            <span style="font-weight:600;">{{ $item->quantity }}x</span> porsi ·
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </div>
                        <button wire:click="startCooking({{ $item->id }})"
                                class="btn btn-primary" style="width:100%;justify-content:center;">
                            <i class="fas fa-fire"></i> Mulai Masak
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- COOKING NOW -->
    @if($cookingItems->count() > 0)
    <div style="margin-bottom:28px;">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
            <div style="width:10px;height:10px;background:var(--salmon);border-radius:50%;animation:pulse 1s infinite;"></div>
            <h2 style="font-size:16px;font-weight:700;color:var(--olive-dark);">Sedang Dimasak</h2>
            <span class="badge badge-cooking">{{ $cookingItems->count() }}</span>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px;">
            @foreach($cookingItems as $item)
                @php
                    $totalCookMinutes = $item->menu->cook_time * $item->quantity;
                    $totalSeconds = $totalCookMinutes * 60;
                    $startedAt = $item->cook_started_at->timestamp;
                @endphp
                 <div class="kitchen-order-card cooking"
                     x-data="{
                         totalSeconds: {{ $totalSeconds }},
                         startedAt: {{ $startedAt }},
                         remaining: {{ $totalSeconds }},
                         alarmActive: false,
                         init() {
                             this.tick();
                             this._interval = setInterval(() => this.tick(), 1000);
                         },
                         tick() {
                             let elapsed = Math.floor(Date.now() / 1000) - this.startedAt;
                             this.remaining = Math.max(0, this.totalSeconds - elapsed);
                             if (this.remaining === 0) {
                                 clearInterval(this._interval);
                                 if (!this.alarmActive) {
                                     this.alarmActive = true;
                                     this.playAlert();
                                 }
                             }
                         },
                         playAlert() {
                             try {
                                 let audio = new Audio('/sounds/freesound_community-kitchen-timer-33043.mp3');
                                 audio.loop = true;
                                 audio.volume = 0.5;
                                 audio.play().catch(() => {});
                                 this._audio = audio;
                             } catch(e) {}
                         },
                         stopAlarm() {
                             if (this._audio) {
                                 this._audio.pause();
                                 this._audio.currentTime = 0;
                                 this._audio = null;
                             }
                             this.alarmActive = false;
                         },
                         destroy() {
                             this.stopAlarm();
                             if (this._interval) clearInterval(this._interval);
                         },
                         format(s) {
                             let h = String(Math.floor(s / 3600)).padStart(2, '0');
                             let m = String(Math.floor((s % 3600) / 60)).padStart(2, '0');
                             let sec = String(s % 60).padStart(2, '0');
                             return h + ':' + m + ':' + sec;
                         },
                         pct() {
                             return Math.min(100, ((this.totalSeconds - this.remaining) / this.totalSeconds) * 100);
                         }
                     }">
                    <div class="card-header">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div style="width:30px;height:30px;background:var(--salmon);border-radius:8px;display:flex;align-items:center;justify-content:center;color:white;font-size:13px;font-weight:700;font-family:'Roboto Mono',monospace;">
                                {{ $item->order->table->number }}
                            </div>
                            <span style="font-size:13px;font-weight:700;color:var(--olive-dark);">Meja {{ $item->order->table->number }}</span>
                        </div>
                        <div x-show="remaining > 0"
                             style="font-size:14px;font-weight:700;font-family:'Roboto Mono',monospace;color:var(--salmon);"
                             x-text="format(remaining)"></div>
                        <div x-show="remaining === 0"
                             style="font-size:14px;font-weight:700;font-family:'Roboto Mono',monospace;color:#dc2626;">
                            TERLAMBAT!
                        </div>
                    </div>
                    <div style="padding:14px;">
                        <div style="font-size:15px;font-weight:700;color:var(--olive-dark);margin-bottom:4px;">{{ $item->menu->name }}</div>
                        <div style="font-size:13px;color:#9a7060;margin-bottom:10px;">{{ $item->quantity }}x porsi &middot; {{ $totalCookMinutes }} menit total</div>

                        <div style="margin-bottom:14px;">
                            <div style="display:flex;justify-content:space-between;font-size:11px;color:#9a7060;margin-bottom:4px;">
                                <span>Progress memasak</span>
                                <span style="font-family:'Roboto Mono',monospace;" x-text="Math.round(pct()) + '%'"></span>
                            </div>
                            <div class="progress-bar">
                                <div class="fill"
                                     :style="'width:' + Math.min(100, pct()) + '%;' + (remaining === 0 ? 'background:#dc2626;' : '')"></div>
                            </div>
                        </div>

                        <button x-on:click="stopAlarm()" wire:click="finishCooking({{ $item->id }})"
                                class="btn btn-success" style="width:100%;justify-content:center;">
                            <i class="fas fa-check-circle"></i> Selesai Dimasak
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- No active orders -->
    @if($pendingItems->count() == 0 && $cookingItems->count() == 0)
    <div class="card" style="text-align:center;padding:60px;">
        <i class="fas fa-fire-burner" style="font-size:52px;opacity:0.15;margin-bottom:16px;color:var(--maranara);"></i>
        <p style="font-size:16px;font-weight:600;color:#9a7060;">Tidak ada pesanan aktif saat ini</p>
        <p style="font-size:13px;color:#b0a090;margin-top:4px;">Pesanan baru akan muncul di sini secara real-time</p>
    </div>
    @endif

    <!-- FINISHED TODAY -->
    @if($finishedItems->count() > 0)
    <div class="card" style="margin-top:24px;">
        <div class="card-title">
            <i class="fas fa-history" style="color:var(--olive);margin-right:8px"></i>Selesai Hari Ini
        </div>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Waktu Selesai</th>
                        <th>Meja</th>
                        <th>Menu</th>
                        <th>Qty</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($finishedItems as $item)
                        <tr>
                            <td style="font-family:'Roboto Mono',monospace;font-size:13px;">{{ $item->cook_finished_at->format('H:i') }}</td>
                            <td style="font-weight:600;">Meja {{ $item->order->table->number }}</td>
                            <td>{{ $item->menu->name }}</td>
                            <td style="font-family:'Roboto Mono',monospace;">{{ $item->quantity }}x</td>
                            <td><span class="badge badge-done"><i class="fas fa-circle-check" style="font-size:9px;"></i>Selesai</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <style>
    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(1.3); }
    }
    </style>
</div>
