<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Black Jack Game</title>
</head>
<body>
    <h1>Black Jack Game</h1>
    
    @if(isset($drawn_cards_P))
        {{-- カードを引いた後の表示 --}}
        <h2>あなたのカード:</h2>
        @foreach($drawn_cards_P as $card)
            @if ($card["value"] == 1 )
                <h3>{{ $card["suit"] }} A</h3>
            @elseif ($card["value"] == 1)
                <h3>{{ $card["suit"] }} J</h3>
            @elseif ($card["value"] == 12)
                <h3>{{ $card["suit"] }} Q</h3>
            @elseif ($card["value"] == 13)
                <h3>{{ $card["suit"] }} K</h3>
            @else
                <h3>{{ $card["suit"] }} {{ $card["value"] }}</h3>
            @endif
        @endforeach
    @elseif(isset($player_cards))
        {{-- 初回アクセス時の表示（2枚のカード） --}}
        <h2>あなたのカード:</h2>
        @foreach($player_cards as $card)
            @if ($card["value"] == 1 )
                <h3>{{ $card["suit"] }} A</h3>
            @elseif ($card["value"] == 11)
                <h3>{{ $card["suit"] }} J</h3>
            @elseif ($card["value"] == 12)
                <h3>{{ $card["suit"] }} Q</h3>
            @elseif ($card["value"] == 13)
                <h3>{{ $card["suit"] }} K</h3>
            @else
                <h3>{{ $card["suit"] }} {{ $card["value"] }}</h3>
            @endif
        @endforeach
    @endif

    @if(isset($drawn_cards_D))
        <h2>ディーラーのカード:</h2>
        @foreach ($drawn_cards_D as $card)
            @if ($card["suit"] == 1 )
                <h3>{{ $card["value"] }} 1：A</h3>
            @elseif ($card["suit"] == 11)
                <h3>{{ $card["value"] }} 11：J</h3>
            @elseif ($card["suit"] == 12)
                <h3>{{ $card["value"] }} 12：Q</h3>
            @elseif ($card["suit"] == 13)
                <h3>{{ $card["value"] }} 13：K</h3>
            @else
                <h3>{{ $card["suit"] }} {{ $card["value"] }}</h3>
            @endif
        @endforeach
    @elseif(isset($dealer_cards))
        <h2>ディーラーのカード:</h2>
        @foreach ($dealer_cards as $card)
            @if ($card["value"] == 1 )
                <h3>{{ $card["suit"] }} 1：A</h3>
            @elseif ($card["value"] == 11)
                <h3>{{ $card["suit"] }} 11：J</h3>
            @elseif ($card["value"] == 12)
                <h3>{{ $card["suit"] }} 12：Q</h3>
            @elseif ($card["value"] == 13)
                <h3>{{ $card["suit"] }} 13：K</h3>
            @else
                <h3>{{ $card["suit"] }} {{ $card["value"] }}</h3>
            @endif
        @endforeach
    @endif

    <div style="margin-top: 20px;">
        <form action="{{ route('draw') }}" method="POST">
            @csrf
            @method('PUT')
            <button type="submit">カードを引く</button>
        </form>
        
        <form action="{{ route('top') }}" method="GET">
            <button type="submit">ホームに戻る</button>
        </form>
    </div>
</body>
</html>