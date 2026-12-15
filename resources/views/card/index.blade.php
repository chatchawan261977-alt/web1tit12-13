@extends('layout.app')

@section('title','สร้างการ์ดอวยพร')

@section('content')
    <h1>สร้างการ์ดอวยพร</h1>
    <form action="{{ route('card.index') }}" method="get">
       <label for="to">ส่งถึง</label>
       <input id="to" type="text" name="to" required>

       <br>

       <label for="from">จาก</label>
       <input id="from" type="text" name="from" required>

       <br>

       <label for="wish">คำอวยพร</label>
       <input id="wish" type="text" name="wish" required>

       <br>

       <button type="submit">สร้างการ์ด</button>
    </form>
  <style>
    html:has(body input[name="to"]) {
      min-height: 100%;
      background:
        radial-gradient(circle at 12% 12%, rgba(255, 255, 255, .75) 0 2px, transparent 3px),
        radial-gradient(circle at 88% 82%, rgba(255, 255, 255, .6) 0 3px, transparent 4px),
        linear-gradient(135deg, #b9f4e7, #e1fbf2 48%, #fff1bd);
      background-size: 34px 34px, 48px 48px, auto;
    }

    body:has(input[name="to"]) {
      position: relative;
      isolation: isolate;
      display: grid;
      grid-template-columns: minmax(0, 1fr);
      gap: 14px;
      box-sizing: border-box;
      width: min(100% - 32px, 520px);
      margin: clamp(28px, 9vh, 88px) auto;
      padding: clamp(26px, 6vw, 48px);
      border: 1px solid rgba(255, 255, 255, .8);
      border-radius: 30px;
      background: rgba(255, 255, 255, .94);
      box-shadow: 0 24px 70px rgba(27, 119, 105, .2);
      color: #174f4c;
      font-family: "Leelawadee UI", Tahoma, sans-serif;
    }

    body:has(input[name="to"]) > * {
      box-sizing: border-box;
    }

    body:has(input[name="to"]) h1 {
      margin: 0 0 8px;
      color: #087f75;
      font-size: clamp(1.7rem, 6vw, 2.25rem);
      line-height: 1.35;
      text-align: center;
    }

    body:has(input[name="to"]) h1::after {
      display: block;
      margin-top: 12px;
      content: "💦  สุขสันต์วันสงกรานต์  🌼";
      color: #d78a1f;
      font-size: 1rem;
      font-weight: 600;
    }

    body:has(input[name="to"]) form {
      display: grid;
      grid-template-columns: minmax(0, 1fr);
      gap: 14px;
      margin: 0;
    }

    body:has(input[name="to"]) br {
      display: none;
    }

    body:has(input[name="to"]) label {
      margin-top: 8px;
      color: #356e69;
      font-size: .98rem;
      font-weight: 700;
    }

    body:has(input[name="to"]) input {
      width: 100%;
      margin-top: -7px;
      padding: 14px 16px;
      border: 1px solid #c5e8df;
      border-radius: 14px;
      outline: none;
      background: #f5fcf9;
      color: #174f4c;
      font: inherit;
      transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }

    body:has(input[name="to"]) input:focus {
      border-color: #19a99a;
      background: #fff;
      box-shadow: 0 0 0 4px rgba(25, 169, 154, .15);
    }

    body:has(input[name="to"]) button {
      margin-top: 8px;
      padding: 14px 20px;
      border: 0;
      border-radius: 999px;
      background: linear-gradient(105deg, #12a99a, #28c6aa);
      box-shadow: 0 10px 22px rgba(18, 169, 154, .24);
      color: #fff;
      cursor: pointer;
      font: inherit;
      font-weight: 700;
      transition: transform .2s ease, box-shadow .2s ease;
    }

    body:has(input[name="to"]) button:hover {
      transform: translateY(-2px);
      box-shadow: 0 14px 26px rgba(18, 169, 154, .3);
    }

    body:has(input[name="to"])::before,
    body:has(input[name="to"])::after {
      position: absolute;
      z-index: -1;
      pointer-events: none;
      font-size: clamp(2.5rem, 8vw, 4rem);
    }

    body:has(input[name="to"])::before {
      top: -30px;
      right: 24px;
      content: "💦";
      transform: rotate(15deg);
    }

    body:has(input[name="to"])::after {
      bottom: 12%;
      left: -28px;
      content: "🌼";
      transform: rotate(-15deg);
    }

    @media (prefers-reduced-motion: reduce) {
      body:has(input[name="to"]) input,
      body:has(input[name="to"]) button {
        transition: none;
      }
    }
  </style>
@endsection

