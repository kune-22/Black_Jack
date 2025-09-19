<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TopController extends Controller
{
    function HOME() {
        return view("top.Home");
    }

    function result(Request $request) {
        $winner = session('winner');
        return view("game.result", compact('winner'));
    }

    function startGame(Request $request) {
        // セッションをクリアして新しいゲームを開始
        session()->forget(['first_card', 'drawn_cards_P', 'dealer_first', 'drawn_cards_D']);
        
        // ゲーム画面にリダイレクト
        return redirect()->route('game');
    }

    // カード合計値を計算するヘルパー関数
    private function calculateTotal($cards) {
        $total = 0;
        foreach ($cards as $card) {
            // J,Q,Kは10として扱う場合
            $value = $card['value'] > 10 ? 10 : $card['value'];
            $total += $value;
        }
        return $total;
    }

    function main() {
        // セッションにカード情報があるかチェック
        if (session('drawn_cards_P')) {
            // 既にカードが引かれている場合
            $first_card = session('first_card');
            $drawn_cards_P = session('drawn_cards_P');
            $dealer_first = session('dealer_first');
            $drawn_cards_D = session('drawn_cards_D');
            if (session('game_over')) {
                $winner = session('winner');
                return view("game.result",compact('winner'));
            } else {
                return view("game.black_jack", compact("first_card", "drawn_cards_P", "dealer_first", "drawn_cards_D"));
            }
        }
        
        // 初回アクセスの場合
        $suits = [
            'Hearts',   
            'Diamonds',
            'Clubs',
            'Spades',
        ];
        $values = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13,];
    
        $cards = [];
        foreach ($suits as $suit) {
            foreach ($values as $value) {
                $cards[] = [
                    'suit' => $suit,
                    'value' => $value,
                ];
            }
        }
        
        // プレイヤー側が2枚のカードをランダムに引く
        $player_random_cards = array_rand($cards, 2);
        $player_cards = [
            $cards[$player_random_cards[0]],
            $cards[$player_random_cards[1]]
        ];

        // ディーラー側が2枚のカードをランダムに引く
        $dealer_random_cards = array_rand($cards, 2);
        $dealer_cards = [
            $cards[$dealer_random_cards[0]],
            $cards[$dealer_random_cards[1]]
        ];
        
        // 最初のカードと引いたカードをセッションに保存
        session(['first_card' => $player_cards[0]]);
        session(['dealer_first' => $dealer_cards[0]]);
        session(['drawn_cards_P' => $player_cards]);
        session(['drawn_cards_D' => $dealer_cards]);
        
        return view("game.black_jack", compact("player_cards", "dealer_cards"));
    }

    function draw(Request $request){
        // カードデッキを再定義
        $suits = [
            'Hearts',   
            'Diamonds',
            'Clubs',
            'Spades',
        ];
        $values = [
            1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13,
        ];
    
        $cards = [];
        foreach ($suits as $suit) {
            foreach ($values as $value) {
                $cards[] = [
                    'suit' => $suit,
                    'value' => $value,
                ];
            }
        }
        
        // ランダムなカードを取得
        $random_key_P = array_rand($cards, 1);
        $new_card_P = $cards[$random_key_P];
        $random_key_D = array_rand($cards, 1);
        $new_card_D = $cards[$random_key_D];
        
        // 既に引いたプレイヤー側のカードを取得
        $drawn_cards_P = session('drawn_cards_P', []);
        $drawn_cards_P[] = $new_card_P;

        // すでに引いたディーラー側のカードを取得
        $drawn_cards_D = session('drawn_cards_D', []);
        $drawn_cards_D[] = $new_card_D;

        // 合計値を計算
        $player_total = $this->calculateTotal($drawn_cards_P);
        $dealer_total = $this->calculateTotal($drawn_cards_D);

        // ゲーム終了判定
        if ($player_total >= 21) {
            session(['game_over' => true]);
            if ($player_total > 21) {
                $winner = 'Dealer'; // プレイヤーがバースト
            } elseif ($player_total == 21 && $dealer_total != 21) {
                $winner = 'Player'; // プレイヤーがブラックジャック
            } elseif ($player_total == 21 && $dealer_total == 21) {
                $winner = 'Draw'; // 両者ブラックジャック
            } else {
                $winner = 'Dealer'; // ディーラーがブラックジャックまたは同点
            }
            session(['winner' => $winner]);
            return view("game.result",compact('winner'));
        } else {
            session(['game_over' => false]);
        }

        // セッションに保存
        session(['drawn_cards_P' => $drawn_cards_P]);
        session(['drawn_cards_D' => $drawn_cards_D]);
        
        // 最初のカードと新しく引いたカードをビューに渡す
        $first_card = session('first_card');
        $dealer_first = session('dealer_first');
        return redirect()->route("game");
    }
}
