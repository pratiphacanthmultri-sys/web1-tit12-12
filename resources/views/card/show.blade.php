@extends('layouts.app')

@section('title', 'การ์ดถึง' . $to)

@section('content')
    <div class="card">
       <h1>การ์ดอวยพร</h1>

       <h2>ถึง {{ $to }}</h2>

       <p>{{ $wish }} </p>

       <p>จาก  {{ $from }}</p>

       <a href=" {{ route( 'card.index' ) }}">สร้างการ์ดใหม่</a>
    </div>
@endsection

{{-- เพิ่มส่วนตกแต่งธีมวาเลนไทน์ตรงนี้ (ไม่กระทบโค้ดด้านบน) --}}
<style>
    /* นำเข้าฟอนต์ภาษาไทยแนวละมุนจาก Google Fonts */
    @import url('https://fonts.googleapis.com/css2?family=Mali:wght@400;600;700&display=swap');

    /* ตกแต่งพื้นหลังทั้งหน้าจอ */
    body {
        background: linear-gradient(135deg, #ffdde1 0%, #ee9ca7 100%) !important;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Mali', sans-serif !important;
        margin: 0;
        padding: 20px;
    }

    /* ตกแต่งตัวการ์ด (.card) */
    .card {
        background: rgba(255, 255, 255, 0.95);
        max-width: 480px;
        width: 100%;
        padding: 40px 30px;
        border-radius: 24px;
        box-shadow: 0 15px 35px rgba(216, 27, 96, 0.25);
        border: 3px dashed #ff8fa3;
        text-align: center;
        position: relative;
        overflow: hidden;
        animation: floatCard 3s ease-in-out infinite;
    }

    /* ลูกเล่นหัวใจมุมการ์ด */
    .card::before {
        content: '💖';
        font-size: 32px;
        position: absolute;
        top: 15px;
        right: 20px;
        transform: rotate(15deg);
    }

    .card::after {
        content: '💌';
        font-size: 30px;
        position: absolute;
        bottom: 15px;
        left: 20px;
        transform: rotate(-15deg);
    }

    /* หัวข้อหลัก: การ์ดอวยพร */
    .card h1 {
        color: #d81b60;
        font-size: 2rem;
        margin-bottom: 10px;
        font-weight: 700;
        text-shadow: 1px 1px 2px rgba(216, 27, 96, 0.1);
    }

    /* ชื่อผู้รับ: ถึง ... */
    .card h2 {
        color: #ad1457;
        font-size: 1.4rem;
        background: #fff0f3;
        display: inline-block;
        padding: 6px 20px;
        border-radius: 50px;
        margin-bottom: 20px;
        border: 1px solid #ffb3c1;
    }

    /* ข้อความอวยพร (<p> ตัวแรก) */
    .card p:first-of-type {
        color: #4a4a4a;
        font-size: 1.15rem;
        line-height: 1.8;
        background: #fff9fa;
        padding: 20px;
        border-radius: 16px;
        border-left: 4px solid #ff4d6d;
        margin: 15px 0;
        word-wrap: break-word;
    }

    /* ชื่อผู้ส่ง (<p> ตัวสุดท้าย) */
    .card p:last-of-type {
        color: #c9184a;
        font-weight: 600;
        font-size: 1.1rem;
        text-align: right;
        margin-top: 20px;
        margin-bottom: 30px;
        padding-right: 10px;
    }

    /* ปุ่มสร้างการ์ดใหม่ */
    .card a {
        display: inline-block;
        background: linear-gradient(45deg, #ff4d6d, #ff758f);
        color: #ffffff !important;
        text-decoration: none;
        padding: 12px 28px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
        box-shadow: 0 5px 15px rgba(255, 77, 109, 0.4);
        transition: all 0.3s ease;
    }

    .card a:hover {
        transform: translateY(-3px) scale(1.03);
        box-shadow: 0 8px 20px rgba(255, 77, 109, 0.6);
        background: linear-gradient(45deg, #e01e37, #ff4d6d);
    }

    /* แอนิเมชันให้การ์ดขยับลอยเบาๆ */
    @keyframes floatCard {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-6px); }
    }
</style>
