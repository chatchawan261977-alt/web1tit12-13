@extends('layout.app')

@section('title', 'การ์ดอวยพร')

@section('content')
    <div class="card">
        <h1>การ์ดอวยพร</h1>

        <h2>ถึง {{ $to }}</h2>

        <p>จาก {{ $from }}</p>

        <p>{{ $wish }}</p>

        <a href="{{ route('card.index') }}">สร้างการ์ดใหม่</a>
    </div>
    <style>
        html:has(body .card) {
            min-height: 100%;
            background:
                radial-gradient(circle at 12% 18%, rgba(255, 255, 255, .8) 0 3px, transparent 4px),
                radial-gradient(circle at 88% 76%, rgba(255, 255, 255, .7) 0 4px, transparent 5px),
                linear-gradient(135deg, #a9eee0, #e5faf3 48%, #fff0b8);
            background-size: 42px 42px, 58px 58px, auto;
        }

        body:has(.card) {
            display: grid;
            place-items: center;
            box-sizing: border-box;
            min-height: 100vh;
            margin: 0;
            padding: 28px 16px;
            color: #174f4c;
            font-family: "Leelawadee UI", Tahoma, sans-serif;
        }

        body:has(.card) .card {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            box-sizing: border-box;
            width: min(100%, 560px);
            padding: clamp(32px, 8vw, 58px);
            border: 1px solid rgba(255, 255, 255, .9);
            border-radius: 32px;
            background: rgba(255, 255, 255, .94);
            box-shadow: 0 26px 72px rgba(27, 119, 105, .22);
            text-align: center;
        }

        body:has(.card) .card::before,
        body:has(.card) .card::after {
            position: absolute;
            z-index: -1;
            pointer-events: none;
            font-size: clamp(2.5rem, 9vw, 4.5rem);
            opacity: .24;
        }

        body:has(.card) .card::before {
            top: 8px;
            right: 18px;
            content: "💦";
            transform: rotate(15deg);
        }

        body:has(.card) .card::after {
            bottom: 8px;
            left: 18px;
            content: "🌼";
            transform: rotate(-15deg);
        }

        body:has(.card) .card h1 {
            margin: 0;
            color: #087f75;
            font-size: clamp(1.8rem, 7vw, 2.5rem);
        }

        body:has(.card) .card h1::after {
            display: block;
            margin-top: 12px;
            content: "🌼 สุขสันต์วันสงกรานต์ 💦";
            color: #d78a1f;
            font-size: 1rem;
            font-weight: 600;
        }

        body:has(.card) .card h2 {
            display: inline-block;
            margin: 26px 0 8px;
            padding: 10px 20px;
            border-radius: 999px;
            background: #e8f8f2;
            color: #087f75;
            font-size: 1.25rem;
        }

        body:has(.card) .card p:first-of-type {
            margin: 8px 0 20px;
            color: #547b75;
            font-weight: 600;
        }

        body:has(.card) .card p:last-of-type {
            margin: 0 0 26px;
            padding: 22px;
            border: 1px dashed #9bd6c8;
            border-radius: 20px;
            background: #f5fcf9;
            color: #356e69;
            font-size: 1.15rem;
            line-height: 1.8;
            white-space: pre-wrap;
        }

        body:has(.card) .card a {
            display: inline-flex;
            justify-content: center;
            padding: 13px 22px;
            border-radius: 999px;
            background: linear-gradient(105deg, #12a99a, #28c6aa);
            box-shadow: 0 10px 22px rgba(18, 169, 154, .24);
            color: #fff;
            font-weight: 700;
            text-decoration: none;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        body:has(.card) .card a:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 26px rgba(18, 169, 154, .3);
        }

        body:has(.card) .card a:focus-visible {
            outline: 3px solid #d78a1f;
            outline-offset: 4px;
        }

        @media (prefers-reduced-motion: reduce) {
            body:has(.card) .card a {
                transition: none;
            }
        }
    </style>
@endsection    
    