<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Tiket Bus | Cepat & Mudah</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        .card {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">
    <section class="flex justify-center items-center min-h-screen p-4">
        <div class="container mx-auto max-w-lg card bg-white p-8 rounded-xl">

            <h2 class="text-3xl font-bold text-gray-900 text-center mb-6">
                Pesan Ticket
            </h2>

            @if (session('error'))
                <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('booking.process') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="jadwal_id" class="block text-sm font-medium text-gray-700">Pilih Jadwal</label>
                    <select id="jadwal_id" name="jadwal_id" required
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md shadow-sm">
                        <option value="">-- Pilih Rute Keberangkatan --</option>
                        @foreach ($jadwals as $jadwal)
                            <option value="{{ $jadwal->id }}">
                                {{ $jadwal->route->asal ?? 'N/A' }} - {{ $jadwal->route->tujuan ?? 'N/A' }}
                                ({{ $jadwal->jam_berangkat }}, Rp {{ number_format($jadwal->harga) }})
                            </option>
                        @endforeach
                    </select>
                    @error('jadwal_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="qty" class="block text-sm font-medium text-gray-700">Jumlah Tiket</label>
                    <input type="number" id="qty" name="qty" required min="1" value="{{ old('qty', 1) }}"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    @error('qty')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="nama_pemesan" class="block text-sm font-medium text-gray-700">Nama Lengkap
                        Pemesan</label>
                    <input type="text" id="nama_pemesan" name="nama_pemesan" placeholder="Nama Anda" required
                        value="{{ old('nama_pemesan') }}"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    @error('nama_pemesan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <button type="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                        Proses Pemesanan
                    </button>
                </div>
            </form>

        </div>
    </section>
</body>

</html>