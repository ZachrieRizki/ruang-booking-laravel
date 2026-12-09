@extends('layouts.app')

@section('content')
    <!-- Hero -->
    <section class="bg-stone-950 text-white">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-6 py-16 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 rounded-full bg-rose-500/15 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-rose-300 ring-1 ring-rose-500/30">
                    Bandung Coworking &amp; Meeting Hub
                </span>

                <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">
                    Booking Ruang Meeting &amp; Studio Kreatif <span class="text-rose-400">Sekali Klik.</span>
                </h1>

                <p class="mt-4 max-w-xl text-base text-stone-300">
                    Pilih ruang rapat, studio podcast, atau private pod di pusat Kota Bandung.
                    Tarif transparan per jam, fasilitas lengkap, dan konfirmasi reservasi instan.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#ruangan" class="rounded-xl bg-rose-600 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-rose-500">
                        Jelajahi Ruangan
                    </a>
                    <a href="#booking" class="rounded-xl border border-white/20 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
                        Buat Reservasi Sekarang
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="grid grid-cols-2 gap-4 rounded-3xl border border-white/10 bg-stone-900 p-6">
                    <div class="rounded-2xl bg-stone-950 p-5">
                        <p class="text-xs font-semibold text-stone-400">Ruang Tersedia</p>
                        <p class="mt-2 text-3xl font-extrabold text-white">{{ $stats['rooms'] }}</p>
                        <p class="mt-1 text-xs text-emerald-400">Siap dipakai hari ini</p>
                    </div>
                    <div class="rounded-2xl bg-stone-950 p-5">
                        <p class="text-xs font-semibold text-stone-400">Reservasi Aktif</p>
                        <p class="mt-2 text-3xl font-extrabold text-rose-400">{{ $stats['active_bookings'] }}</p>
                        <p class="mt-1 text-xs text-stone-400">Terjadwal di sistem</p>
                    </div>
                    <div class="col-span-2 rounded-2xl bg-gradient-to-r from-rose-600 to-orange-600 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-white/80">Total Transaksi Terkonfirmasi</p>
                        <p class="mt-1 text-2xl font-extrabold text-white">
                            Rp {{ number_format($stats['revenue'], 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Flash Message -->
    @if (session('success'))
        <div class="mx-auto mt-6 max-w-6xl px-6">
            <div class="rounded-2xl border border-emerald-300 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-900">
                ✓ {{ session('success') }}
            </div>
        </div>
    @endif

    <!-- Room Catalog -->
    <section id="ruangan" class="mx-auto max-w-6xl px-6 py-16">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-rose-600">KATALOG RUANGAN</p>
                <h2 class="mt-1 text-3xl font-extrabold tracking-tight">Pilih Ruang Sesuai Agenda Kamu</h2>
            </div>

            <div class="flex flex-wrap gap-2">
                @foreach ($categories as $cat)
                    <a
                        href="{{ route('home', ['category' => $cat]) }}#ruangan"
                        class="rounded-xl px-4 py-2 text-xs font-bold transition {{ $category === $cat ? 'bg-stone-900 text-white' : 'border border-stone-200 bg-white text-stone-600 hover:border-rose-400' }}"
                    >
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($rooms as $room)
                <article class="flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="relative h-32 bg-gradient-to-br {{ $room->accent }} p-5 text-white">
                        <span class="rounded-lg bg-black/25 px-2.5 py-1 text-xs font-bold backdrop-blur-sm">
                            {{ $room->category }}
                        </span>
                        <span class="absolute right-4 top-5 rounded-lg bg-white px-2.5 py-1 text-[11px] font-extrabold text-stone-900">
                            Maks {{ $room->capacity }} Org
                        </span>
                        <p class="absolute bottom-4 left-5 text-lg font-extrabold">
                            {{ $room->formattedRate() }} <span class="text-xs font-medium text-white/80">/ jam</span>
                        </p>
                    </div>

                    <div class="flex flex-1 flex-col p-5">
                        <h3 class="text-lg font-extrabold text-stone-900">{{ $room->name }}</h3>
                        <p class="mt-2 flex-1 text-xs leading-relaxed text-stone-500">
                            {{ $room->facilities }}
                        </p>

                        <button
                            type="button"
                            onclick="selectRoom({{ $room->id }})"
                            class="mt-5 w-full rounded-xl bg-stone-900 py-2.5 text-xs font-bold text-white transition hover:bg-rose-600"
                        >
                            Pilih Ruang Ini
                        </button>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Booking Form + Recent Bookings -->
    <section id="booking" class="border-t border-stone-200 bg-white py-16">
        <div class="mx-auto grid max-w-6xl gap-10 px-6 lg:grid-cols-12">
            <!-- Form -->
            <div class="lg:col-span-5">
                <div class="rounded-3xl border border-stone-200 bg-stone-50 p-7">
                    <p class="text-xs font-bold uppercase tracking-widest text-rose-600">FORM RESERVASI</p>
                    <h2 class="mt-1 text-2xl font-extrabold">Jadwalkan Ruangan</h2>

                    @if ($errors->any())
                        <div class="mt-4 rounded-xl border border-rose-300 bg-rose-50 p-3 text-xs text-rose-700">
                            <ul class="list-disc pl-4 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('bookings.store') }}" method="POST" class="mt-6 space-y-4">
                        @csrf
                        <div>
                            <label for="room_id" class="mb-1.5 block text-xs font-bold text-stone-600">Pilih Ruangan</label>
                            <select id="room_id" name="room_id" required class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm focus:border-rose-500 focus:outline-none">
                                @foreach ($allRooms as $r)
                                    <option value="{{ $r->id }}" @selected(old('room_id') == $r->id)>
                                        {{ $r->name }} ({{ $r->formattedRate() }}/jam)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="customer_name" class="mb-1.5 block text-xs font-bold text-stone-600">Nama Pemesan</label>
                            <input id="customer_name" name="customer_name" type="text" required value="{{ old('customer_name') }}" placeholder="cth. Dimas Saputra" class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm focus:border-rose-500 focus:outline-none" />
                        </div>

                        <div>
                            <label for="customer_phone" class="mb-1.5 block text-xs font-bold text-stone-600">Nomor WhatsApp</label>
                            <input id="customer_phone" name="customer_phone" type="tel" required value="{{ old('customer_phone') }}" placeholder="08xxxxxxxxxx" class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm focus:border-rose-500 focus:outline-none" />
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div class="col-span-3 sm:col-span-1">
                                <label for="booking_date" class="mb-1.5 block text-xs font-bold text-stone-600">Tanggal</label>
                                <input id="booking_date" name="booking_date" type="date" required value="{{ old('booking_date', now()->toDateString()) }}" min="{{ now()->toDateString() }}" class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2.5 text-xs focus:border-rose-500 focus:outline-none" />
                            </div>
                            <div>
                                <label for="start_time" class="mb-1.5 block text-xs font-bold text-stone-600">Mulai</label>
                                <select id="start_time" name="start_time" class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2.5 text-xs focus:border-rose-500 focus:outline-none">
                                    @foreach (['09:00', '10:00', '11:00', '13:00', '14:00', '16:00', '18:00'] as $t)
                                        <option value="{{ $t }}" @selected(old('start_time', '10:00') === $t)>{{ $t }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="duration_hours" class="mb-1.5 block text-xs font-bold text-stone-600">Durasi</label>
                                <select id="duration_hours" name="duration_hours" class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2.5 text-xs focus:border-rose-500 focus:outline-none">
                                    @foreach ([1, 2, 3, 4, 6, 8] as $h)
                                        <option value="{{ $h }}" @selected(old('duration_hours', 2) == $h)>{{ $h }} Jam</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="notes" class="mb-1.5 block text-xs font-bold text-stone-600">Catatan (Opsional)</label>
                            <input id="notes" name="notes" type="text" value="{{ old('notes') }}" placeholder="cth. Butuh kabel HDMI & kopi" class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm focus:border-rose-500 focus:outline-none" />
                        </div>

                        <button type="submit" class="w-full rounded-xl bg-rose-600 py-3 text-sm font-bold text-white transition hover:bg-rose-700">
                            Konfirmasi Reservasi
                        </button>
                    </form>
                </div>
            </div>

            <!-- Bookings Table -->
            <div id="riwayat" class="lg:col-span-7">
                <p class="text-xs font-bold uppercase tracking-widest text-rose-600">LIVE BOOKING LOG</p>
                <h2 class="mt-1 text-2xl font-extrabold">Daftar Reservasi Terbaru</h2>
                <p class="mt-1 text-sm text-stone-500">Data tersimpan langsung di database Eloquent Laravel.</p>

                <div class="mt-6 space-y-3">
                    @forelse ($recentBookings as $booking)
                        <div class="flex flex-col justify-between gap-4 rounded-2xl border border-stone-200 bg-stone-50/70 p-5 sm:flex-row sm:items-center">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="rounded-md bg-stone-900 px-2 py-0.5 font-mono text-[11px] font-bold text-white">
                                        {{ $booking->booking_code }}
                                    </span>
                                    <span class="rounded-md px-2 py-0.5 text-[11px] font-bold {{ $booking->status === 'confirmed' ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600' }}">
                                        {{ $booking->status === 'confirmed' ? 'Terkonfirmasi' : 'Dibatalkan' }}
                                    </span>
                                </div>

                                <h3 class="mt-2 font-bold text-stone-900">
                                    {{ $booking->room?->name }} — {{ $booking->customer_name }}
                                </h3>
                                <p class="mt-0.5 text-xs text-stone-500">
                                    {{ $booking->booking_date->format('d M Y') }} · {{ $booking->start_time }} WIB ({{ $booking->duration_hours }} jam)
                                    @if ($booking->notes)
                                        · {{ $booking->notes }}
                                    @endif
                                </p>
                            </div>

                            <div class="flex items-center justify-between gap-3 sm:flex-col sm:items-end">
                                <span class="text-sm font-extrabold text-rose-600">{{ $booking->formattedTotal() }}</span>
                                @if ($booking->status === 'confirmed')
                                    <form action="{{ route('bookings.cancel', $booking) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs font-semibold text-stone-500 underline hover:text-rose-600">
                                            Batalkan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="rounded-2xl border border-dashed border-stone-300 p-8 text-center text-sm text-stone-500">
                            Belum ada reservasi tercatat.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <script>
        function selectRoom(roomId) {
            const select = document.getElementById('room_id');
            if (select) {
                select.value = String(roomId);
            }
            document.getElementById('booking')?.scrollIntoView({ behavior: 'smooth' });
        }
    </script>
@endsection
