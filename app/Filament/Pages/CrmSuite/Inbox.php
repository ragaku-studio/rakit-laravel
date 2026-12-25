<?php

namespace App\Filament\Pages\CrmSuite;

use Illuminate\Support\Str;
use Livewire\Attributes\Locked;

/**
 * WhatsApp-style inbox on demo data. Nothing is sent anywhere and a reload resets it.
 */
class Inbox extends CrmPage
{
    private const MAX_LENGTH = 1000;

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'crm/inbox';

    protected static ?string $title = 'Inbox WhatsApp';

    protected string $view = 'filament.pages.crm.inbox';

    /** @var array<int, array<string, mixed>> */
    #[Locked]
    public array $conversations = [];

    #[Locked]
    public int $activeId = 1;

    public string $search = '';

    public string $draft = '';

    public function mount(): void
    {
        $chat = fn (string $from, string $text, string $time): array => compact('from', 'text', 'time');

        $this->conversations = [
            1 => ['name' => 'Andi Wijaya', 'business' => 'Kopi Senja', 'stage' => 'Penawaran', 'value' => 12_500_000, 'unread' => 2, 'messages' => [
                $chat('them', 'Halo kak, mau tanya paket branding buat kedai kopi', '09.12'),
                $chat('me', 'Halo Kak Andi! Siap, kedainya sudah jalan atau baru mau buka?', '09.15'),
                $chat('them', 'Baru mau buka bulan depan', '09.20'),
                $chat('them', 'Kira-kira berapa ya budgetnya?', '09.21'),
            ]],
            2 => ['name' => 'Citra Lestari', 'business' => 'Citra Skincare', 'stage' => 'Negosiasi', 'value' => 24_000_000, 'unread' => 1, 'messages' => [
                $chat('me', 'Kak, revisi penawarannya sudah gua kirim ya', 'Kemarin'),
                $chat('them', 'Sudah dibaca. Bisa dicicil 2x nggak?', '08.45'),
            ]],
            3 => ['name' => 'Eko Nugroho', 'business' => 'Bengkel Maju', 'stage' => 'Prospek', 'value' => 6_000_000, 'unread' => 0, 'messages' => [
                $chat('them', 'Website bengkel bisa sekalian booking online?', 'Kemarin'),
                $chat('me', 'Bisa Pak, nanti pelanggan pilih jadwal langsung dari HP', 'Kemarin'),
            ]],
            4 => ['name' => 'Fitri Handayani', 'business' => 'Klinik Sehati', 'stage' => 'Deal', 'value' => 36_000_000, 'unread' => 0, 'messages' => [
                $chat('them', 'DP sudah ditransfer ya, mohon dicek', 'Senin'),
                $chat('me', 'Sudah masuk Bu, terima kasih. Kickoff kita jadwalkan Rabu', 'Senin'),
            ]],
        ];

        $this->open(1);
    }

    public function open(int $id): void
    {
        if (isset($this->conversations[$id])) {
            $this->activeId = $id;
            $this->conversations[$id]['unread'] = 0;
            $this->draft = '';
        }
    }

    public function send(): void
    {
        $text = Str::limit(trim($this->draft), self::MAX_LENGTH, '');

        if ($text === '') {
            return;
        }

        $this->conversations[$this->activeId]['messages'][] = ['from' => 'me', 'text' => $text, 'time' => now('Asia/Jakarta')->format('H.i')];
        $this->draft = '';
        $this->dispatch('message-sent');
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $term = Str::lower(trim($this->search));

        return [
            'list' => array_filter($this->conversations, fn (array $item): bool => $term === '' || str_contains(Str::lower($item['name'].' '.$item['business']), $term)),
            'active' => $this->conversations[$this->activeId],
            'templates' => [
                'Sapaan' => 'Halo Kak! Terima kasih sudah menghubungi kami. Boleh tahu nama usahanya?',
                'Harga' => 'Untuk harga, gua kirim penawaran sesuai kebutuhan ya Kak. Boleh info target selesainya kapan?',
                'Follow up' => 'Halo Kak, gua mau follow up penawaran kemarin. Ada yang mau ditanyakan?',
            ],
        ];
    }
}
