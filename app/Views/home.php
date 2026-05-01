{% extends 'layout' %}

{% block title %}{{ $title }}{% endblock %}

{% block styles %}
<style>
    body {
        background-image: 
            radial-gradient(at 0% 0%, rgba(56, 189, 248, 0.15) 0px, transparent 50%),
            radial-gradient(at 100% 100%, rgba(30, 60, 114, 0.2) 0px, transparent 50%);
        overflow-x: hidden;
    }

    .hero-container {
        position: relative;
        z-index: 1;
        max-width: 900px;
        width: 100%;
        text-align: center;
        padding: 80px 40px;
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 40px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        animation: fadeInScale 1s ease-out;
        margin: 40px auto;
    }

    @keyframes fadeInScale {
        0% { opacity: 0; transform: scale(0.95); }
        100% { opacity: 1; transform: scale(1); }
    }

    .badge-framework {
        display: inline-block;
        padding: 8px 20px;
        background: rgba(56, 189, 248, 0.1);
        border: 1px solid rgba(56, 189, 248, 0.2);
        border-radius: 100px;
        color: #38bdf8;
        font-size: 0.9rem;
        font-weight: 500;
        margin-bottom: 25px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    h1 {
        font-size: 3.5rem;
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 20px;
        background: linear-gradient(to bottom right, #fff 30%, #94a3b8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .lead-text {
        font-size: 1.25rem;
        color: #94a3b8;
        max-width: 600px;
        margin: 0 auto 40px;
        line-height: 1.6;
    }

    .btn-premium {
        padding: 14px 35px;
        border-radius: 16px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-primary-premium {
        background-color: #fff;
        color: #0f172a;
    }

    .btn-primary-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(255, 255, 255, 0.1);
    }
</style>
{% endblock %}

{% block content %}
<div class="hero-container">
    <div class="badge-framework">Yurni MVC Framework v1.0</div>
    <h1>{{ $message }}</h1>
    <p class="lead-text">إطار عمل PHP خفيف، سريع، ومصمم للأصالة. ابدأ رحلة بناء مشروعك القادم بذكاء وبساطة مطلقة.</p>
    
    <div class="action-group d-flex justify-content-center gap-3">
        <a href="#" class="btn-premium btn-primary-premium">ابدأ مشروعك الآن</a>
        <a href="#" class="btn-premium btn-outline-light border border-white border-opacity-10 rounded-4 text-white text-decoration-none">اكتشف المزيد</a>
    </div>

</div>
{% endblock %}


