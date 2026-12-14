@extends('layouts.app')

@section('title','สร้างการ์ดอวยพร')

@section('content')
    <h1>สร้างการ์ดอวยพร</h1>
    <form action="{{route('card.index')}}"method="get"></form>
       <label for="">ส่งถึง</label>
       <input type="text"name="to"require>

       <br>

       <label for="">จาก</label>
       <input type="text"name="form"require>

       <br>

       <label for="คำอวยพร"></label>
       <input type="text"name="wish"require>

       <br>

       <button type="sumbit">สร้างการ์ด</button>
  </from>
@endsection

