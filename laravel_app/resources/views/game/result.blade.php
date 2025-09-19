<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>リザルト</title>
</head>
<body>
    <h1>ゲーム結果</h1>
    @if($winner === 'player')
        <h2>あなたの勝ちです！</h2>
    @elseif($winner === 'dealer')
        <h2>あなたの手札がバースト(合計:21)を超えたため、ディーラーの勝利です</h2>
    @elseif($winner === 'draw')
        <h2>引き分けです！</h2>
    @else
        <h2>両者ブラックジャックのため不戦勝となります</h2>
    @endif
    <a href="{{ route('top') }}">ホームに戻る</a>
</body>
</html>