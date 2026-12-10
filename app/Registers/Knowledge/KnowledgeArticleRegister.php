<?php

namespace App\Registers\Knowledge;

use App\Models\Knowledge\KnowledgeArticle;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Organizational knowledge and lessons learned (ISO 9001 7.1.6). Every
 * employee reads published articles and may propose new ones; publishing
 * is for users who may update the register.
 */
class KnowledgeArticleRegister extends Register
{
    public const CATEGORIES = [
        ['id' => 'lesson_learned', 'label' => 'Alınan ders', 'color' => 'amber'],
        ['id' => 'best_practice', 'label' => 'İyi uygulama', 'color' => 'green'],
        ['id' => 'know_how', 'label' => 'Teknik bilgi / püf noktası', 'color' => 'blue'],
        ['id' => 'failure', 'label' => 'Hata ve çözümü', 'color' => 'red'],
        ['id' => 'customer', 'label' => 'Müşteriye özel bilgi', 'color' => 'purple'],
        ['id' => 'external', 'label' => 'Dış kaynak (standart, seminer, fuar)', 'color' => 'gray'],
    ];

    public const SOURCES = [
        ['id' => 'capa', 'label' => 'DÖF'],
        ['id' => 'problem', 'label' => 'Uygunsuzluk'],
        ['id' => 'audit', 'label' => 'Denetim'],
        ['id' => 'complaint', 'label' => 'Müşteri şikâyeti'],
        ['id' => 'ohs_incident', 'label' => 'İSG olayı'],
        ['id' => 'project', 'label' => 'Proje / yeni ürün'],
        ['id' => 'kaizen', 'label' => 'Kaizen'],
        ['id' => 'experience', 'label' => 'Tecrübe / ayrılan çalışan'],
        ['id' => 'other', 'label' => 'Diğer'],
    ];

    public const STATUSES = [
        ['id' => 'draft', 'label' => 'Onay bekliyor', 'color' => 'amber'],
        ['id' => 'published', 'label' => 'Yayında', 'color' => 'green'],
        ['id' => 'archived', 'label' => 'Arşivde', 'color' => 'gray'],
    ];

    public function key(): string
    {
        return 'knowledge';
    }

    public function model(): string
    {
        return KnowledgeArticle::class;
    }

    public function title(): string
    {
        return 'Kurumsal Bilgi ve Alınan Dersler';
    }

    public function singular(): string
    {
        return 'Bilgi Kaydı';
    }

    public function subtitle(): string
    {
        return 'Alınan dersler, iyi uygulamalar ve kuruluşta kalması gereken bilgi';
    }

    public function icon(): string
    {
        return 'book-open';
    }

    public function help(): string
    {
        return '<p class="mb-2">Kuruluşun işini yaparken edindiği ve kaybetmemesi gereken bilgiler burada toplanır (ISO 9001 7.1.6).</p>'
            .'<ul class="list-disc pl-5 space-y-1"><li>Her çalışan yayındaki kayıtları okur ve yeni bilgi önerebilir; öneri, yetkili onaylayıp yayımlayınca herkese açılır.</li>'
            .'<li>Kapanan DÖF, denetim, İSG olayı veya ayrılan bir çalışanın tecrübesi gibi <b>kaynağı</b> belirtilir; böylece bilginin nereden geldiği izlenir.</li>'
            .'<li>Bilginin sahibi gözden geçirme tarihinde kaydın hâlâ geçerli olup olmadığını kontrol eder.</li>'
            .'<li>Listede filtrelerle başlık, anahtar kelime veya kategoriye göre arama yapılabilir.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::text('title', 'Başlık')->required()->table()->wide()->section('Bilgi'),
            Field::select('category', 'Kategori', self::CATEGORIES)->required()->default('lesson_learned')->table()->section('Bilgi'),
            Field::department('department_id', 'Birim')->table()->section('Bilgi'),
            Field::text('process', 'Proses / ürün / makine')->section('Bilgi'),
            Field::textarea('summary', 'Özet (ne öğrendik?)')->required()->section('Bilgi'),
            Field::textarea('details', 'Ayrıntılar / olay')->section('Bilgi'),
            Field::textarea('recommendation', 'Bundan sonra ne yapmalı?')->section('Bilgi'),
            Field::text('keywords', 'Anahtar kelimeler')->help('Virgülle ayırın')->section('Bilgi'),
            Field::select('source_type', 'Kaynak', self::SOURCES)->section('Kaynak'),
            Field::text('source_ref', 'Kaynak kaydı')->help('Örn. DOF-2026-014')->section('Kaynak'),
            Field::user('author_id', 'Öneren')->readonly()->table()->section('Kaynak'),
            Field::user('owner_id', 'Bilgi sahibi')->manager()->section('Yayın'),
            Field::select('status', 'Durum', self::STATUSES)->required()->default('draft')->manager()->table()->section('Yayın'),
            Field::date('published_at', 'Yayın tarihi')->readonly()->section('Yayın'),
            Field::date('review_date', 'Gözden geçirme tarihi')->manager()->section('Yayın'),
        ];
    }

    public function scope(Builder $query, User $user): Builder
    {
        if ($this->canManage($user)) {
            return $query;
        }

        return $query->where(fn (Builder $q) => $q->where('status', 'published')->orWhere('author_id', $user->id));
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        if ($record === null) {
            $data['author_id'] = $user->id;
            $data['status'] ??= 'draft';
        }
        if (($data['status'] ?? null) === 'published' && ! $record?->getAttribute('published_at')) {
            $data['published_at'] = today()->toDateString();
            $data['owner_id'] ??= $user->id;
            $data['review_date'] ??= Carbon::today()->addYear()->toDateString();
        }

        return $data;
    }

    public function myWork(User $user): array
    {
        $items = [];
        if ($this->canManage($user)) {
            foreach (KnowledgeArticle::where('status', 'draft')->where('author_id', '!=', $user->id)->get() as $a) {
                $items[] = ['code' => $a->code, 'title' => $a->title, 'reason' => 'Bilgi önerisi onay bekliyor', 'due' => null, 'url' => route('knowledge.show', $a->id)];
            }
        }
        foreach (KnowledgeArticle::where('owner_id', $user->id)->where('status', 'published')->whereDate('review_date', '<=', today()->addDays(30))->get() as $a) {
            $items[] = ['code' => $a->code, 'title' => $a->title, 'reason' => 'Bilgi kaydı gözden geçirmesi', 'due' => $a->review_date, 'url' => route('knowledge.show', $a->id)];
        }

        return $items;
    }
}
