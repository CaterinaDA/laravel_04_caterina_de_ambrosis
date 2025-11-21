<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public $articles = [
        [
            'id' => 1,
            'title' => 'Decorazioni Natalizie Fai-da-te',
            'preview' => 'Idee semplici e creative per rendere magica la tua casa.',
            'text' => 'Il Natale è l’occasione perfetta per dare sfogo alla creatività: ghirlande fatte con rami di pino, candele profumate alla cannella, centrotavola con lucine e palline. Bastano pochi materiali economici per creare un’atmosfera calda e accogliente.',
            'img' => '/media/decorazioni.jpg',
        ],
        [
            'id' => 2,
            'title' => 'I migliori film natalizi da vedere',
            'preview' => 'Classici intramontabili e nuove uscite per entrare nello spirito natalizio.',
            'text' => 'Dai grandi classici come "Mamma ho perso l’aereo" e "The Holiday" fino alle nuove uscite in streaming, i film di Natale sono perfetti per una serata sul divano con plaid e cioccolata calda.',
            'img' => '/media/theater.jpg',
        ],
        [
            'id' => 3,
            'title' => 'Biscotti di Natale: ricetta facile e gustosa',
            'preview' => 'Biscotti allo zenzero, alla cannella e al cioccolato per riempire la casa di profumo.',
            'text' => 'Preparare biscotti di Natale è un rituale che mette di buonumore: formine a tema, glassa colorata, zuccherini e spezie rendono ogni teglia unica. Perfetti da regalare o da gustare con una tazza di tè caldo.',
            'img' => '/media/biscotti.jpg',
        ],
    ];

    public function index()
    {
        return view('articles.index', ['articles' => $this->articles]);
    }

    public function show($id)
    {
        foreach ($this->articles as $article) {
            if ($id == $article['id']) {
                return view('articles.show', ['article' => $article]);
            }
        }
    }
}
