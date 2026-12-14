@extends('layouts.app')

@section('title', 'สร้างการ์ดอวยพร')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Mali:wght@400;600;700&display=swap');

    .cute-card-container {
        font-family: 'Mali', cursive, sans-serif;
        max-width: 480px;
        margin: 40px auto;
        background: #fff9fb;
        border: 3px dashed #ffb6c1;
        border-radius: 25px;
        padding: 35px 30px;
        box-shadow: 0 10px 25px rgba(255, 182, 193, 0.35);
        position: relative;
    }

    .cute-card-header {
        text-align: center;
        color: #ff6b81;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 25px;
    }

    .cute-form-group {
        margin-bottom: 20px;
    }

    .cute-label {
        display: block;
        color: #7d5a5a;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 16px;
    }

    .cute-input, .cute-textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #ffe4e8;
        border-radius: 15px;
        background-color: #ffffff;
        font-family: 'Mali', cursive, sans-serif;
        font-size: 15px;
        color: #555;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .cute-input:focus, .cute-textarea:focus {
        outline: none;
        border-color: #ff8da1;
        box-shadow: 0 0 8px rgba(255, 141, 161, 0.3);
    }

    .cute-textarea {
        resize: vertical;
        min-height: 100px;
    }

    .cute-btn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(45deg, #ff9a9e 0%, #fecfef 99%, #fecfef 100%);
        border: none;
        border-radius: 50px;
        color: #ffffff;
        font-family: 'Mali', cursive, sans-serif;
        font-size: 18px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 5px 15px rgba(255, 154, 158, 0.4);
        transition: transform 0.2s, box-shadow 0.2s;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
    }

    .cute-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(255, 154, 158, 0.6);
    }

    .cute-btn:active {
        transform: translateY(0);
    }
</style>

<div class="cute-card-container">
    <h1 class="cute-card-header">🎀 สร้างการ์ดอวยพร 🎀</h1>
    
    <form action="{{ route('card.index') }}" method="get">
        <div class="cute-form-group">
            <label for="to" class="cute-label">💌 ส่งถึง</label>
            <input type="text" id="to" name="to" class="cute-input" placeholder="ชื่อคนพิเศษของคุณ..." required>
        </div>

        <div class="cute-form-group">
            <label for="from" class="cute-label">🌷 จาก</label>
            <input type="text" id="from" name="from" class="cute-input" placeholder="ชื่อของคุณ..." required>
        </div>

        <div class="cute-form-group">
            <label for="wish" class="cute-label">✨ คำอวยพร</label>
            <textarea id="wish" name="wish" class="cute-textarea" placeholder="เขียนคำอวยพรน่ารักๆ ที่นี่เลย..." required></textarea>
        </div>

        <button type="submit" class="cute-btn">💖 สร้างการ์ดเลย! 💖</button>
    </form>
</div>
@endsection