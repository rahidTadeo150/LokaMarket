@extends('layouts.seller')

@section('title', 'Laporan Toko - LokaMarket')

@section('content')

	<main class="min-h-screen bg-[#FFFBF2] text-[#102A24]">

		<section class="relative isolate mt-5 overflow-hidden border-b border-[#E5E8DF] bg-white">

			<div class="pointer-events-none absolute -right-20 -top-32 h-80 w-80 rounded-full bg-[#F9BA32]/15 blur-3xl"></div>
			<div class="pointer-events-none absolute -bottom-24 right-1/3 h-64 w-64 rounded-full bg-[#3DA652]/10 blur-3xl"></div>
			<div class="pointer-events-none absolute right-10 top-10 h-28 w-28 rounded-full border-[18px] border-[#F9BA32]/10"></div>
			<div class="pointer-events-none absolute bottom-12 left-1/2 h-3 w-3 rounded-full bg-[#3DA652]/30"></div>

			<div class="relative mx-auto max-w-7xl px-5 py-8 lg:px-8 lg:py-10">

				<div class="flex flex-col gap-7 sm:flex-row sm:items-center sm:justify-between">

					<div class="flex items-center gap-4">

						<div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#F9BA32] to-[#3DA652] text-white shadow-lg shadow-[#008779]/15">
							<i class="fa-solid fa-chart-line text-xl"></i>
						</div>

						<div>

							<div class="mb-2 flex items-center gap-2">

								<span class="rounded-full bg-[#008779]/10 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.15em] text-[#008779]">
									Dashboard Toko
								</span>

								<span class="h-1 w-1 rounded-full bg-[#F9BA32]"></span>

								<span class="text-[10px] font-medium text-[#8A7264]">
									Analytics
								</span>

							</div>

							<h1 class="text-2xl font-extrabold tracking-tight text-[#102A24] sm:text-3xl">
								Laporan Penjualan
							</h1>

							<p class="mt-1.5 text-xs text-[#8A7264] sm:text-sm">
								Pantau performa, pendapatan, dan perkembangan tokomu.
							</p>

						</div>

					</div>

					<div class="relative overflow-hidden rounded-2xl border border-[#E5E8DF] bg-[#FFFBF2] px-5 py-4 shadow-sm">

						<div class="pointer-events-none absolute -right-5 -top-5 h-20 w-20 rounded-full bg-[#F9BA32]/15"></div>

						<div class="relative flex items-center gap-3">

							<div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#F9BA32]/25 to-[#3DA652]/15 text-[#008779]">
								<i class="fa-regular fa-calendar-days text-lg"></i>
							</div>

							<div>
								<p class="text-[9px] font-semibold uppercase tracking-wider text-[#8A7264]">
									Periode Laporan
								</p>

								<p class="mt-1 text-sm font-extrabold text-[#102A24]">
									{{ now()->translatedFormat('F Y') }}
								</p>

								<div class="mt-1.5 flex items-center gap-1.5">
									<span class="h-1.5 w-1.5 rounded-full bg-[#3DA652]"></span>
									<span class="text-[9px] font-medium text-[#3DA652]">
										Laporan Bulanan
									</span>
								</div>
							</div>

						</div>

					</div>

				</div>

				<div class="mt-9 flex items-center gap-3">

					<div class="h-1.5 flex-1 overflow-hidden rounded-full bg-[#F9BA32]/15">
						<div class="h-full w-full rounded-full bg-gradient-to-r from-[#F9BA32] to-[#3DA652]"></div>
					</div>

					<div class="flex items-center gap-1.5 text-[9px] font-semibold tracking-wide text-[#008779]">
						<i class="fa-solid fa-chart-simple"></i>
						<span>STORE INSIGHTS</span>
					</div>

				</div>

			</div>

		</section>

		<div class="mx-auto max-w-7xl space-y-5 px-5 py-5 lg:px-8 lg:py-6">

			{{-- RINGKASAN LAPORAN --}}
			<section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

				{{-- Pendapatan Bulan Ini --}}
				<div class="rounded-xl border border-[#E5E8DF] bg-white p-4 shadow-sm">
					<div class="flex items-start justify-between">
						<div>
							<p class="text-xl font-extrabold tracking-tight">
								Rp{{ number_format($pendapatanBulanIni, 0, ',', '.') }}
							</p>
							<p class="mt-0.5 text-[10px] text-[#8A7264]">
								Pendapatan Bulan Ini
							</p>
						</div>

						<span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#3DA652]/10 text-[#3DA652]">
							<i class="fa-solid fa-sack-dollar text-xs"></i>
						</span>
					</div>
				</div>

				{{-- Total Pesanan --}}
				<div class="rounded-xl border border-[#E5E8DF] bg-white p-4 shadow-sm">
					<div class="flex items-start justify-between">
						<div>
							<p class="text-xl font-extrabold tracking-tight">
								{{ number_format($totalPesanan, 0, ',', '.') }}
							</p>
							<p class="mt-0.5 text-[10px] text-[#8A7264]">
								Total Pesanan
							</p>
						</div>

						<span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#008779]/10 text-[#008779]">
							<i class="fa-solid fa-cart-shopping text-xs"></i>
						</span>
					</div>
				</div>

				{{-- Pertumbuhan --}}
				<div class="rounded-xl border border-[#E5E8DF] bg-white p-4 shadow-sm">
					<div class="flex items-start justify-between">
						<div>
							<p class="text-xl font-extrabold tracking-tight {{ $pertumbuhan >= 0 ? 'text-[#3DA652]' : 'text-red-600' }}">
								{{ $pertumbuhan > 0 ? '+' : '' }}{{ number_format($pertumbuhan, 1, ',', '.') }}%
							</p>
							<p class="mt-0.5 text-[10px] text-[#8A7264]">
								Pertumbuhan dari bulan lalu
							</p>
						</div>

						<span class="flex h-8 w-8 items-center justify-center rounded-full {{ $pertumbuhan >= 0 ? 'bg-[#3DA652]/10 text-[#3DA652]' : 'bg-red-50 text-red-600' }}">
							<i class="fa-solid {{ $pertumbuhan >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }} text-xs"></i>
						</span>
					</div>
				</div>

				{{-- Total Pelanggan --}}
				<div class="rounded-xl border border-[#E5E8DF] bg-white p-4 shadow-sm">
					<div class="flex items-start justify-between">
						<div>
							<p class="text-xl font-extrabold tracking-tight">
								{{ number_format($totalPelanggan, 0, ',', '.') }}
							</p>
							<p class="mt-0.5 text-[10px] text-[#8A7264]">
								Total Pelanggan
							</p>
						</div>

						<span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F9BA32]/15 text-[#008779]">
							<i class="fa-solid fa-users text-xs"></i>
						</span>
					</div>
				</div>

			</section>

			{{-- GRAFIK DAN PRODUK TERLARIS --}}
			<section class="grid grid-cols-1 gap-5 lg:grid-cols-[1.55fr_1fr]">

				{{-- Grafik Pendapatan --}}
				<div class="rounded-xl border border-[#E5E8DF] bg-white p-5 shadow-sm">
					<div class="mb-4 flex items-center justify-between">
						<div>
							<h2 class="text-sm font-bold">Pendapatan 6 Bulan Terakhir</h2>
							<p class="mt-1 text-[9px] text-[#8A7264]">
								Berdasarkan pendapatan toko
							</p>
						</div>

						<button
							type="button"
							class="rounded-full border border-[#E5E8DF] px-3 py-1.5 text-[10px] font-semibold text-[#72594B] transition hover:border-[#008779] hover:text-[#008779]"
						>
							Export CSV
						</button>
					</div>

					<div class="flex h-36 items-end justify-around gap-2 border-b border-[#E5E8DF] px-2 sm:gap-4">
						<div class="flex h-36 items-end justify-around gap-2 border-b border-[#E5E8DF] px-2 sm:gap-4">
							@forelse ($grafikPendapatan as $month)
								<div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-1.5">
									<span class="whitespace-nowrap text-[8px] font-bold text-[#102A24]">
										{{ $month['label'] }}
									</span>

									<div
										class="w-full max-w-10 rounded-t-md {{ $loop->last ? 'bg-gradient-to-t from-[#F9BA32] to-[#3DA652]' : 'bg-[#E5E8DF]' }}"
										style="height: {{ $month['tinggi'] }}%"
										title="{{ $month['bulan'] }}: Rp{{ number_format($month['total'], 0, ',', '.') }}"
									></div>

									<span class="-mb-5 text-[9px] text-[#8A7264]">
										{{ $month['bulan'] }}
									</span>
								</div>
							@empty
								<div class="flex w-full items-center justify-center pb-10 text-[11px] text-[#8A7264]">
									Belum ada data pendapatan.
								</div>
						@endforelse
					</div>
				</div>

				{{-- Produk Terlaris --}}
				<div class="rounded-xl border border-[#E5E8DF] bg-white p-5 shadow-sm">
					<h2 class="mb-1 text-sm font-bold">Produk Terlaris</h2>
					<p class="mb-4 text-[9px] text-[#8A7264]">
						Berdasarkan jumlah produk terjual
					</p>

					<div class="space-y-4">
						@forelse ($produkTerlaris as $product)
							<div>
								<div class="mb-1 flex items-center justify-between gap-3 text-[9px] font-semibold">
									<span class="truncate">
										{{ $product['nama'] }}
									</span>

									<span class="shrink-0 text-[#8A7264]">
										{{ $product['persentase'] }}%
									</span>
								</div>

								<div class="h-1.5 overflow-hidden rounded-full bg-[#E5E8DF]">
									<div
										class="h-full rounded-full bg-[#008779] transition-all"
										style="width: {{ $product['persentase'] }}%"
									></div>
								</div>

								<p class="mt-1 text-[8px] text-[#8A7264]">
									{{ number_format($product['total_terjual'], 0, ',', '.') }} produk terjual
								</p>
							</div>
						@empty
							<div class="py-8 text-center text-[11px] text-[#8A7264]">
								Belum ada produk terjual.
							</div>
						@endforelse
					</div>
				</div>

			</section>

			{{-- PESANAN TERBARU --}}
			<section class="rounded-xl border border-[#E5E8DF] bg-white p-5 shadow-sm">
				<div class="mb-4 flex items-center justify-between">
					<div>
						<h2 class="text-sm font-bold">Pesanan Terbaru</h2>
						<p class="mt-1 text-[9px] text-[#8A7264]">
							Riwayat pesanan yang masuk ke tokomu
						</p>
					</div>
				</div>

				<div class="overflow-x-auto">
					<table class="w-full min-w-[620px] text-left">
						<thead class="border-b border-[#E5E8DF] text-[9px] font-semibold uppercase text-[#8A7264]">
							<tr>
								<th class="pb-2 font-semibold">No. Pesanan</th>
								<th class="pb-2 font-semibold">Pembeli</th>
								<th class="pb-2 font-semibold">Total</th>
								<th class="pb-2 font-semibold">Tanggal</th>
								<th class="pb-2 font-semibold">Status</th>
							</tr>
						</thead>

						<tbody class="divide-y divide-[#E5E8DF] text-[10px] font-semibold">

							@forelse ($pesananTerbaru as $order)
								@php
									$status = $order->status;

									$statusClass = match ($status) {
										'selesai' => 'bg-green-50 text-green-600',
										'dibayar', 'diproses', 'dikirim' => 'bg-[#008779]/10 text-[#008779]',
										'menunggu_pembayaran' => 'bg-[#F9BA32]/15 text-[#9A6B00]',
										'dibatalkan', 'return_ditolak' => 'bg-red-50 text-red-600',
										'pengajuan_return', 'telah_direturn' => 'bg-[#F9BA32]/15 text-[#9A6B00]',
										default => 'bg-gray-50 text-gray-600',
									};

									$statusLabel = ucwords(str_replace('_', ' ', $status));
								@endphp

								<tr>
									<td class="py-3">
										{{ $order->pesanan?->nomor_pesanan ?? '#' . $order->pesanan_id }}
									</td>

									<td class="py-3">
										{{ $order->pesanan?->user?->username ?? 'Pelanggan' }}
									</td>

									<td class="py-3 whitespace-nowrap">
										Rp{{ number_format($order->total_penjual, 0, ',', '.') }}
									</td>

									<td class="py-3 whitespace-nowrap text-[#8A7264]">
										{{ $order->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}
									</td>

									<td class="py-3">
										<span class="inline-flex items-center gap-1 rounded-full px-2 py-1 text-[9px] font-semibold {{ $statusClass }}">
											<i class="fa-solid fa-circle text-[5px]"></i>
											{{ $statusLabel }}
										</span>
									</td>
								</tr>
							@empty
								<tr>
									<td colspan="5" class="py-8 text-center text-[11px] font-medium text-[#8A7264]">
										Belum ada pesanan untuk tokomu.
									</td>
								</tr>
							@endforelse
						</tbody>
					</table>
				</div>
			</section>

		</div>
	</main>
@endsection