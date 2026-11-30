<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#065f46">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <title>Medicare System</title>
    <!-- مكتبة الربط السحابي Supabase -->
    <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
    <!-- مكتبة المكالمات الصوتية المباشرة PeerJS -->
    <script src="https://unpkg.com/peerjs@1.5.4/dist/peerjs.min.js"></script>
    <!-- مكتبة ZXing لقراءة جميع أنواع الباركود والـ DataMatrix المربع للأدوية -->
    <script src="https://unpkg.com/@zxing/library@0.21.3/umd/index.min.js"></script>
    <style>
        :root {
            --primary: #065f46;
            --primary-light: #10b981;
            --primary-dark: #022c22;
            --accent: #0ea5e9;
            --bg-main: #f0f4f8;
            --surface: #ffffff;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --shadow-soft: 0 10px 25px -5px rgba(15, 23, 42, 0.06), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; -webkit-tap-highlight-color: transparent; }
        body { background: linear-gradient(135deg, #f0fdf4 0%, #f1f5f9 50%, #e0f2fe 100%); color: var(--text-dark); display: flex; flex-direction: column; min-height: 100vh; overflow-x: hidden; }
        
        header { background: linear-gradient(135deg, #022c22 0%, #065f46 55%, #047857 100%); color: white; padding: 14px 16px; box-shadow: 0 6px 20px rgba(2, 44, 34, 0.2); border-bottom: 2px solid rgba(110, 231, 183, 0.3); }
        .header-container { max-width: 1220px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        .logo-area { display: flex; align-items: center; gap: 10px; }
        .logo-img { width: 46px; height: 46px; border-radius: 50%; object-fit: cover; border: 2px solid #6ee7b7; background: white; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .logo-icon-default { background: linear-gradient(135deg, #10b981, #059669); width: 46px; height: 46px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 22px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4); }
        .clock-box { background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: bold; border: 1px solid rgba(255,255,255,0.22); text-align: center; }
        .user-info { background: rgba(2, 44, 34, 0.65); backdrop-filter: blur(8px); padding: 6px 14px; border-radius: 20px; display: flex; align-items: center; gap: 8px; font-size: 13px; border: 1px solid rgba(110, 231, 183, 0.25); }
        .badge { background: linear-gradient(135deg, #a7f3d0, #6ee7b7); color: #064e3b; padding: 3px 10px; border-radius: 14px; font-weight: bold; font-size: 12px; white-space: nowrap; }
        
        main { max-width: 1140px; width: 96%; margin: 18px auto; flex-grow: 1; }
        .card { background: rgba(255, 255, 255, 0.97); padding: 20px; border-radius: 16px; box-shadow: var(--shadow-soft); border: 1px solid rgba(226, 232, 240, 0.9); margin-bottom: 20px; }
        h2 { margin-bottom: 16px; color: var(--primary-dark); font-size: 18px; border-bottom: 2px solid #d1fae5; padding-bottom: 10px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px; color: #334155; }
        input, select, textarea { width: 100%; padding: 12px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 16px; outline: none; background: #f8fafc; transition: border-color 0.2s ease; }
        input:focus, select:focus, textarea:focus { border-color: #10b981; background: #ffffff; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15); }
        .phone-input, .id-input { dir: ltr; text-align: right; unicode-bidi: plaintext; }
        
        .btn { background: linear-gradient(135deg, #059669, #047857); color: white; border: none; padding: 12px 20px; border-radius: 10px; font-weight: bold; cursor: pointer; font-size: 15px; display: inline-flex; align-items: center; justify-content: center; gap: 6px; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25); transition: transform 0.15s ease; touch-action: manipulation; }
        .btn:active { transform: scale(0.98); }
        .btn-blue { background: linear-gradient(135deg, #2563eb, #1d4ed8); color: white; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25); }
        .btn-orange { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; border: none; padding: 8px 12px; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: bold; }
        .btn-red { background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; padding: 8px 12px; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: bold; }
        
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 14px; }
        .grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; }
        .grid-4 { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; }
        
        .nav-bar { display: flex; gap: 8px; background: rgba(255, 255, 255, 0.95); padding: 10px; border-radius: 14px; box-shadow: var(--shadow-soft); margin-bottom: 18px; overflow-x: auto; -webkit-overflow-scrolling: touch; border: 1px solid #e2e8f0; }
        .nav-btn { background: #f1f5f9; border: none; padding: 11px 16px; border-radius: 10px; font-weight: bold; color: #475569; cursor: pointer; white-space: nowrap; position: relative; font-size: 14px; flex-shrink: 0; }
        .nav-btn.active { background: linear-gradient(135deg, #059669, #047857); color: white; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3); }
        .nav-badge { background-color: #ef4444; color: white; font-size: 11px; font-weight: bold; padding: 2px 7px; border-radius: 10px; margin-right: 5px; display: inline-block; }
        .queue-badge { background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; font-size: 12px; font-weight: bold; padding: 4px 10px; border-radius: 8px; margin-left: 6px; }
        
        .stat-card { background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%); padding: 14px; border-radius: 14px; border: 1px solid #e2e8f0; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.03); }
        .stat-number { font-size: 21px; font-weight: bold; margin-top: 6px; color: #059669; }
        
        .table-responsive { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; border-radius: 10px; border: 1px solid #e2e8f0; margin-top: 12px; }
        table { width: 100%; border-collapse: collapse; min-width: 600px; }
        th, td { padding: 12px 10px; text-align: right; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { background: #f1f5f9; color: #334155; font-weight: 700; white-space: nowrap; }
        
        .hidden { display: none !important; }
        .login-box { max-width: 420px; margin: 30px auto; border-top: 5px solid #059669; }
        .med-box { background: #f8fafc; padding: 14px; border-radius: 12px; border: 1px solid #e2e8f0; }
        .search-container { position: relative; margin-bottom: 14px; }
        .med-item { display: flex; align-items: center; justify-content: space-between; gap: 8px; background: white; padding: 12px 14px; border-radius: 10px; border: 1px solid #cbd5e1; cursor: pointer; user-select: none; font-size: 15px; font-weight: bold; }
        .med-item.out-of-stock { background: #fef2f2; border-color: #fca5a5; opacity: 0.7; }
        .med-item input[type="checkbox"] { width: 22px; height: 22px; cursor: pointer; flex-shrink: 0; }
        .med-qty-select { width: 68px; padding: 6px; border-radius: 6px; border: 1px solid #10b981; font-weight: bold; font-size: 15px; background: #ecfdf5; color: #047857; text-align: center; }
        .pharmacy-card { background: #ffffff; border: 2px solid #0284c7; padding: 16px; border-radius: 14px; margin-bottom: 14px; box-shadow: var(--shadow-soft); }
        .notes-text { background: #f0f9ff; color: #0369a1; padding: 12px; border-radius: 8px; border-right: 4px solid #0284c7; font-size: 15px; font-weight: bold; margin-top: 10px; }

        @keyframes laserScan {
            0% { top: 8%; }
            100% { top: 88%; }
        }

        /* زر ونافذة التواصل متجاوبة للجوال */
        #wa-float-btn {
            display: none;
            position: fixed;
            bottom: 20px;
            left: 20px;
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            color: white;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(18, 140, 126, 0.45);
            z-index: 9999;
            border: 2px solid rgba(255,255,255,0.85);
        }

        #wa-modal {
            display: none;
            position: fixed;
            bottom: 88px;
            left: 16px;
            width: 380px;
            max-width: calc(100vw - 32px);
            height: 520px;
            max-height: 78vh;
            background: #efeae2;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            z-index: 9999;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        @keyframes pulseRing {
            0% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7); }
            70% { box-shadow: 0 0 0 14px rgba(37, 211, 102, 0); }
            100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
        }
        .ringing-pulse { animation: pulseRing 1.4s infinite; }

        /* تحسينات شاشة الجوال الصغيرة */
        @media (max-width: 640px) {
            .header-container { justify-content: center; text-align: center; }
            .logo-area { width: 100%; justify-content: center; }
            .clock-box, .user-info { font-size: 12px; padding: 6px 12px; }
            .card { padding: 15px; border-radius: 14px; }
            h2 { font-size: 16px; }
            .span-full-mobile { grid-column: span 1 !important; }
            .pharmacy-card-header { flex-direction: column; align-items: flex-start !important; gap: 10px; }
            .pharmacy-card-header button { width: 100% !important; }
            #wa-modal { bottom: 10px; left: 10px; right: 10px; width: auto; max-width: none; height: 82vh; }
        }

        @media print {
            header, .nav-bar, .btn, .no-print, .btn-red, .btn-blue, .btn-orange, #wa-float-btn, #wa-modal { display: none !important; }
            body { background: white; }
            .card { box-shadow: none; border: none; }
            .table-responsive { overflow: visible; border: none; }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header>
        <div class="header-container">
            <div class="logo-area">
                <div id="logoContainer">
                    <div class="logo-icon-default">🏥</div>
                </div>
                <div>
                    <h1 id="hospitalNameDisplay" style="font-size:20px; font-weight:800; letter-spacing:0.3px;">Medicare</h1>
                    <p style="font-size:11px; color:#a7f3d0;">Real-time Cloud Healthcare System</p>
                </div>
            </div>

            <div class="clock-box">
                <div id="liveDate" style="color: #6ee7b7; font-size: 11px; margin-bottom: 2px;">--</div>
                <div id="liveTime" style="font-size: 14px;">--:--:--</div>
            </div>
            
            <div id="userInfo" class="user-info hidden">
                <span id="userBadge" class="badge">مدير</span>
                <span id="userName" style="font-weight:bold;">المدير العام</span>
                <button onclick="logout()" style="background:rgba(239,68,68,0.25); border:1px solid rgba(252,165,165,0.4); padding:5px 10px; border-radius:12px; color:#fecaca; cursor:pointer; font-size:12px; font-weight:bold;">خروج 🚪</button>
            </div>
        </div>
    </header>

    <main>
        <!-- SCREEN 1: LOGIN -->
        <div id="screen-login" class="card login-box">
            <div style="text-align:center; margin-bottom:20px;">
                <div style="font-size:42px; margin-bottom:8px;">🔐</div>
                <h2 style="justify-content:center; border:none;">تسجيل دخول النظام الطبي</h2>
                <p style="font-size:13px; color:#64748b;">ادخل الحساب المعتمد لمتابعة العمل والتواصل الفوري</p>
            </div>

            <div id="loginError" style="display:none; background:#fee2e2; color:#dc2626; padding:12px; border-radius:10px; font-size:13px; text-align:center; margin-bottom:15px; font-weight:bold;">
                اسم المستخدم أو كلمة المرور غير صحيحة!
            </div>

            <form onsubmit="handleLogin(event)">
                <div class="form-group">
                    <label>اسم المستخدم</label>
                    <input type="text" id="loginEmail" placeholder="أدخل اسم المستخدم" required autocomplete="username">
                </div>
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" id="loginPassword" placeholder="أدخل كلمة المرور" required autocomplete="current-password">
                </div>
                <button type="submit" id="loginBtn" class="btn" style="width:100%; font-size:16px;">دخول للنظام 🚀</button>
            </form>
        </div>

        <!-- Navigation Bar -->
        <div id="appNav" class="nav-bar hidden">
            <button id="nav-reception" onclick="switchTab('reception')" class="nav-btn active">🎫 1. الاستقبال <span id="badge-reception" class="nav-badge hidden">0</span></button>
            <button id="nav-doctor" onclick="switchTab('doctor')" class="nav-btn">🩺 2. عيادة الطبيب <span id="badge-doctor" class="nav-badge hidden">0</span></button>
            <button id="nav-accountant" onclick="switchTab('accountant')" class="nav-btn">💳 3. المحاسبة <span id="badge-accountant" class="nav-badge hidden">0</span></button>
            <button id="nav-pharmacy" onclick="switchTab('pharmacy')" class="nav-btn">💊 4. الصيدلية والمخزن <span id="badge-pharmacy" class="nav-badge hidden">0</span></button>
            <button id="nav-admin" onclick="switchTab('admin')" class="nav-btn">📊 5. المدير والتقارير</button>
        </div>

        <!-- SCREEN 2: RECEPTION -->
        <div id="screen-reception" class="card hidden">
            <h2>🎫 حجز تذكرة دخول جديدة</h2>
            <form onsubmit="addPatientTicket(event)" class="grid-3" style="margin-bottom: 22px;">
                <div class="form-group">
                    <label>اسم المريض رباعي</label>
                    <input type="text" id="patientName" required placeholder="مثال: عاصم مصبح">
                </div>
                <div class="form-group">
                    <label>رقم الهوية</label>
                    <input type="text" inputmode="numeric" id="patientID" class="id-input" required placeholder="مثال: 401234567">
                </div>
                <div class="form-group">
                    <label>رقم الجوال</label>
                    <input type="tel" id="patientPhone" class="phone-input" required placeholder="0599000000">
                </div>
                <div class="form-group">
                    <label>القسم المطلوب</label>
                    <select id="patientDept" required></select>
                </div>
                <div class="span-full-mobile" style="grid-column: span 2; display: flex; align-items: flex-end;">
                    <button type="submit" class="btn" style="width:100%;">إصدار تذكرة وتحديد رقم الدور</button>
                </div>
            </form>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; flex-wrap:wrap; gap:10px; border-top: 2px solid #ecfdf5; padding-top: 15px;">
                <h2 style="border:none; margin:0; padding:0;">📋 مرضى اليوم المسجلين بالانتظار</h2>
                <div class="no-print" style="display:flex; gap:8px; flex-wrap:wrap;">
                    <button onclick="exportReceptionToExcel()" class="btn" style="background:#15803d; padding:8px 12px; font-size:13px;">📥 تصدير Excel</button>
                    <button onclick="window.print()" class="btn btn-blue" style="padding:8px 12px; font-size:13px;">🖨️ طباعة</button>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>رقم الدور</th>
                            <th>اسم المريض</th>
                            <th>رقم الهوية</th>
                            <th>رقم الجوال</th>
                            <th>القسم</th>
                            <th>الحالة</th>
                            <th class="no-print">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody id="receptionPatientsTable"></tbody>
                </table>
            </div>
        </div>

        <!-- SCREEN 3: DOCTOR -->
        <div id="screen-doctor" class="card hidden">
            <h2>🩺 معاينة المريض - <span id="doctorDeptTitle" style="color:#059669;">جميع الأقسام</span></h2>
            <div class="grid-2">
                <div class="form-group">
                    <label>اختر المريض (حسب أولوية الدور):</label>
                    <select id="docPatientSelect" onchange="handlePatientSelectionChange()">
                        <option value="">-- لا يوجد مرضى بالانتظار --</option>
                    </select>
                </div>
                <div class="med-box" style="text-align:center;">
                    <p style="font-size:12px; color:#64748b;">تنبيه الصوت 🔔:</p>
                    <p style="font-weight:bold; color:#059669; font-size:13px;">نغمة تنبيه هادئة</p>
                    <button type="button" onclick="playNotificationSound()" style="margin-top:6px; background:#e0f2fe; border:1px solid #0284c7; color:#0369a1; padding:5px 12px; border-radius:6px; font-size:12px; font-weight:bold; cursor:pointer;">🔊 تجربة النغمة</button>
                </div>
            </div>

            <div class="form-group" style="margin-top:12px;">
                <label style="font-size:15px; color:#0f172a;">التشخيص / الملاحظات الطبية:</label>
                <textarea id="docNotes" rows="3" placeholder="اكتب التشخيص والتفاصيل والتعليمات هنا..." style="font-size:16px; font-weight:bold;"></textarea>
            </div>

            <div id="dentalServicesBox" class="med-box hidden" style="margin-bottom:15px; border-color:#0284c7; background:#f0f9ff;">
                <h3 style="color:#0369a1; font-size:15px; margin-bottom:10px;">🦷 إجراءات وخدمات قسم الأسنان:</h3>
                <div id="dentalServicesList" class="grid-3"></div>
                
                <div class="grid-2" style="margin-top:10px; background:white; padding:10px; border-radius:8px; border:1px solid #bae6fd;">
                    <div>
                        <label style="font-size:13px; color:#0369a1;">إضافة إجراء يدوي جديد:</label>
                        <input type="text" id="customDentalServiceName" placeholder="مثال: تقويم أسنان، خلع..." onkeydown="handleEnterCalculate(event)">
                    </div>
                    <div>
                        <label style="font-size:13px; color:#0369a1;">السعر (₪):</label>
                        <input type="number" inputmode="decimal" id="customDentalServicePrice" placeholder="مثال: 10" onkeydown="handleEnterCalculate(event)" oninput="calculateLiveDoctorTotal()">
                    </div>
                </div>
            </div>

            <div class="search-container">
                <label style="color:#059669; font-weight:bold; font-size:15px;">🔍 بحث فوري عن الأدوية:</label>
                <input type="text" id="medSearchInput" oninput="filterDoctorMeds()" placeholder="أدخل اسم الدواء للبحث..." style="border: 2px solid #10b981; font-weight:bold;">
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; flex-wrap:wrap; gap:8px;">
                <label style="font-size:15px; margin:0;">اختر الأدوية والكمية المطلوبة:</label>
                <button type="button" onclick="selectAllMeds()" style="background:#e2e8f0; border:none; padding:7px 12px; border-radius:6px; font-size:13px; font-weight:bold; cursor:pointer;">تحديد الكل المتاح</button>
            </div>

            <div id="doctorMedList" class="grid-3 med-box" style="margin: 5px 0 15px 0; max-height:250px; overflow-y:auto;"></div>

            <div class="med-box" style="background:#ecfdf5; border-color:#10b981; margin-bottom:15px; text-align:center;">
                <span style="font-size:15px; font-weight:bold; color:#047857;">الإجمالي المحسوب حالياً: </span>
                <span id="calculatedDoctorTotalDisplay" style="font-size:22px; font-weight:bold; color:#059669; margin-right:6px;">0 ₪</span>
            </div>

            <button onclick="sendToAccountant()" class="btn btn-blue" style="width:100%; font-size:16px;">إرسال الإجراء والوصفة للمحاسب والصيدلية 🚀</button>
        </div>

        <!-- SCREEN 4: ACCOUNTANT -->
        <div id="screen-accountant" class="card hidden">
            <h2>💳 الصندوق واستلام الدفعات وإجمالي وسائل الدفع</h2>

            <div class="grid-4" style="margin-bottom:18px;">
                <div class="stat-card" style="border-right: 4px solid #059669;">
                    <span style="font-size:12px; color:#64748b;">📱 جوال بي</span>
                    <div id="accStatJawwalPay" class="stat-number" style="color:#059669;">0 ₪</div>
                </div>
                <div class="stat-card" style="border-right: 4px solid #2563eb;">
                    <span style="font-size:12px; color:#64748b;">🏦 بنك فلسطين</span>
                    <div id="accStatBank" class="stat-number" style="color:#2563eb;">0 ₪</div>
                </div>
                <div class="stat-card" style="border-right: 4px solid #7c3aed;">
                    <span style="font-size:12px; color:#64748b;">👛 محفظة إلكترونية</span>
                    <div id="accStatWallet" class="stat-number" style="color:#7c3aed;">0 ₪</div>
                </div>
                <div class="stat-card" style="border-right: 4px solid #d97706;">
                    <span style="font-size:12px; color:#64748b;">💵 دفع نقدي (كاش)</span>
                    <div id="accStatCash" class="stat-number" style="color:#d97706;">0 ₪</div>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label>اختر المريض للدفع:</label>
                    <select id="accSelect" onchange="calculateBill()">
                        <option value="">-- اختر مريض --</option>
                    </select>
                </div>
                <div class="med-box" style="background:#ecfdf5; text-align:center;">
                    <p style="font-size:13px; color:#047857;">المبلغ المطلوب (₪):</p>
                    <input type="number" inputmode="decimal" id="totalBillAmountInput" style="font-size:22px; font-weight:bold; color:#059669; text-align:center; border:2px solid #10b981; width:75%; margin-top:5px;" value="0">
                </div>
            </div>

            <div class="form-group" style="margin-top:12px;">
                <label>وسيلة الدفع</label>
                <select id="payMethod">
                    <option value="جوال بي (Jawwal Pay)">جوال بي (Jawwal Pay)</option>
                    <option value="تطبيق بنك فلسطين">تطبيق بنك فلسطين</option>
                    <option value="محفظة إلكترونية">محفظة إلكترونية</option>
                    <option value="نقداً">دفع نقدي</option>
                </select>
            </div>

            <div style="display:flex; gap:10px; margin-top:12px; flex-wrap:wrap;">
                <button onclick="processPayment()" class="btn" style="flex:2; min-width:220px; font-size:16px;">تأكيد الدفع وتحويل للصيدلية 🚀</button>
                <button onclick="exportMonthlyPaymentsToExcel()" class="btn" style="background:#15803d; flex:1; min-width:150px;">📥 ملخص Excel</button>
                <button onclick="window.print()" class="btn btn-blue" style="flex:1; min-width:130px;">🖨️ طباعة / PDF</button>
            </div>
        </div>

        <!-- SCREEN 5: PHARMACY & INVENTORY -->
        <div id="screen-pharmacy" class="card hidden">
            <h2>💊 تسليم الأدوية والوصفات حسب ترتيب الوصول</h2>
            <div id="pharmacyList">
                <p style="text-align:center; color:#94a3b8; padding:20px;">لا توجد وصفات بانتظار الصرف</p>
            </div>

            <hr style="margin:22px 0; border:0; border-top:1px dashed #cbd5e1;">

            <h2>📦 إدارة مخزن الأدوية وماسح الباركود (جوال / لابتوب)</h2>

            <!-- زر تشغيل الماسح الضوئي الحي المخصص للجوال والكمبيوتر -->
            <div class="no-print" style="margin-bottom:14px; display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                <button type="button" id="toggle-scanner-btn" onclick="toggleZXingScanner()" class="btn btn-blue" style="width:100%; max-width:360px; font-size:15px;">
                    📷 فتح الكاميرا لمسح الباركود (جوال / آيفون / لابتوب)
                </button>
                <input type="file" id="native-mobile-camera-input" accept="image/*" capture="environment" style="display:none;" onchange="handleNativeMobilePhoto(this)">
                <span id="scanner-status-msg" style="font-size:14px; font-weight:bold; color:#059669; width:100%;"></span>
            </div>

            <!-- صندوق الماسح الضوئي المتجاوب للجوال -->
            <div id="barcode-scanner-box" class="no-print" style="display:none; background:#090d16; padding:14px; border-radius:16px; margin-bottom:18px; text-align:center; border:2px solid #10b981; box-shadow:0 10px 30px rgba(0,0,0,0.4);">
                <div style="color:#6ee7b7; font-size:13px; font-weight:bold; margin-bottom:10px;">
                    ⚡ وجّه الكاميرا نحو باركود الدواء (مربع DataMatrix أو خطوط) وسيتم المسح تلقائياً
                </div>
                
                <div style="position:relative; display:inline-block; width:100%; max-width:420px; border-radius:12px; overflow:hidden; border:3px solid #10b981; background:#000;">
                    <video id="zxing-video" autoplay playsinline webkit-playsinline muted style="width:100%; max-height:320px; object-fit:cover; display:block; background:#000;"></video>
                    <div style="position:absolute; top:20%; left:10%; right:10%; bottom:20%; border:2px dashed rgba(255,255,255,0.85); border-radius:10px; pointer-events:none;">
                        <div style="position:absolute; left:0; right:0; height:3px; background:#ef4444; box-shadow:0 0 12px #ef4444, 0 0 20px #ef4444; animation:laserScan 1s infinite alternate ease-in-out;"></div>
                    </div>
                </div>
                <div style="margin-top:12px; display:flex; justify-content:center; gap:10px;">
                    <button type="button" onclick="switchCameraFacing()" class="btn" style="padding:8px 16px; font-size:13px;">🔄 تبديل الكاميرا</button>
                    <button type="button" onclick="stopAllCameras()" class="btn-red" style="padding:8px 18px; font-size:13px;">إيقاف الكاميرا ✖</button>
                </div>
            </div>

            <form onsubmit="addNewInventoryMed(event)" class="grid-3" style="background:#f8fafc; padding:14px; border-radius:10px; border:1px solid #e2e8f0; margin-bottom:15px;">
                <div class="form-group">
                    <label>اسم الدواء (يظهر تلقائياً عند المسح)</label>
                    <input type="text" id="newInventoryMedName" onchange="lookupBarcodeOnManualInput(this.value)" placeholder="امسح الباركود أو اكتب اسم الدواء..." required>
                </div>
                <div class="form-group">
                    <label>الكمية المضافة للمخزن</label>
                    <input type="number" inputmode="numeric" min="1" id="newInventoryMedQty" placeholder="الكمية..." required>
                </div>
                <div class="form-group">
                    <label>سعر العلبة (شيكل ₪)</label>
                    <input type="number" inputmode="decimal" min="1" id="newInventoryMedPrice" placeholder="السعر..." required>
                </div>
                <div class="span-full-mobile" style="grid-column: span 3;">
                    <button type="submit" id="addMedSubmitBtn" class="btn" style="width:100%;">حفظ الدواء والكمية في المخزن ✅</button>
                </div>
            </form>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:18px; margin-bottom:10px; flex-wrap:wrap; gap:8px;">
                <h3 style="font-size:15px; color:#475569;">جدول حالة المخزن والاستهلاك:</h3>
                <div class="no-print" style="display:flex; gap:8px;">
                    <button onclick="exportInventoryToExcel()" class="btn" style="background:#15803d; padding:8px 12px; font-size:13px;">📥 تصدير Excel</button>
                    <button onclick="window.print()" class="btn btn-blue" style="padding:8px 12px; font-size:13px;">🖨️ طباعة / PDF</button>
                </div>
            </div>

            <div class="table-responsive">
                <table id="inventoryPrintTable">
                    <thead>
                        <tr>
                            <th>اسم الدواء</th>
                            <th>السعر</th>
                            <th>المتبقي</th>
                            <th>مصروف اليوم</th>
                            <th>الإجمالي</th>
                            <th class="no-print">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody id="inventoryTable"></tbody>
                </table>
            </div>
        </div>

        <!-- SCREEN 6: ADMIN & REPORTS -->
        <div id="screen-admin" class="hidden">
            <div class="card no-print" style="border: 2px solid #10b981; background: #f0fdf4;">
                <h2>⚙️ إعدادات المستشفى / العيادة</h2>
                <div class="grid-2">
                    <form onsubmit="updateHospitalName(event)">
                        <div class="form-group">
                            <label>اسم المستشفى / العيادة:</label>
                            <input type="text" id="hospitalNameInput" placeholder="أدخل اسم العيادة أو المستشفى" required>
                        </div>
                        <button type="submit" class="btn" style="width:100%;">تحديث وحفظ الاسم 💾</button>
                    </form>

                    <div>
                        <div class="form-group">
                            <label>رفع صورة الشعار (Logo):</label>
                            <input type="file" id="logoFileInput" accept="image/*" onchange="uploadLogoFile(event)">
                        </div>
                        <button onclick="removeStoredLogo()" class="btn-red" style="width:100%; padding:10px; font-size:14px;">🗑️ حذف الشعار المحفوظ</button>
                    </div>
                </div>
            </div>

            <div class="grid-4" style="margin-bottom:18px;">
                <div class="stat-card">
                    <span style="font-size:12px; color:#64748b;">إجمالي الحالات</span>
                    <div id="statPatients" class="stat-number">0</div>
                </div>
                <div class="stat-card">
                    <span style="font-size:12px; color:#64748b;">إجمالي الإيرادات</span>
                    <div id="statIncome" class="stat-number">0 ₪</div>
                </div>
                <div class="stat-card">
                    <span style="font-size:12px; color:#64748b;">المصاريف</span>
                    <input type="number" inputmode="decimal" id="dailyExpensesInput" oninput="renderAdmin()" value="0" style="text-align:center; font-size:18px; font-weight:bold; color:#ef4444; border:1px solid #cbd5e1; border-radius:6px; margin-top:5px; width:90%; padding:6px;">
                </div>
                <div class="stat-card">
                    <span style="font-size:12px; color:#64748b;">صافي الأرباح</span>
                    <div id="statProfit" class="stat-number" style="color:#2563eb;">0 ₪</div>
                </div>
            </div>

            <div class="card">
                <h2>💰 توزيع الإيرادات حسب وسيلة الدفع</h2>
                <div class="grid-4">
                    <div class="stat-card" style="background:#f0fdf4;">
                        <span style="font-size:12px; color:#047857; font-weight:bold;">📱 جوال بي</span>
                        <div id="adminStatJawwalPay" class="stat-number" style="color:#059669;">0 ₪</div>
                    </div>
                    <div class="stat-card" style="background:#eff6ff;">
                        <span style="font-size:12px; color:#1e40af; font-weight:bold;">🏦 بنك فلسطين</span>
                        <div id="adminStatBank" class="stat-number" style="color:#2563eb;">0 ₪</div>
                    </div>
                    <div class="stat-card" style="background:#f5f3ff;">
                        <span style="font-size:12px; color:#5b21b6; font-weight:bold;">👛 محفظة إلكترونية</span>
                        <div id="adminStatWallet" class="stat-number" style="color:#7c3aed;">0 ₪</div>
                    </div>
                    <div class="stat-card" style="background:#fffbeb;">
                        <span style="font-size:12px; color:#92400e; font-weight:bold;">💵 نقداً (كاش)</span>
                        <div id="adminStatCash" class="stat-number" style="color:#d97706;">0 ₪</div>
                    </div>
                </div>
            </div>

            <div class="card no-print">
                <h2>🏥 إضافة قسم طبي جديد بالنظام</h2>
                <form onsubmit="addNewDepartment(event)" class="grid-2">
                    <div class="form-group">
                        <label>اسم القسم الجديد</label>
                        <input type="text" id="newDeptName" placeholder="مثال: ولادة، عيون، عظام..." required>
                    </div>
                    <div style="display:flex; align-items:flex-end;">
                        <button type="submit" class="btn" style="width:100%; margin-bottom:14px;">إضافة القسم فوراً</button>
                    </div>
                </form>
                <h3 style="font-size:14px; color:#475569; margin-top:8px;">الأقسام المضافة حالياً:</h3>
                <div id="departmentsList" style="display:flex; gap:8px; flex-wrap:wrap; margin-top:8px;"></div>
            </div>

            <div class="card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-wrap:wrap; gap:8px;">
                    <h2 style="border:none; margin:0; padding:0;">🩺 إحصائيات الأطباء</h2>
                    <div class="no-print" style="display:flex; gap:8px;">
                        <button onclick="exportDoctorsToExcel()" class="btn" style="background:#15803d; padding:8px 12px; font-size:13px;">📥 تصدير Excel</button>
                        <button onclick="window.print()" class="btn btn-blue" style="padding:8px 12px; font-size:13px;">🖨️ طباعة</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>اسم الطبيب</th>
                                <th>عدد الحالات</th>
                                <th>إجمالي المبيعات</th>
                            </tr>
                        </thead>
                        <tbody id="doctorsStatsTable"></tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-wrap:wrap; gap:8px;">
                    <h2 style="border:none; margin:0; padding:0;">📊 السجل المالي والعمليات</h2>
                    <div class="no-print" style="display:flex; gap:8px; flex-wrap:wrap;">
                        <button onclick="exportAllOperationsToExcel()" class="btn" style="background:#15803d; padding:8px 12px; font-size:13px;">📥 تصدير Excel</button>
                        <button onclick="window.print()" class="btn btn-blue" style="padding:8px 12px; font-size:13px;">🖨️ طباعة</button>
                        <button onclick="clearAllDataPermanently()" class="btn btn-red" style="padding:8px 12px; font-size:13px;">🗑️ تفريغ البيانات</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>التاريخ</th>
                                <th>الدور</th>
                                <th>المريض</th>
                                <th>القسم</th>
                                <th>الطبيب</th>
                                <th>الدفع</th>
                                <th>المبلغ</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>
                        <tbody id="adminReportTable"></tbody>
                    </table>
                </div>
            </div>

            <div class="card no-print">
                <h2>👤 إدارة حسابات الموظفين والأطباء</h2>
                <form onsubmit="addUserByAdmin(event)" class="grid-3">
                    <div class="form-group">
                        <label>اسم المستخدم</label>
                        <input type="text" id="newUsername" placeholder="مثال: dr_ahmed" required>
                    </div>
                    <div class="form-group">
                        <label>كلمة المرور</label>
                        <input type="password" id="newUserPassword" placeholder="كلمة السر" required>
                    </div>
                    <div class="form-group">
                        <label>الصلاحية / التخصص</label>
                        <select id="newUserRole"></select>
                    </div>
                    <div class="span-full-mobile" style="grid-column: span 3;">
                        <button type="submit" id="createUserBtn" class="btn btn-blue" style="width:100%;">إنشاء وتخزين الحساب سحابياً ☁️</button>
                    </div>
                </form>

                <h3 style="margin-top:18px; font-size:15px; color:#475569;">الحسابات المفعلة:</h3>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>اسم المستخدم</th>
                                <th>الصلاحية / القسم</th>
                                <th>كلمة المرور</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="usersTable"></tbody>
                    </table>
                </div>
            </div>
        </div>

    </main>

    <!-- زر الواتساب العائم للموظفين -->
    <div id="wa-float-btn" onclick="toggleWhatsAppModal()" title="تواصل ومكالمات الموظفين المباشرة">
        💬
        <span id="wa-unread-badge" style="display:none; position:absolute; top:-4px; right:-4px; background:#ef4444; color:white; font-size:12px; font-weight:bold; min-width:22px; height:22px; border-radius:50%; align-items:center; justify-content:center; padding:0 5px; border:2px solid white; box-shadow:0 2px 6px rgba(0,0,0,0.3);">0</span>
    </div>

    <!-- نافذة المحادثة والمكالمات الصوتية المباشرة -->
    <div id="wa-modal">
        <div style="background:linear-gradient(135deg, #022c22 0%, #075E54 100%); color:white; padding:12px 14px; display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:10px;">
                <div style="width:36px; height:36px; border-radius:50%; background:rgba(37, 211, 102, 0.25); border:1px solid #6ee7b7; display:flex; align-items:center; justify-content:center; font-size:17px;">🏥</div>
                <div>
                    <div style="font-weight:bold; font-size:14px;">تواصل العيادة المباشر</div>
                    <div id="wa-call-status" style="font-size:11px; color:#6ee7b7;">● جاهز للمراسلة والمكالمات</div>
                </div>
            </div>
            <div style="display:flex; gap:8px; align-items:center;">
                <button onclick="startVoiceCall()" title="مكالمة صوتية مباشرة" style="background:linear-gradient(135deg, #25D366, #16a34a); border:none; color:white; width:36px; height:36px; border-radius:50%; cursor:pointer; font-size:16px;">📞</button>
                <button onclick="endVoiceCall()" id="wa-end-call-btn" title="إنهاء المكالمة" style="display:none; background:#ef4444; border:none; color:white; width:36px; height:36px; border-radius:50%; cursor:pointer; font-size:14px;">✖</button>
                <button onclick="toggleWhatsAppModal()" style="background:rgba(255,255,255,0.12); border:none; color:white; width:32px; height:32px; border-radius:50%; font-size:18px; cursor:pointer;">&times;</button>
            </div>
        </div>

        <div style="background:#0f766e; padding:8px 12px; display:flex; align-items:center; gap:8px; color:white; font-size:13px;">
            <span style="font-weight:bold;">المستلم:</span>
            <select id="wa-receiver-select" onchange="renderWhatsAppMessages()" style="flex:1; padding:6px 10px; border-radius:10px; border:none; font-size:14px; color:#0f172a; font-weight:bold; background:#f8fafc;">
                <option value="الكل">📢 جميع الموظفين (مجموعة عامة)</option>
            </select>
        </div>

        <div id="wa-call-banner" style="display:none; background:linear-gradient(135deg, #fef08a, #fde047); color:#713f12; padding:10px; text-align:center; font-size:13px; font-weight:bold; border-bottom:1px solid #facc15;">
            <div id="wa-call-text" style="font-size:14px; margin-bottom:8px;">📞 جاري الاتصال...</div>
            <div style="display:flex; justify-content:center; gap:12px;">
                <button id="wa-answer-btn" onclick="answerIncomingCall()" style="display:none; background:#16a34a; color:white; border:none; padding:7px 18px; border-radius:20px; cursor:pointer; font-weight:bold;">رد على المكالمة 📞</button>
                <button onclick="endVoiceCall()" style="background:#dc2626; color:white; border:none; padding:7px 18px; border-radius:20px; cursor:pointer; font-weight:bold;">إنهاء / رفض ✖</button>
            </div>
        </div>
        <audio id="wa-remote-audio" autoplay playsinline></audio>

        <div id="wa-messages-box" style="flex:1; padding:12px; overflow-y:auto; display:flex; flex-direction:column; gap:10px; background:linear-gradient(180deg, #efeae2 0%, #e5ddd5 100%);"></div>

        <div style="background:#f0f2f5; padding:10px; display:flex; align-items:center; gap:8px; border-top:1px solid #d1d5db;">
            <input type="text" id="wa-msg-input" placeholder="اكتب رسالتك هنا..." onkeypress="if(event.key==='Enter') sendWhatsAppText()" style="flex:1; padding:10px 14px; border-radius:22px; border:1px solid #cbd5e1; font-size:15px; outline:none; background:white;">
            <button id="wa-record-btn" onclick="toggleVoiceRecord()" title="تسجيل رسالة صوتية" style="background:linear-gradient(135deg, #008069, #065f46); color:white; border:none; width:42px; height:42px; border-radius:50%; cursor:pointer; font-size:16px; flex-shrink:0;">🎤</button>
            <button onclick="sendWhatsAppText()" title="إرسال الرسالة" style="background:linear-gradient(135deg, #25D366, #128C7E); color:white; border:none; width:42px; height:42px; border-radius:50%; cursor:pointer; font-size:16px; flex-shrink:0;">➤</button>
        </div>
    </div>

    <script>
        const SUPABASE_URL = 'https://ookoogducpncijszgjys.supabase.co';
        const SUPABASE_KEY = 'sb_publishable_uoWj7tjL5JSWpqg1SA7MUw_VKoJ-FI3';
        const db = supabase.createClient(SUPABASE_URL, SUPABASE_KEY);

        let cloudPatients = [];
        let cloudInventory = [];
        let isSyncing = false;

        function updateClock() {
            const now = new Date();
            const dateOptions = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' };
            document.getElementById('liveDate').innerText = now.toLocaleDateString('ar-EG', dateOptions);
            document.getElementById('liveTime').innerText = now.toLocaleTimeString('ar-EG');
        }
        setInterval(updateClock, 1000);
        updateClock();

        function getStoredHospitalName() {
            return localStorage.getItem('clinic_hospital_name') || 'Medicare';
        }

        function renderStoredLogo() {
            const logoData = localStorage.getItem('clinic_hospital_logo');
            const logoContainer = document.getElementById('logoContainer');
            if (logoData) {
                logoContainer.innerHTML = `<img src="${logoData}" alt="Logo" class="logo-img">`;
            } else {
                logoContainer.innerHTML = `<div class="logo-icon-default">🏥</div>`;
            }
        }

        function uploadLogoFile(e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(event) {
                const img = new Image();
                img.onload = function() {
                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');
                    const maxSize = 150;
                    let width = img.width;
                    let height = img.height;

                    if (width > height) {
                        if (width > maxSize) { height *= maxSize / width; width = maxSize; }
                    } else {
                        if (height > maxSize) { width *= maxSize / height; height = maxSize; }
                    }

                    canvas.width = width;
                    canvas.height = height;
                    ctx.drawImage(img, 0, 0, width, height);

                    const compressedBase64 = canvas.toDataURL('image/png');
                    try {
                        localStorage.setItem('clinic_hospital_logo', compressedBase64);
                        renderStoredLogo();
                        alert('تم حفظ الشعار بنجاح!');
                    } catch (err) { alert('حجم الصورة كبير جداً.'); }
                };
                img.src = event.target.result;
            };
            reader.readAsDataURL(file);
        }

        function removeStoredLogo() {
            if (confirm('هل أنت متأكد من حذف الشعار المحفوظ والعودة للأيقونة الافتراضية؟')) {
                localStorage.removeItem('clinic_hospital_logo');
                renderStoredLogo();
                alert('تم حذف الشعار واستعادة الأيقونة الافتراضية.');
            }
        }

        function setHospitalNameDisplay() {
            const currentName = getStoredHospitalName();
            document.getElementById('hospitalNameDisplay').innerText = currentName;
            document.title = `${currentName} System`;
            const nameInput = document.getElementById('hospitalNameInput');
            if (nameInput) nameInput.value = currentName;
            renderStoredLogo();
        }

        function updateHospitalName(e) {
            e.preventDefault();
            const newName = document.getElementById('hospitalNameInput').value.trim();
            if(!newName) return;
            localStorage.setItem('clinic_hospital_name', newName);
            setHospitalNameDisplay();
            alert(`تم تغيير اسم المستشفى/العيادة بالنظام إلى (${newName}) بنجاح!`);
        }

        let selectedMedsState = {};
        let selectedMedsQtyState = {};
        let selectedDentalState = {};

        const defaultDepts = ['جلدية', 'أسنان', 'طب عام', 'باطنية', 'أطفال', 'تخدير', 'تمريض'];

        function getStoredDepartments() {
            const stored = localStorage.getItem('clinic_departments');
            if (!stored) {
                localStorage.setItem('clinic_departments', JSON.stringify(defaultDepts));
                return defaultDepts;
            }
            let parsed = JSON.parse(stored);
            defaultDepts.forEach(d => { if(!parsed.includes(d)) parsed.push(d); });
            return parsed;
        }

        function saveDepartments(depts) {
            localStorage.setItem('clinic_departments', JSON.stringify(depts));
            renderDepartmentsUI();
        }

        function addNewDepartment(e) {
            e.preventDefault();
            const input = document.getElementById('newDeptName');
            const name = normalizeDept(input.value.trim());
            if(!name) return;

            const depts = getStoredDepartments();
            if(depts.includes(name)) return alert('هذا القسم موجود بالفعل!');

            depts.push(name);
            saveDepartments(depts);
            alert(`تم إضافة (قسم ${name}) بنجاح.`);
            input.value = '';
        }

        function deleteDepartment(name) {
            if(confirm(`هل أنت متأكد من حذف قسم (${name})؟`)) {
                let depts = getStoredDepartments();
                depts = depts.filter(d => d !== name);
                saveDepartments(depts);
            }
        }

        function renderDepartmentsUI() {
            const depts = getStoredDepartments();

            const receptionSelect = document.getElementById('patientDept');
            if (receptionSelect) {
                const currentVal = receptionSelect.value;
                receptionSelect.innerHTML = depts.map(d => `<option value="${d}">قسم ${d}</option>`).join('');
                if (currentVal && depts.includes(currentVal)) { receptionSelect.value = currentVal; }
            }

            const userRoleSelect = document.getElementById('newUserRole');
            if (userRoleSelect) {
                let docOptions = depts.map(d => `<option value="doctor_${d}">طبيب ${d}</option>`).join('');
                userRoleSelect.innerHTML = `
                    ${docOptions}
                    <option value="reception">استقبال</option>
                    <option value="accountant">محاسب</option>
                    <option value="pharmacy">صيدلي</option>
                `;
            }

            const deptBox = document.getElementById('departmentsList');
            if (deptBox) {
                deptBox.innerHTML = depts.map(d => `
                    <span class="badge" style="background:#e0f2fe; color:#0369a1; padding:6px 12px; font-size:13px; display:inline-flex; align-items:center; gap:6px;">
                        قسم ${d} 
                        <button onclick="deleteDepartment('${d}')" style="border:none; background:none; color:#ef4444; cursor:pointer; font-weight:bold;">✕</button>
                    </span>
                `).join('');
            }
        }

        function playNotificationSound() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();

                const notes = [523.25, 659.25, 783.99, 1046.50];
                notes.forEach((freq, index) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, ctx.currentTime + (index * 0.12));
                    gain.gain.setValueAtTime(0.3, ctx.currentTime + (index * 0.12));
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + (index * 0.12) + 0.4);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(ctx.currentTime + (index * 0.12));
                    osc.stop(ctx.currentTime + (index * 0.12) + 0.4);
                });
            } catch(e){}
        }

        function normalizeDept(dept) {
            if (!dept) return '';
            return dept.toString().replace(/^قسم\s*/, '').trim();
        }

        const defaultDentalServices = [
            { name: 'حشوة عصب', price: 120 },
            { name: 'حشوة داخلية', price: 80 },
            { name: 'جسر أسنان', price: 300 },
            { name: 'تنظيف وتلميع أسنان', price: 50 },
            { name: 'خلع ضرس / سن', price: 60 }
        ];

        function renderDentalServices() {
            const container = document.getElementById('dentalServicesList');
            if (!container) return;
            container.innerHTML = defaultDentalServices.map(s => {
                const isChecked = selectedDentalState[s.name] ? 'checked' : '';
                return `
                <label class="med-item" style="border-color:#7dd3fc;">
                    <span>${s.name} (${s.price} ₪)</span>
                    <input type="checkbox" value="${s.name}" data-price="${s.price}" class="dental-check" ${isChecked} onchange="selectedDentalState['${s.name}'] = this.checked; calculateLiveDoctorTotal();">
                </label>`;
            }).join('');
        }

        async function fetchCloudInventory() {
            try {
                const { data, error } = await db.from('inventory').select('*').order('id', { ascending: true });
                if (!error && data) {
                    cloudInventory = data;
                }
            } catch(e) {}
            return cloudInventory;
        }

        async function deleteInventoryMed(id) {
            if (confirm('هل أنت متأكد من حذف هذا الدواء من المخزن؟')) {
                await db.from('inventory').delete().eq('id', id);
                await syncCloudData();
            }
        }

        async function editInventoryMed(id) {
            const med = cloudInventory.find(i => i.id == id);
            if (!med) return;

            const addQtyStr = prompt(`تعديل/تزويد مخزون دواء (${med.name}):\nالكمية المتبقية حالياً: [${med.qty} عبوة].\n\nأدخل الكمية الجديدة الإجمالية:`, med.qty);
            if (addQtyStr === null) return;
            const newQty = parseInt(addQtyStr);

            const newPriceStr = prompt(`أدخل السعر الجديد للدواء (شيكل ₪):`, med.price);
            if (newPriceStr === null) return;
            const newPrice = parseFloat(newPriceStr);

            let updatePayload = {};
            if (!isNaN(newQty) && newQty >= 0) updatePayload.qty = newQty;
            if (!isNaN(newPrice) && newPrice > 0) updatePayload.price = newPrice;

            await db.from('inventory').update(updatePayload).eq('id', id);
            await syncCloudData();
            alert(`تم التحديث بنجاح!`);
        }

        async function fetchCloudUsers() {
            try {
                const { data, error } = await db.from('users').select('*');
                if (error) return [];
                return data || [];
            } catch (err) { return []; }
        }

        async function deleteUser(username) {
            if (username === 'admin') return alert('لا يمكن حذف حساب المدير الرئيسي!');
            if (confirm(`هل أنت متأكد من حذف حساب (${username}) نهائياً من Supabase؟`)) {
                const { error } = await db.from('users').delete().eq('username', username);
                if (error) {
                    alert('خطأ في حذف الحساب: ' + error.message);
                } else {
                    alert(`تم حذف الحساب سحابياً بنجاح!`);
                    renderUsersTable();
                }
            }
        }

        async function fetchCloudPatients() {
            try {
                const { data, error } = await db.from('patients').select('*').order('queueNum', { ascending: true });
                if (!error && data) {
                    cloudPatients = data;
                }
            } catch(e) {}
            return cloudPatients;
        }

        async function syncCloudData() {
            if (isSyncing) return;
            isSyncing = true;
            await fetchCloudPatients();
            await fetchCloudInventory();
            refreshActiveScreenData();
            isSyncing = false;
        }

        let currentUser = null;
        let activeTabName = 'login';
        let previousDoctorCount = 0;
        let previousAccountantCount = 0;
        let previousPharmacyCount = 0;

        async function handleLogin(e) {
            e.preventDefault();
            const btn = document.getElementById('loginBtn');
            const errorBox = document.getElementById('loginError');
            btn.innerText = 'جاري التحقق سحابياً... ⏳';
            btn.disabled = true;

            const usernameInput = document.getElementById('loginEmail').value.trim();
            const passwordInput = document.getElementById('loginPassword').value.trim();

            const { data: users, error } = await db
                .from('users')
                .select('*')
                .eq('username', usernameInput)
                .eq('password', passwordInput);

            btn.innerText = 'دخول للنظام 🚀';
            btn.disabled = false;

            if (users && users.length > 0) {
                const foundUser = users[0];
                errorBox.style.display = 'none';
                currentUser = foundUser;

                document.getElementById('screen-login').classList.add('hidden');
                document.getElementById('appNav').classList.remove('hidden');
                document.getElementById('userInfo').classList.remove('hidden');
                document.getElementById('wa-float-btn').style.display = 'flex';

                document.getElementById('userName').innerText = foundUser.username;
                document.getElementById('userBadge').innerText = foundUser.role || 'مستخدم';

                let baseRole = 'reception';
                if (foundUser.username === 'admin' || foundUser.role.includes('مدير')) {
                    baseRole = 'admin';
                } else if (foundUser.role.includes('طبيب') || foundUser.role.startsWith('doctor')) {
                    baseRole = 'doctor';
                } else if (foundUser.role.includes('محاسب')) {
                    baseRole = 'accountant';
                } else if (foundUser.role.includes('صيدل')) {
                    baseRole = 'pharmacy';
                }

                applyPermissions(baseRole);
                switchTab(baseRole);
                await populateEmployeesSelect();
                initVoicePeer();
            } else {
                errorBox.style.display = 'block';
            }
        }

        function updateNotificationBadges() {
            let doctorDept = 'الكل';
            if (currentUser && currentUser.dept) {
                doctorDept = normalizeDept(currentUser.dept);
            }
            const waitingDoctorCount = cloudPatients.filter(p => {
                if (p.status !== 'waiting_doctor') return false;
                if (doctorDept === 'الكل') return true;
                return normalizeDept(p.dept) === doctorDept;
            }).length;

            const waitingPaymentCount = cloudPatients.filter(p => p.status === 'waiting_payment').length;
            const waitingPharmacyCount = cloudPatients.filter(p => p.status === 'waiting_pharmacy').length;
            const activeReceptionCount = cloudPatients.filter(p => p.status !== 'completed').length;

            if (waitingDoctorCount > previousDoctorCount || 
                waitingPaymentCount > previousAccountantCount || 
                waitingPharmacyCount > previousPharmacyCount) {
                playNotificationSound();
            }

            previousDoctorCount = waitingDoctorCount;
            previousAccountantCount = waitingPaymentCount;
            previousPharmacyCount = waitingPharmacyCount;

            setBadge('badge-doctor', waitingDoctorCount);
            setBadge('badge-accountant', waitingPaymentCount);
            setBadge('badge-pharmacy', waitingPharmacyCount);
            setBadge('badge-reception', activeReceptionCount);
        }

        function setBadge(id, count) {
            const badgeEl = document.getElementById(id);
            if (!badgeEl) return;
            if (count > 0) {
                badgeEl.innerText = count;
                badgeEl.classList.remove('hidden');
            } else {
                badgeEl.classList.add('hidden');
            }
        }

        function applyPermissions(role) {
            const navButtons = {
                reception: document.getElementById('nav-reception'),
                doctor: document.getElementById('nav-doctor'),
                accountant: document.getElementById('nav-accountant'),
                pharmacy: document.getElementById('nav-pharmacy'),
                admin: document.getElementById('nav-admin')
            };

            if (role === 'admin') {
                Object.values(navButtons).forEach(btn => btn && btn.classList.remove('hidden'));
            } else {
                Object.keys(navButtons).forEach(key => {
                    if (navButtons[key]) {
                        if (key === role) navButtons[key].classList.remove('hidden');
                        else navButtons[key].classList.add('hidden');
                    }
                });
            }
        }

        function logout() {
            currentUser = null;
            activeTabName = 'login';
            stopAllCameras();
            document.getElementById('screen-login').classList.remove('hidden');
            document.getElementById('appNav').classList.add('hidden');
            document.getElementById('userInfo').classList.add('hidden');
            document.getElementById('wa-float-btn').style.display = 'none';
            document.getElementById('wa-modal').style.display = 'none';
            endVoiceCall();
            if (peer) { peer.destroy(); peer = null; }
            hideAllScreens();
        }

        function hideAllScreens() {
            ['login', 'reception', 'doctor', 'accountant', 'pharmacy', 'admin'].forEach(s => {
                const el = document.getElementById(`screen-${s}`);
                if (el) el.classList.add('hidden');
            });
        }

        function switchTab(tab) {
            if (activeTabName === 'pharmacy' && tab !== 'pharmacy') {
                stopAllCameras();
            }
            hideAllScreens();
            activeTabName = tab;
            document.getElementById(`screen-${tab}`).classList.remove('hidden');
            
            const buttons = document.querySelectorAll('.nav-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            const activeNav = document.getElementById(`nav-${tab}`);
            if(activeNav) activeNav.classList.add('active');
            
            refreshActiveScreenData();
        }

        function refreshActiveScreenData() {
            setHospitalNameDisplay();

            if(activeTabName === 'reception') {
                renderReceptionTable();
            }
            if(activeTabName === 'doctor') {
                updateDoctorDropdown();
                renderDoctorMedList();
                renderDentalServices();
            }
            if(activeTabName === 'accountant') {
                updateAccountantDropdown();
                calculatePaymentStats();
            }
            if(activeTabName === 'pharmacy') {
                renderPharmacy();
                renderInventoryTable();
            }
            if(activeTabName === 'admin') {
                renderAdmin();
                renderUsersTable();
            }
            updateNotificationBadges();
        }

        function resetSelectionState() {
            selectedMedsState = {};
            selectedMedsQtyState = {};
            selectedDentalState = {};
            renderDoctorMedList();
            renderDentalServices();
            calculateLiveDoctorTotal();
        }

        function handlePatientSelectionChange() {
            resetSelectionState();
            const selectedPatientId = document.getElementById('docPatientSelect').value;
            const dentalBox = document.getElementById('dentalServicesBox');
            
            if (!selectedPatientId) {
                dentalBox.classList.add('hidden');
                return;
            }

            const patient = cloudPatients.find(p => p.id == selectedPatientId);
            if (patient && normalizeDept(patient.dept) === 'أسنان') {
                dentalBox.classList.remove('hidden');
            } else {
                dentalBox.classList.add('hidden');
            }
        }

        async function addPatientTicket(e) {
            e.preventDefault();
            const deptSelect = document.getElementById('patientDept');
            const selectedDeptValue = deptSelect ? deptSelect.value : '';
            const deptName = normalizeDept(selectedDeptValue);
            
            const todayStr = new Date().toISOString().slice(0, 10);
            const sameDeptTodayCount = cloudPatients.filter(p => normalizeDept(p.dept) === deptName && (p.date === todayStr || !p.date)).length;
            const queueNumber = sameDeptTodayCount + 1;

            const newPatient = {
                date: todayStr,
                queueNum: queueNumber,
                name: document.getElementById('patientName').value.trim(),
                nationalId: document.getElementById('patientID').value.trim(),
                phone: document.getElementById('patientPhone').value.trim(),
                dept: deptName,
                doctorName: '-',
                notes: '',
                status: 'waiting_doctor',
                meds: [],
                total: 0
            };

            const { error } = await db.from('patients').insert([newPatient]);
            if (error) {
                alert('خطأ بالحفظ السحابي: ' + error.message);
                return;
            }

            alert(`تم تسجيل المريض (${newPatient.name}) سحابياً بنجاح.\nرقم الدور: [${newPatient.queueNum}]`);
            e.target.reset();
            renderDepartmentsUI();
            await syncCloudData();
        }

        function renderReceptionTable() {
            const tbody = document.getElementById('receptionPatientsTable');
            const activePatients = cloudPatients.filter(p => p.status !== 'completed');

            if (activePatients.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align:center; color:#94a3b8; padding:15px;">لا يوجد مرضى محجوزين بقائمة الاستقبال حالياً</td></tr>';
                return;
            }

            const statusMap = {
                waiting_doctor: '🩺 عند الطبيب',
                waiting_payment: '💳 عند المحاسب',
                waiting_pharmacy: '💊 بالصيدلية'
            };

            tbody.innerHTML = activePatients.map((p, index) => `
                <tr>
                    <td style="font-weight:bold; color:#2563eb; text-align:center;">دور [${p.queueNum || (index + 1)}]</td>
                    <td style="font-weight:bold;">${p.name}</td>
                    <td>${p.nationalId || '-'}</td>
                    <td>${p.phone || '-'}</td>
                    <td><span class="badge" style="background:#e0f2fe; color:#0369a1;">قسم ${p.dept}</span></td>
                    <td><span class="badge" style="background:#fef3c7; color:#92400e;">${statusMap[p.status] || p.status}</span></td>
                    <td class="no-print">
                        <button onclick="deletePatientByReception(${p.id})" class="btn-red" style="padding:5px 10px; font-size:12px;">🗑️ إلغاء/حذف</button>
                    </td>
                </tr>
            `).join('');
        }

        async function deletePatientByReception(id) {
            if (confirm('هل أنت متأكد من حذف وإلغاء حجز هذا المريض سحابياً؟')) {
                await db.from('patients').delete().eq('id', id);
                await syncCloudData();
            }
        }

        function exportReceptionToExcel() {
            const activePatients = cloudPatients.filter(p => p.status !== 'completed');
            if (activePatients.length === 0) return alert('لا يوجد مرضى بقائمة اليوم لتصديرهم!');

            const currentHospName = getStoredHospitalName();
            const statusMap = {
                waiting_doctor: 'عند الطبيب',
                waiting_payment: 'عند المحاسب',
                waiting_pharmacy: 'بالصيدلية'
            };

            let tableHTML = `<table border="1" style="direction:rtl; text-align:right;">
                <tr style="background-color:#047857; color:white; font-weight:bold; font-size:16px;">
                    <th colspan="6" style="text-align:center;">قائمة مرضى الاستقبال والانتظار اليومية - ${currentHospName}</th>
                </tr>
                <tr style="background-color:#047857; color:white; font-weight:bold;">
                    <th>رقم الدور</th>
                    <th>اسم المريض</th>
                    <th>رقم الهوية</th>
                    <th>رقم الجوال</th>
                    <th>القسم</th>
                    <th>الحالة</th>
                </tr>`;

            activePatients.forEach((p, idx) => {
                tableHTML += `<tr>
                    <td style="text-align:center;">دور [${p.queueNum || (idx + 1)}]</td>
                    <td style="font-weight:bold;">${p.name}</td>
                    <td>${p.nationalId || '-'}</td>
                    <td>${p.phone || '-'}</td>
                    <td>قسم ${p.dept}</td>
                    <td>${statusMap[p.status] || p.status}</td>
                </tr>`;
            });

            tableHTML += `</table>`;

            const blob = new Blob(['\uFEFF' + tableHTML], { type: 'application/vnd.ms-excel;charset=utf-8;' });
            const link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.download = `قائمة_مرضى_الاستقبال_${currentHospName}_${new Date().toISOString().slice(0,10)}.xls`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function updateDoctorDropdown() {
            const select = document.getElementById('docPatientSelect');
            const titleEl = document.getElementById('doctorDeptTitle');
            if(!select || !titleEl) return;

            let doctorDept = 'الكل';
            if (currentUser && currentUser.dept) {
                doctorDept = normalizeDept(currentUser.dept);
            }

            titleEl.innerText = doctorDept === 'الكل' ? 'جميع الأقسام' : `قسم ${doctorDept}`;
            const currentSelectedValue = select.value;

            const waiting = cloudPatients
                .filter(p => {
                    if (p.status !== 'waiting_doctor') return false;
                    if (doctorDept === 'الكل') return true;
                    return normalizeDept(p.dept) === doctorDept;
                })
                .sort((a, b) => a.id - b.id);

            if (waiting.length === 0) {
                select.innerHTML = `<option value="">-- لا يوجد مرضى بانتظار قسم (${doctorDept}) --</option>`;
            } else {
                select.innerHTML = '<option value="">-- اختر مريض --</option>' + 
                    waiting.map((p, index) => {
                        const queueDisplay = p.queueNum || (index + 1);
                        const rankTitle = index === 0 ? ' (🥇 الأول بالدور)' : index === 1 ? ' (🥈 الثاني بالدور)' : ` (رقم ${index + 1})`;
                        return `<option value="${p.id}">دور [${queueDisplay}] - ${p.name} - قسم ${normalizeDept(p.dept)} ${rankTitle}</option>`;
                    }).join('');
                select.value = currentSelectedValue;
            }
        }

        function handleDoctorMedCheck(medName, isChecked, availableQty) {
            if (isChecked && availableQty <= 0) {
                alert(`⚠️ تنبيه: دواء (${medName}) نفد من المخزون تماماً.`);
                selectedMedsState[medName] = false;
                renderDoctorMedList(document.getElementById('medSearchInput').value.trim());
                return;
            }
            selectedMedsState[medName] = isChecked;
            if (isChecked && !selectedMedsQtyState[medName]) {
                selectedMedsQtyState[medName] = 1;
            }
            calculateLiveDoctorTotal();
        }

        function updateMedQty(medName, qtyValue) {
            const qty = parseInt(qtyValue) || 1;
            selectedMedsQtyState[medName] = qty;
            
            if (!selectedMedsState[medName]) {
                selectedMedsState[medName] = true;
                const checkEl = document.querySelector(`.med-check[value="${medName}"]`);
                if (checkEl) checkEl.checked = true;
            }
            calculateLiveDoctorTotal();
        }

        function renderDoctorMedList(filterText = '') {
            const container = document.getElementById('doctorMedList');
            if (!container) return;
            const filtered = cloudInventory.filter(m => m.name && m.name.toLowerCase().includes(filterText.toLowerCase()));

            if (filtered.length === 0) {
                container.innerHTML = '<p style="color:#94a3b8; text-align:center; grid-column:span 3; padding: 10px;">لا توجد أدوية مضافة حتى الآن</p>';
                return;
            }

            container.innerHTML = filtered.map(m => {
                const isChecked = selectedMedsState[m.name] ? 'checked' : '';
                const currentQty = selectedMedsQtyState[m.name] || 1;
                const isOutOfStock = m.qty <= 0;

                return `
                <div class="med-item ${isOutOfStock ? 'out-of-stock' : ''}">
                    <label style="display:flex; align-items:center; gap:8px; flex:1; cursor:pointer; margin:0;">
                        <input type="checkbox" value="${m.name}" data-price="${m.price}" class="med-check" ${isChecked} onchange="handleDoctorMedCheck('${m.name}', this.checked, ${m.qty})">
                        <span>${m.name} (${m.price} ₪) ${isOutOfStock ? '<span style="color:#ef4444; font-size:12px;">(نفد ❌)</span>' : ''}</span>
                    </label>
                    <div style="display:flex; align-items:center; gap:4px;">
                        <span style="font-size:11px; color:#64748b;">العدد:</span>
                        <select class="med-qty-select" data-medname="${m.name}" onchange="updateMedQty('${m.name}', this.value)">
                            ${[1,2,3,4,5,6,7,8,9,10].map(n => `<option value="${n}" ${n === currentQty ? 'selected' : ''}>${n}</option>`).join('')}
                        </select>
                    </div>
                </div>`;
            }).join('');
        }

        function filterDoctorMeds() {
            renderDoctorMedList(document.getElementById('medSearchInput').value.trim());
        }

        function selectAllMeds() {
            let hasOutOfStock = false;
            cloudInventory.forEach(m => {
                if(m.qty > 0) {
                    selectedMedsState[m.name] = true;
                    if(!selectedMedsQtyState[m.name]) selectedMedsQtyState[m.name] = 1;
                } else {
                    hasOutOfStock = true;
                }
            });
            if(hasOutOfStock) {
                alert('تم تحديد الأدوية المتاحة فقط ⚠️');
            }
            renderDoctorMedList(document.getElementById('medSearchInput').value.trim());
            calculateLiveDoctorTotal();
        }

        function calculateLiveDoctorTotal() {
            let total = 0;
            document.querySelectorAll('.dental-check:checked').forEach(c => {
                total += parseFloat(c.getAttribute('data-price') || 0);
            });

            const customPrice = parseFloat(document.getElementById('customDentalServicePrice').value) || 0;
            total += customPrice;

            document.querySelectorAll('.med-check:checked').forEach(c => {
                const medName = c.value;
                const unitPrice = parseFloat(c.getAttribute('data-price') || 0);
                const qty = selectedMedsQtyState[medName] || 1;
                total += (unitPrice * qty);
            });

            const displayEl = document.getElementById('calculatedDoctorTotalDisplay');
            if (displayEl) displayEl.innerText = `${total} ₪`;
            return total;
        }

        function handleEnterCalculate(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                calculateLiveDoctorTotal();
            }
        }

        async function sendToAccountant() {
            const id = document.getElementById('docPatientSelect').value;
            if(!id) return alert('اختر مريضاً أولاً');
            
            const patient = cloudPatients.find(p => p.id == id);
            const selectedItems = [];
            let totalPriceSum = 0;
            let stockError = false;

            if (normalizeDept(patient.dept) === 'أسنان') {
                document.querySelectorAll('.dental-check:checked').forEach(c => {
                    selectedItems.push("إجراء: " + c.value);
                    totalPriceSum += parseFloat(c.getAttribute('data-price') || 0);
                });

                const customDentalName = document.getElementById('customDentalServiceName').value.trim();
                const customDentalPrice = parseFloat(document.getElementById('customDentalServicePrice').value) || 0;
                if (customDentalName) {
                    selectedItems.push("إجراء خاص: " + customDentalName);
                    totalPriceSum += customDentalPrice;
                }
            }

            document.querySelectorAll('.med-check:checked').forEach(c => {
                const medName = c.value;
                const unitPrice = parseFloat(c.getAttribute('data-price') || 0);
                const requestedQty = selectedMedsQtyState[medName] || 1;

                const invItem = cloudInventory.find(i => i.name === medName);
                if (invItem && invItem.qty < requestedQty) {
                    alert(`❌ لا يمكن الإرسال: الدواء (${medName}) الكمية المتاحة منه بالمخزون هي (${invItem.qty}) فقط.`);
                    stockError = true;
                    return;
                }

                selectedItems.push(`دواء: ${medName} (عدد ${requestedQty})`);
                totalPriceSum += (unitPrice * requestedQty);
            });

            if (stockError) return;

            const updateData = {
                meds: selectedItems,
                total: totalPriceSum,
                notes: document.getElementById('docNotes').value.trim(),
                doctorName: currentUser ? currentUser.username : 'دكتور العامة',
                status: 'waiting_payment'
            };

            await db.from('patients').update(updateData).eq('id', id);
            alert(`تم تحويل المريض (${patient.name}) بنجاح. المبلغ المطلوب: ${totalPriceSum} ₪`);
            
            resetSelectionState();
            document.getElementById('docNotes').value = '';
            document.getElementById('customDentalServiceName').value = '';
            document.getElementById('customDentalServicePrice').value = '';
            document.getElementById('medSearchInput').value = '';
            await syncCloudData();
        }

        function updateAccountantDropdown() {
            const select = document.getElementById('accSelect');
            if (!select) return;
            const currentSelectedValue = select.value;
            
            const waiting = cloudPatients
                .filter(p => p.status === 'waiting_payment')
                .sort((a, b) => a.id - b.id);

            if (waiting.length === 0) {
                select.innerHTML = '<option value="">-- لا يوجد مرضى بانتظار المحاسبة --</option>';
            } else {
                select.innerHTML = '<option value="">-- اختر مريض للدفع --</option>' + 
                    waiting.map((p, index) => {
                        const queueDisplay = p.queueNum || (index + 1);
                        const rankTitle = index === 0 ? ' (الأول بالدور)' : ` (الترتيب ${index + 1})`;
                        return `<option value="${p.id}">دور [${queueDisplay}] - ${p.name} - قسم ${p.dept} (${p.total} ₪) ${rankTitle}</option>`;
                    }).join('');
                select.value = currentSelectedValue;
            }
        }

        function calculateBill() {
            const id = document.getElementById('accSelect').value;
            const patient = cloudPatients.find(p => p.id == id);
            document.getElementById('totalBillAmountInput').value = patient ? patient.total : 0;
        }

        function calculatePaymentStats() {
            const paidPatients = cloudPatients.filter(p => p.status === 'waiting_pharmacy' || p.status === 'completed');
            let jawwalPay = 0, bank = 0, wallet = 0, cash = 0;

            paidPatients.forEach(p => {
                const method = (p.payMethod || '').toString();
                const amount = parseFloat(p.total) || 0;

                if (method.includes('جوال') || method.includes('Jawwal')) jawwalPay += amount;
                else if (method.includes('بنك') || method.includes('فلسطين') || method.includes('Bank')) bank += amount;
                else if (method.includes('محفظة') || method.includes('Wallet')) wallet += amount;
                else if (method.includes('نقداً') || method.includes('كاش') || method.includes('Cash')) cash += amount;
            });

            if(document.getElementById('accStatJawwalPay')) document.getElementById('accStatJawwalPay').innerText = `${jawwalPay} ₪`;
            if(document.getElementById('accStatBank')) document.getElementById('accStatBank').innerText = `${bank} ₪`;
            if(document.getElementById('accStatWallet')) document.getElementById('accStatWallet').innerText = `${wallet} ₪`;
            if(document.getElementById('accStatCash')) document.getElementById('accStatCash').innerText = `${cash} ₪`;

            if(document.getElementById('adminStatJawwalPay')) document.getElementById('adminStatJawwalPay').innerText = `${jawwalPay} ₪`;
            if(document.getElementById('adminStatBank')) document.getElementById('adminStatBank').innerText = `${bank} ₪`;
            if(document.getElementById('adminStatWallet')) document.getElementById('adminStatWallet').innerText = `${wallet} ₪`;
            if(document.getElementById('adminStatCash')) document.getElementById('adminStatCash').innerText = `${cash} ₪`;

            return { jawwalPay, bank, wallet, cash };
        }

        function exportAllOperationsToExcel() {
            if (cloudPatients.length === 0) return alert('لا توجد حالات مسجلة بالنظام حتى الآن!');

            const currentHospName = getStoredHospitalName();
            const statusMap = {
                waiting_doctor: 'عند الطبيب',
                waiting_payment: 'عند المحاسب',
                waiting_pharmacy: 'بالصيدلية',
                completed: 'مكتمل ومصروف'
            };

            let tableHTML = `<table border="1" style="direction:rtl; text-align:right;">
                <tr style="background-color:#047857; color:white; font-weight:bold; font-size:16px;">
                    <th colspan="8" style="text-align:center;">كشف السجل المالي والعمليات التفصيلي - ${currentHospName}</th>
                </tr>
                <tr style="background-color:#047857; color:white; font-weight:bold;">
                    <th>التاريخ الفعلي</th>
                    <th>رقم الدور</th>
                    <th>اسم المريض</th>
                    <th>القسم</th>
                    <th>الطبيب المعالج</th>
                    <th>وسيلة الدفع</th>
                    <th>المبلغ (₪)</th>
                    <th>حالة الطلب</th>
                </tr>`;

            cloudPatients.forEach((p, idx) => {
                tableHTML += `<tr>
                    <td>${p.date || '-'}</td>
                    <td style="text-align:center;">دور [${p.queueNum || (idx + 1)}]</td>
                    <td style="font-weight:bold;">${p.name}</td>
                    <td>${p.dept}</td>
                    <td>${p.doctorName || '-'}</td>
                    <td>${p.payMethod || '-'}</td>
                    <td style="font-weight:bold; color:#059669;">${p.total || 0} ₪</td>
                    <td>${statusMap[p.status] || p.status}</td>
                </tr>`;
            });

            tableHTML += `</table>`;

            const blob = new Blob(['\uFEFF' + tableHTML], { type: 'application/vnd.ms-excel;charset=utf-8;' });
            const link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.download = `كشف_العمليات_${currentHospName}_${new Date().toISOString().slice(0,10)}.xls`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function exportDoctorsToExcel() {
            const doctorMap = {};
            cloudPatients.forEach(p => {
                if (p.doctorName && p.doctorName !== '-') {
                    if (!doctorMap[p.doctorName]) {
                        doctorMap[p.doctorName] = { count: 0, total: 0 };
                    }
                    doctorMap[p.doctorName].count++;
                    doctorMap[p.doctorName].total += (p.total || 0);
                }
            });

            const docKeys = Object.keys(doctorMap);
            if (docKeys.length === 0) return alert('لا توجد إحصائيات أطباء مسجلة حتى الآن!');

            const currentHospName = getStoredHospitalName();
            let tableHTML = `<table border="1" style="direction:rtl; text-align:right;">
                <tr style="background-color:#047857; color:white; font-weight:bold; font-size:16px;">
                    <th colspan="3" style="text-align:center;">إحصائيات وعمل الأطباء - ${currentHospName}</th>
                </tr>
                <tr style="background-color:#047857; color:white; font-weight:bold;">
                    <th>اسم الطبيب</th>
                    <th>عدد الحالات التي عولجت</th>
                    <th>إجمالي المبالغ والمبيعات (₪)</th>
                </tr>`;

            docKeys.forEach(doc => {
                tableHTML += `<tr>
                    <td style="font-weight:bold;">👨‍⚕️ ${doc}</td>
                    <td>${doctorMap[doc].count} حالة</td>
                    <td style="font-weight:bold; color:#059669;">${doctorMap[doc].total} ₪</td>
                </tr>`;
            });

            tableHTML += `</table>`;

            const blob = new Blob(['\uFEFF' + tableHTML], { type: 'application/vnd.ms-excel;charset=utf-8;' });
            const link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.download = `إحصائيات_الأطباء_${currentHospName}_${new Date().toISOString().slice(0,10)}.xls`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function exportMonthlyPaymentsToExcel() {
            if (cloudPatients.length === 0) return alert('لا توجد بيانات أو مبيعات مسجلة حتى الآن!');

            const dailyMap = {};
            cloudPatients.forEach(p => {
                if (p.status === 'completed' || p.status === 'waiting_pharmacy') {
                    const dateKey = p.date || new Date().toISOString().slice(0, 10);
                    if (!dailyMap[dateKey]) {
                        dailyMap[dateKey] = { jawwalPay: 0, bank: 0, wallet: 0, cash: 0, total: 0, patientsCount: 0 };
                    }

                    const method = (p.payMethod || '').toString();
                    const amount = parseFloat(p.total) || 0;

                    if (method.includes('جوال') || method.includes('Jawwal')) dailyMap[dateKey].jawwalPay += amount;
                    else if (method.includes('بنك') || method.includes('فلسطين') || method.includes('Bank')) dailyMap[dateKey].bank += amount;
                    else if (method.includes('محفظة') || method.includes('Wallet')) dailyMap[dateKey].wallet += amount;
                    else if (method.includes('نقداً') || method.includes('كاش') || method.includes('Cash')) dailyMap[dateKey].cash += amount;

                    dailyMap[dateKey].total += amount;
                    dailyMap[dateKey].patientsCount++;
                }
            });

            const currentHospName = getStoredHospitalName();

            let tableHTML = `<table border="1" style="direction:rtl; text-align:right;">
                <tr style="background-color:#047857; color:white; font-weight:bold; font-size:16px;">
                    <th colspan="7" style="text-align:center;">ملخص حسابات الأيام - ${currentHospName}</th>
                </tr>
                <tr style="background-color:#047857; color:white; font-weight:bold;">
                    <th>التاريخ (اليوم الفعلي)</th>
                    <th>عدد الحالات اليومية</th>
                    <th>جوال بي (₪)</th>
                    <th>بنك فلسطين (₪)</th>
                    <th>محفظة إلكترونية (₪)</th>
                    <th>دفع نقدي - كاش (₪)</th>
                    <th>المجموع اليومي الشامل (₪)</th>
                </tr>`;

            let grandJawwal = 0, grandBank = 0, grandWallet = 0, grandCash = 0, grandTotal = 0;

            Object.keys(dailyMap).sort().forEach(date => {
                const d = dailyMap[date];
                grandJawwal += d.jawwalPay;
                grandBank += d.bank;
                grandWallet += d.wallet;
                grandCash += d.cash;
                grandTotal += d.total;

                tableHTML += `<tr>
                    <td style="font-weight:bold;">${date}</td>
                    <td>${d.patientsCount} حالة</td>
                    <td>${d.jawwalPay} ₪</td>
                    <td>${d.bank} ₪</td>
                    <td>${d.wallet} ₪</td>
                    <td>${d.cash} ₪</td>
                    <td style="font-weight:bold; color:#059669;">${d.total} ₪</td>
                </tr>`;
            });

            tableHTML += `<tr style="font-weight:bold; background-color:#e2e8f0; font-size:15px;">
                <td>الإجمالي الكلي</td>
                <td>-</td>
                <td>${grandJawwal} ₪</td>
                <td>${grandBank} ₪</td>
                <td>${grandWallet} ₪</td>
                <td>${grandCash} ₪</td>
                <td style="color:#2563eb;">${grandTotal} ₪</td>
            </tr></table>`;

            const blob = new Blob(['\uFEFF' + tableHTML], { type: 'application/vnd.ms-excel;charset=utf-8;' });
            const link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.download = `تقرير_ملخص_حسابات_${currentHospName}.xls`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        async function processPayment() {
            const id = document.getElementById('accSelect').value;
            if (!id) return alert('اختر مريضاً أولاً');
            
            const finalAmount = parseFloat(document.getElementById('totalBillAmountInput').value) || 0;
            const selectedMethod = document.getElementById('payMethod').value;

            const updatePayload = {
                total: finalAmount,
                payMethod: selectedMethod,
                status: 'waiting_pharmacy'
            };

            const { error } = await db.from('patients').update(updatePayload).eq('id', id);

            if (error) {
                alert('حدث خطأ أثناء حفظ الدفع: ' + error.message);
                return;
            }

            alert('تم تأكيد الدفع وتحويل المريض فوراً إلى الصيدلية! 🚀');
            document.getElementById('totalBillAmountInput').value = 0;
            await syncCloudData();
        }

        function renderPharmacy() {
            const container = document.getElementById('pharmacyList');
            if(!container) return;

            const ready = cloudPatients
                .filter(p => p.status === 'waiting_pharmacy')
                .sort((a, b) => a.id - b.id);

            if(ready.length === 0) {
                container.innerHTML = '<p style="text-align:center; color:#94a3b8; padding:20px;">لا توجد وصفات بانتظار الصرف</p>';
            } else {
                container.innerHTML = ready.map((p, index) => `
                    <div class="pharmacy-card">
                        <div class="pharmacy-card-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                            <div>
                                <h3 style="font-weight:bold; font-size:17px;">
                                    <span class="queue-badge">دور [${p.queueNum || (index + 1)}]</span>
                                    ${p.name} - <span style="color:#059669;">قسم ${p.dept}</span> 
                                    <span style="font-size:13px; color:#2563eb; display:inline-block;">(👨‍⚕️ ${p.doctorName || '-'})</span>
                                </h3>
                            </div>
                            <button onclick="dispenseMed(${p.id})" class="btn" style="padding:10px 16px; font-size:14px;">تأكيد التسليم واستخصام المخزون ✅</button>
                        </div>
                        
                        <div style="font-size:15px; margin-top:8px;">
                            <strong>💊 الأدوية والإجراءات:</strong> 
                            <span style="color:#059669; font-weight:bold;">${Array.isArray(p.meds) ? p.meds.join(' | ') : p.meds || 'لا يوجد أدوية محددة'}</span>
                        </div>

                        ${p.notes ? `
                            <div class="notes-text">
                                📝 ملاحظات الطبيب: ${p.notes}
                            </div>
                        ` : ''}
                    </div>
                `).join('');
            }
        }

        async function dispenseMed(id) {
            const patient = cloudPatients.find(p => p.id == id);
            let outOfStockAlert = false;

            if (patient && patient.meds && patient.meds.length > 0) {
                const medsArray = Array.isArray(patient.meds) ? patient.meds : [patient.meds];
                medsArray.forEach(item => {
                    if (typeof item === 'string' && item.startsWith("دواء: ")) {
                        let medName = item.replace("دواء: ", "").trim();
                        let qtyToDeduct = 1;

                        const qtyMatch = medName.match(/\(عدد (\d+)\)/);
                        if (qtyMatch) {
                            qtyToDeduct = parseInt(qtyMatch[1]);
                            medName = medName.replace(/\(عدد \d+\)/, "").trim();
                        }

                        const invItem = cloudInventory.find(i => i.name === medName);
                        if (!invItem || invItem.qty < qtyToDeduct) {
                            alert(`❌ خطأ في الصرف: دواء (${medName}) غير متوفر بالرصيد الكافي بالمخزون!`);
                            outOfStockAlert = true;
                        }
                    }
                });

                if (outOfStockAlert) return;

                for (const item of medsArray) {
                    if (typeof item === 'string' && item.startsWith("دواء: ")) {
                        let medName = item.replace("دواء: ", "").trim();
                        let qtyToDeduct = 1;

                        const qtyMatch = medName.match(/\(عدد (\d+)\)/);
                        if (qtyMatch) {
                            qtyToDeduct = parseInt(qtyMatch[1]);
                            medName = medName.replace(/\(عدد \d+\)/, "").trim();
                        }

                        const invItem = cloudInventory.find(i => i.name === medName);
                        if (invItem) {
                            const newQty = Math.max(0, invItem.qty - qtyToDeduct);
                            try {
                                await db.from('inventory').update({ qty: newQty }).eq('id', invItem.id);
                            } catch(e){}
                        }
                    }
                }
            }

            await db.from('patients').update({ status: 'completed' }).eq('id', id);
            alert(`تم إكمال وإغلاق حالة المريض (${patient ? patient.name : ''}) بنجاح.`);
            await syncCloudData();
        }

        // ==========================================
        // ماسح الباركود الموحد (الجوال واللابتوب) عالي التوافق
        // ==========================================
        let isZxingRunning = false;
        let scanLoopTimer = null;
        let activeVideoStream = null;
        let lastScannedCode = '';
        let lastScanTime = 0;
        let preferredFacingMode = 'environment';
        let availableVideoDevices = [];
        let currentDeviceIndex = 0;

        function playScannerBeep() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();
                if (ctx.state === 'suspended') ctx.resume();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'square';
                osc.frequency.setValueAtTime(2400, ctx.currentTime);
                gain.gain.setValueAtTime(0.4, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.12);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + 0.12);
            } catch (e) {}
        }

        function playSearchTickSound() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();
                if (ctx.state === 'suspended') ctx.resume();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(1150, ctx.currentTime);
                gain.gain.setValueAtTime(0.22, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.09);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + 0.09);
            } catch (e) {}
        }

        function stopAllCameras() {
            isZxingRunning = false;
            if (scanLoopTimer) {
                clearInterval(scanLoopTimer);
                scanLoopTimer = null;
            }
            if (activeVideoStream) {
                try { activeVideoStream.getTracks().forEach(t => t.stop()); } catch (e) {}
                activeVideoStream = null;
            }
            const videoEl = document.getElementById('zxing-video');
            if (videoEl) {
                try { videoEl.pause(); } catch (e) {}
                videoEl.srcObject = null;
            }
            const bBox = document.getElementById('barcode-scanner-box');
            if (bBox) bBox.style.display = 'none';
            const toggleBtn = document.getElementById('toggle-scanner-btn');
            if (toggleBtn) toggleBtn.innerText = '📷 فتح الكاميرا لمسح الباركود (جوال / آيفون / لابتوب)';
        }

        async function switchCameraFacing() {
            const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
            if (!isMobile && availableVideoDevices.length > 1) {
                currentDeviceIndex = (currentDeviceIndex + 1) % availableVideoDevices.length;
            } else {
                preferredFacingMode = (preferredFacingMode === 'environment') ? 'user' : 'environment';
            }
            stopAllCameras();
            await toggleZXingScanner(true);
        }

        async function handleNativeMobilePhoto(input) {
            if (!input.files || !input.files[0]) return;
            const file = input.files[0];
            const statusMsg = document.getElementById('scanner-status-msg');
            statusMsg.innerText = '⚡ جاري قراءة الباركود من صورة الكاميرا...';

            try {
                let rawText = '';

                if ('BarcodeDetector' in window) {
                    try {
                        const bitmap = await createImageBitmap(file);
                        const detector = new BarcodeDetector({
                            formats: ['ean_13', 'ean_8', 'code_128', 'code_39', 'code_93', 'itf', 'upc_a', 'upc_e', 'data_matrix', 'qr_code', 'pdf417', 'aztec']
                        });
                        const codes = await detector.detect(bitmap);
                        if (codes && codes.length > 0 && codes[0].rawValue) {
                            rawText = codes[0].rawValue;
                        }
                    } catch (e) {}
                }

                if (!rawText && typeof ZXing !== 'undefined') {
                    const imgUrl = URL.createObjectURL(file);
                    const img = new Image();
                    img.src = imgUrl;
                    await img.decode();

                    const hints = new Map();
                    hints.set(ZXing.DecodeHintType.TRY_HARDER, true);
                    hints.set(ZXing.DecodeHintType.POSSIBLE_FORMATS, [
                        ZXing.BarcodeFormat.DATA_MATRIX,
                        ZXing.BarcodeFormat.EAN_13,
                        ZXing.BarcodeFormat.EAN_8,
                        ZXing.BarcodeFormat.CODE_128,
                        ZXing.BarcodeFormat.CODE_39,
                        ZXing.BarcodeFormat.UPC_A,
                        ZXing.BarcodeFormat.UPC_E,
                        ZXing.BarcodeFormat.QR_CODE,
                        ZXing.BarcodeFormat.ITF,
                        ZXing.BarcodeFormat.PDF_417
                    ]);
                    const reader = new ZXing.BrowserMultiFormatReader(hints);
                    const res = await reader.decodeFromImageElement(img);
                    URL.revokeObjectURL(imgUrl);
                    if (res && res.getText()) {
                        rawText = res.getText();
                    }
                }

                if (rawText) {
                    const cleanCode = extractDrugCodeFromRaw(rawText.trim());
                    lastScannedCode = cleanCode;
                    lastScanTime = Date.now();
                    playScannerBeep();
                    if (navigator.vibrate) navigator.vibrate(100);
                    await handleScannedDrugCode(cleanCode);
                } else {
                    statusMsg.innerText = '❌ لم يتم التعرف على الباركود. قرّب الكاميرا واجعل الإضاءة واضحة ثم أعد التصوير.';
                }
            } catch (err) {
                statusMsg.innerText = '❌ لم يتم التعرف على الباركود في الصورة، حاول التصوير بوضوح أكثر.';
            } finally {
                input.value = '';
            }
        }

        async function toggleZXingScanner(forceUseDeviceIndex = false) {
            const box = document.getElementById('barcode-scanner-box');
            const toggleBtn = document.getElementById('toggle-scanner-btn');
            const statusMsg = document.getElementById('scanner-status-msg');
            const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
            const isInsecureOrLocal = !window.isSecureContext && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1';

            if (isZxingRunning) {
                stopAllCameras();
                return;
            }

            // إذا كان الجهاز هاتف (أندرويد أو آيفون) والملف مفتوح محلياً بدون HTTPS -> افتح كاميرا الجوال الأصلية فوراً بدون رفض أذونات
            if (isMobile && isInsecureOrLocal) {
                statusMsg.innerText = '📸 جاري فتح كاميرا الجوال... التقط صورة واضحة للباركود';
                const nativeCam = document.getElementById('native-mobile-camera-input');
                if (nativeCam) nativeCam.click();
                return;
            }

            stopAllCameras();
            box.style.display = 'block';
            if (toggleBtn) toggleBtn.innerText = '⏹ إغلاق الكاميرا';
            statusMsg.innerText = '⚡ جاري تشغيل الكاميرا...';

            if (isInsecureOrLocal || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                stopAllCameras();
                statusMsg.innerText = '📸 جاري فتح كاميرا التصوير لالتقاط الباركود...';
                const nativeCam = document.getElementById('native-mobile-camera-input');
                if (nativeCam) nativeCam.click();
                return;
            }

            try {
                let stream = null;
                const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);

                // جلب قائمة الكاميرات المتوفرة (مفيد للابتوب المزود بأكثر من كاميرا أو كاميرا خارجية)
                try {
                    const devices = await navigator.mediaDevices.enumerateDevices();
                    availableVideoDevices = devices.filter(d => d.kind === 'videoinput');
                } catch (e) {}

                // محاولة 1: استخدام deviceId محدد عند التبديل على اللابتوب
                if (!isMobile && forceUseDeviceIndex && availableVideoDevices.length > 0) {
                    const chosenDev = availableVideoDevices[currentDeviceIndex];
                    try {
                        stream = await navigator.mediaDevices.getUserMedia({
                            video: { deviceId: { exact: chosenDev.deviceId }, width: { ideal: 1280 }, height: { ideal: 720 } },
                            audio: false
                        });
                    } catch (e) {}
                }

                // محاولة 2: للجوال (الكاميرا الخلفية أو الأمامية حسب الاختيار)
                if (!stream && isMobile) {
                    try {
                        stream = await navigator.mediaDevices.getUserMedia({
                            video: {
                                facingMode: { ideal: preferredFacingMode },
                                width: { ideal: 1280 },
                                height: { ideal: 720 }
                            },
                            audio: false
                        });
                    } catch (e) {}
                }

                // محاولة 3: للابتوب أو كخيار بديل قياسي يضمن العمل على جميع الكاميرات
                if (!stream) {
                    try {
                        stream = await navigator.mediaDevices.getUserMedia({
                            video: { width: { ideal: 1280 }, height: { ideal: 720 } },
                            audio: false
                        });
                    } catch (e) {
                        // محاولة 4: أبسط طلب ممكن لأي كاميرا قديمة أو ويب كام
                        stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                    }
                }

                // تفعيل التركيز التلقائي المستمر إن كان مدعوماً في المتصفح/الجهاز
                try {
                    const videoTrack = stream.getVideoTracks()[0];
                    if (videoTrack && videoTrack.getCapabilities) {
                        const caps = videoTrack.getCapabilities();
                        if (caps.focusMode && caps.focusMode.includes('continuous')) {
                            await videoTrack.applyConstraints({ advanced: [{ focusMode: 'continuous' }] });
                        }
                    }
                } catch (e) {}

                activeVideoStream = stream;
                const videoEl = document.getElementById('zxing-video');
                videoEl.setAttribute('playsinline', '');
                videoEl.setAttribute('webkit-playsinline', '');
                videoEl.setAttribute('muted', '');
                videoEl.muted = true;
                videoEl.srcObject = activeVideoStream;
                
                await videoEl.play();
                isZxingRunning = true;
                statusMsg.innerText = '⚡ الكاميرا نشطة — وجّه الباركود أمام العدسة وسيتم التعرف عليه فوراً';

                let nativeDetector = null;
                if ('BarcodeDetector' in window) {
                    try {
                        nativeDetector = new BarcodeDetector({
                            formats: ['ean_13', 'ean_8', 'code_128', 'code_39', 'code_93', 'itf', 'upc_a', 'upc_e', 'data_matrix', 'qr_code', 'pdf417', 'aztec']
                        });
                    } catch (e) {
                        nativeDetector = null;
                    }
                }

                const hints = new Map();
                hints.set(ZXing.DecodeHintType.TRY_HARDER, true);
                hints.set(ZXing.DecodeHintType.POSSIBLE_FORMATS, [
                    ZXing.BarcodeFormat.DATA_MATRIX,
                    ZXing.BarcodeFormat.EAN_13,
                    ZXing.BarcodeFormat.EAN_8,
                    ZXing.BarcodeFormat.CODE_128,
                    ZXing.BarcodeFormat.CODE_39,
                    ZXing.BarcodeFormat.UPC_A,
                    ZXing.BarcodeFormat.UPC_E,
                    ZXing.BarcodeFormat.QR_CODE,
                    ZXing.BarcodeFormat.ITF,
                    ZXing.BarcodeFormat.PDF_417
                ]);
                const zxingFallback = new ZXing.BrowserMultiFormatReader(hints);

                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d', { willReadFrequently: true });
                let busyFrame = false;

                scanLoopTimer = setInterval(async () => {
                    if (!isZxingRunning || busyFrame || videoEl.readyState < 2) return;
                    const w = videoEl.videoWidth;
                    const h = videoEl.videoHeight;
                    if (!w || !h) return;
                    busyFrame = true;

                    try {
                        if (nativeDetector) {
                            const codes = await nativeDetector.detect(videoEl);
                            if (codes && codes.length > 0 && codes[0].rawValue) {
                                onBarcodeDetected(codes[0].rawValue);
                                busyFrame = false;
                                return;
                            }
                        }

                        const scale = Math.min(1, 720 / w);
                        canvas.width = Math.round(w * scale);
                        canvas.height = Math.round(h * scale);
                        ctx.drawImage(videoEl, 0, 0, canvas.width, canvas.height);

                        const img = new Image();
                        img.src = canvas.toDataURL('image/jpeg', 0.85);
                        await img.decode();
                        const res = await zxingFallback.decodeFromImageElement(img);
                        if (res && res.getText()) {
                            onBarcodeDetected(res.getText());
                        }
                    } catch (e) {}
                    busyFrame = false;
                }, 130);

            } catch (err) {
                stopAllCameras();
                const isMob = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
                if (isMob) {
                    statusMsg.innerText = '📸 تم التحويل لكاميرا الجوال المباشرة — التقط صورة للباركود';
                    const nativeCam = document.getElementById('native-mobile-camera-input');
                    if (nativeCam) nativeCam.click();
                } else if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
                    statusMsg.innerText = '⚠️ تم رفض إذن الكاميرا! اضغط على أيقونة القفل بجانب رابط الموقع واسمح بالكاميرا.';
                } else if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError') {
                    statusMsg.innerText = '⚠️ لم يتم العثور على كاميرا متصلة بهذا الجهاز.';
                } else if (err.name === 'NotReadableError' || err.name === 'TrackStartError') {
                    statusMsg.innerText = '⚠️ الكاميرا قيد الاستخدام في تطبيق أو تبويب آخر، أغلق التطبيق الآخر وحاول مجدداً.';
                } else {
                    statusMsg.innerText = '⚠️ تعذر فتح الكاميرا: ' + (err.message || 'تأكد من الصلاحيات ورابط HTTPS');
                }
            }
        }

        function onBarcodeDetected(rawText) {
            if (!isZxingRunning) return;
            const cleanCode = extractDrugCodeFromRaw(rawText.trim());
            const now = Date.now();

            if (cleanCode && (cleanCode !== lastScannedCode || (now - lastScanTime) > 2500)) {
                lastScannedCode = cleanCode;
                lastScanTime = now;
                playScannerBeep();
                if (navigator.vibrate) navigator.vibrate(100); // اهتزاز خفيف للجوال عند الالتقاط
                handleScannedDrugCode(cleanCode);
            }
        }

        function extractDrugCodeFromRaw(raw) {
            const cleaned = raw.replace(/[\x00-\x1F\x7F\r\n]/g, '').trim();
            const gs1Match = cleaned.match(/\(?01\)?(\d{13,14})/);
            if (gs1Match) {
                return gs1Match[1];
            }
            const numMatch = cleaned.match(/(\d{8,14})/);
            if (numMatch) {
                return numMatch[1];
            }
            return cleaned.replace(/[\(\)]/g, '').trim();
        }

        function lookupBarcodeOnManualInput(val) {
            const clean = val.trim();
            if (/^\d{8,14}$/.test(clean)) handleScannedDrugCode(clean);
        }

        function fetchWithTimeout(url, ms = 2200) {
            const controller = new AbortController();
            const timer = setTimeout(() => controller.abort(), ms);
            return fetch(url, { signal: controller.signal }).finally(() => clearTimeout(timer));
        }

        async function searchBarcodeOnline(code) {
            const cacheKey = 'barcode_name_' + code;
            const cached = localStorage.getItem(cacheKey);
            if (cached) return cached;

            const candidates = [code];
            if (code.length === 14 && code.startsWith('0')) {
                candidates.push(code.slice(1));
            } else if (code.length === 13) {
                candidates.push('0' + code);
            }

            const tasks = [];
            for (const c of candidates) {
                [
                    `https://world.openproductsfacts.org/api/v0/product/${encodeURIComponent(c)}.json`,
                    `https://world.openfoodfacts.org/api/v0/product/${encodeURIComponent(c)}.json`,
                    `https://world.openbeautyfacts.org/api/v0/product/${encodeURIComponent(c)}.json`
                ].forEach(url => {
                    tasks.push((async () => {
                        const res = await fetchWithTimeout(url, 2200);
                        const data = await res.json();
                        if (data && data.status === 1 && data.product) {
                            const name = data.product.product_name_ar || data.product.product_name || data.product.generic_name;
                            if (name && name.trim()) return name.trim();
                        }
                        throw new Error('not_found');
                    })());
                });

                const ndcClean = c.replace(/^0+/, '');
                tasks.push((async () => {
                    const res = await fetchWithTimeout(`https://api.fda.gov/drug/ndc.json?search=package_ndc:"${encodeURIComponent(ndcClean)}"+OR+product_ndc:"${encodeURIComponent(ndcClean)}"&limit=1`, 2200);
                    const data = await res.json();
                    if (data && data.results && data.results.length > 0) {
                        const drug = data.results[0];
                        const drugName = drug.brand_name || drug.generic_name;
                        if (drugName && drugName.trim()) return drugName.trim();
                    }
                    throw new Error('not_found');
                })());

                tasks.push((async () => {
                    const res = await fetchWithTimeout(`https://api.upcitemdb.com/prod/trial/lookup?upc=${encodeURIComponent(c)}`, 2200);
                    const data = await res.json();
                    if (data && data.items && data.items.length > 0 && data.items[0].title) {
                        return data.items[0].title.trim();
                    }
                    throw new Error('not_found');
                })());
            }

            try {
                const firstFound = await Promise.any(tasks);
                if (firstFound) {
                    localStorage.setItem(cacheKey, firstFound);
                    return firstFound;
                }
            } catch (e) {}

            return '';
        }

        async function handleScannedDrugCode(code) {
            const statusMsg = document.getElementById('scanner-status-msg');
            const nameInput = document.getElementById('newInventoryMedName');
            const qtyInput = document.getElementById('newInventoryMedQty');
            const priceInput = document.getElementById('newInventoryMedPrice');

            const shortCode = (code.length === 14 && code.startsWith('0')) ? code.slice(1) : code;
            const cachedName = localStorage.getItem('barcode_name_' + code) || localStorage.getItem('barcode_name_' + shortCode);

            const existingMed = cloudInventory.find(m =>
                m.name.includes(code) || m.name.includes(shortCode) || (cachedName && m.name.toLowerCase() === cachedName.toLowerCase())
            );

            if (existingMed) {
                const newQty = (parseInt(existingMed.qty) || 0) + 1;
                nameInput.value = existingMed.name;
                priceInput.value = existingMed.price;
                qtyInput.value = 1;
                playSearchTickSound();
                statusMsg.innerText = `🔊 جاري الحفظ التلقائي (+1) لـ (${existingMed.name})...`;

                const { error } = await db.from('inventory').update({ qty: newQty }).eq('id', existingMed.id);
                if (!error) {
                    playScannerBeep();
                    statusMsg.innerText = `✅ تم الحفظ التلقائي! (${existingMed.name}) — الرصيد: ${newQty}`;
                    await syncCloudData();
                }
                return;
            }

            playSearchTickSound();
            statusMsg.innerText = `🔊 جاري البحث عن اسم الدواء (${shortCode})...`;
            nameInput.value = '';

            const detectedName = await searchBarcodeOnline(code);

            if (detectedName) {
                playScannerBeep();
                nameInput.value = detectedName;
                statusMsg.innerText = `✅ تم جلب الاسم: (${detectedName}) — اكتب السعر والكمية ثم احفظ`;
                qtyInput.value = 1;
                priceInput.focus();
            } else {
                playSearchTickSound();
                nameInput.value = '';
                nameInput.placeholder = `اكتب اسم الدواء (${shortCode})...`;
                statusMsg.innerText = `⚠️ الدواء غير مسجل (${shortCode}) — اكتب اسمه وسعره مرة واحدة`;
                nameInput.focus();
            }
        }

        async function addNewInventoryMed(e) {
            e.preventDefault();
            const submitBtn = document.getElementById('addMedSubmitBtn');
            const nameInput = document.getElementById('newInventoryMedName');
            const priceInput = document.getElementById('newInventoryMedPrice');
            const qtyInput = document.getElementById('newInventoryMedQty');

            const name = nameInput.value.trim();
            const price = parseFloat(priceInput.value);
            const qty = parseInt(qtyInput.value);

            if (!name || isNaN(price) || isNaN(qty)) {
                return alert('يرجى كتابة الاسم والسعر والكمية بشكل صحيح!');
            }

            submitBtn.innerText = 'جاري التخزين السحابي... ⏳';
            submitBtn.disabled = true;

            const existing = cloudInventory.find(m => m.name.toLowerCase() === name.toLowerCase());
            let error = null;

            if (existing) {
                const newTotalQty = (parseInt(existing.qty) || 0) + qty;
                const res = await db.from('inventory').update({ qty: newTotalQty, price: price }).eq('id', existing.id);
                error = res.error;
            } else {
                const res = await db.from('inventory').insert([{ name: name, price: price, qty: qty }]);
                error = res.error;
            }

            submitBtn.innerText = 'حفظ الدواء والكمية في المخزن ✅';
            submitBtn.disabled = false;

            if (error) {
                alert('خطأ أثناء التخزين السحابي: ' + error.message);
                return;
            }

            if (lastScannedCode) {
                localStorage.setItem('barcode_name_' + lastScannedCode, name);
                const shortC = (lastScannedCode.length === 14 && lastScannedCode.startsWith('0')) ? lastScannedCode.slice(1) : lastScannedCode;
                localStorage.setItem('barcode_name_' + shortC, name);
            }

            e.target.reset();
            nameInput.placeholder = 'امسح الباركود أو اكتب اسم الدواء...';
            const statusMsg = document.getElementById('scanner-status-msg');
            if (statusMsg) statusMsg.innerText = `✅ تم حفظ (${name}) — الكاميرا جاهزة للمنتج التالي`;
            playScannerBeep();
            await syncCloudData();
        }

        function renderInventoryTable() {
            const tbody = document.getElementById('inventoryTable');
            if(!tbody) return;

            if (!cloudInventory || cloudInventory.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; color:#94a3b8; padding:15px;">لا توجد أدوية مضافة للمخزن بعد</td></tr>';
                return;
            }

            const todayStr = new Date().toISOString().slice(0, 10);
            const completedPatients = cloudPatients.filter(p => p.status === 'completed');

            tbody.innerHTML = cloudInventory.map(i => {
                let usedTodayCount = 0;
                let totalUsedCount = 0;

                completedPatients.forEach(p => {
                    if (p.meds && Array.isArray(p.meds)) {
                        p.meds.forEach(item => {
                            if (typeof item === 'string' && item.startsWith("دواء: ")) {
                                let medName = item.replace("دواء: ", "").trim();
                                let qtyCount = 1;

                                const qtyMatch = medName.match(/\(عدد (\d+)\)/);
                                if (qtyMatch) {
                                    qtyCount = parseInt(qtyMatch[1]);
                                    medName = medName.replace(/\(عدد \d+\)/, "").trim();
                                }

                                if (medName === i.name) {
                                    totalUsedCount += qtyCount;
                                    if (p.date === todayStr || (!p.date && todayStr)) {
                                        usedTodayCount += qtyCount;
                                    }
                                }
                            }
                        });
                    }
                });

                return `
                <tr>
                    <td style="font-weight:bold; font-size:15px;">${i.name}</td>
                    <td style="color:#059669; font-weight:bold;">${i.price} ₪</td>
                    <td style="font-weight:bold; color:${i.qty < 5 ? '#ef4444' : '#059669'};">${i.qty} عبوة</td>
                    <td style="font-weight:bold; color:#2563eb;">${usedTodayCount} عبوة</td>
                    <td style="font-weight:bold; color:#d97706;">${totalUsedCount} عبوة</td>
                    <td class="no-print" style="white-space:nowrap;">
                        <button onclick="editInventoryMed(${i.id})" class="btn-orange" style="margin-left:4px;">✏️ تعديل</button>
                        <button onclick="deleteInventoryMed(${i.id})" class="btn-red">🗑️ حذف</button>
                    </td>
                </tr>`;
            }).join('');
        }

        function exportInventoryToExcel() {
            if(!cloudInventory || cloudInventory.length === 0) return alert('لا توجد أدوية بالتصدير!');

            const currentHospName = getStoredHospitalName();
            const todayStr = new Date().toISOString().slice(0, 10);
            const completedPatients = cloudPatients.filter(p => p.status === 'completed');

            let tableHTML = `<table border="1" style="direction:rtl; text-align:right;">
                <tr style="background-color:#047857; color:white; font-weight:bold; font-size:16px;">
                    <th colspan="5" style="text-align:center;">تقرير مخزن الأدوية والاستهلاك - ${currentHospName}</th>
                </tr>
                <tr style="background-color:#047857; color:white; font-weight:bold;">
                    <th>اسم الدواء</th>
                    <th>السعر (₪)</th>
                    <th>الكمية المتبقية</th>
                    <th>الكمية المصروفة اليوم</th>
                    <th>إجمالي الاستهلاك</th>
                </tr>`;

            cloudInventory.forEach(i => {
                let usedTodayCount = 0;
                let totalUsedCount = 0;

                completedPatients.forEach(p => {
                    if (p.meds && Array.isArray(p.meds)) {
                        p.meds.forEach(item => {
                            if (typeof item === 'string' && item.startsWith("دواء: ")) {
                                let medName = item.replace("دواء: ", "").trim();
                                let qtyCount = 1;

                                const qtyMatch = medName.match(/\(عدد (\d+)\)/);
                                if (qtyMatch) {
                                    qtyCount = parseInt(qtyMatch[1]);
                                    medName = medName.replace(/\(عدد \d+\)/, "").trim();
                                }

                                if (medName === i.name) {
                                    totalUsedCount += qtyCount;
                                    if (p.date === todayStr || (!p.date && todayStr)) {
                                        usedTodayCount += qtyCount;
                                    }
                                }
                            }
                        });
                    }
                });

                tableHTML += `<tr>
                    <td>${i.name}</td>
                    <td>${i.price}</td>
                    <td>${i.qty}</td>
                    <td>${usedTodayCount}</td>
                    <td>${totalUsedCount}</td>
                </tr>`;
            });

            tableHTML += `</table>`;

            const blob = new Blob(['\uFEFF' + tableHTML], { type: 'application/vnd.ms-excel;charset=utf-8;' });
            const link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.download = `تقرير_مخزن_${currentHospName}_${todayStr}.xls`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function renderAdmin() {
            const completed = cloudPatients.filter(p => p.status === 'completed' || p.status === 'waiting_pharmacy');
            const totalIncome = completed.reduce((sum, p) => sum + (p.total || 0), 0);

            const expensesInput = document.getElementById('dailyExpensesInput');
            const expenses = expensesInput ? (parseFloat(expensesInput.value) || 0) : 0;
            const netProfit = Math.max(0, totalIncome - expenses);

            if(document.getElementById('statPatients')) document.getElementById('statPatients').innerText = cloudPatients.length;
            if(document.getElementById('statIncome')) document.getElementById('statIncome').innerText = `${totalIncome} ₪`;
            if(document.getElementById('statProfit')) document.getElementById('statProfit').innerText = `${netProfit} ₪`;

            calculatePaymentStats();

            const doctorMap = {};
            cloudPatients.forEach(p => {
                if (p.doctorName && p.doctorName !== '-') {
                    if (!doctorMap[p.doctorName]) {
                        doctorMap[p.doctorName] = { count: 0, total: 0 };
                    }
                    doctorMap[p.doctorName].count++;
                    doctorMap[p.doctorName].total += (p.total || 0);
                }
            });

            const doctorTbody = document.getElementById('doctorsStatsTable');
            if(doctorTbody) {
                const docKeys = Object.keys(doctorMap);
                if (docKeys.length === 0) {
                    doctorTbody.innerHTML = '<tr><td colspan="3" style="text-align:center; color:#94a3b8;">لا توجد معاينات أطباء مسجلة حتى الآن</td></tr>';
                } else {
                    doctorTbody.innerHTML = docKeys.map(doc => `
                        <tr>
                            <td style="font-weight:bold; color:#0284c7;">👨‍⚕️ ${doc}</td>
                            <td style="font-weight:bold;">${doctorMap[doc].count} حالة</td>
                            <td style="color:#059669; font-weight:bold;">${doctorMap[doc].total} ₪</td>
                        </tr>
                    `).join('');
                }
            }

            const tbody = document.getElementById('adminReportTable');
            if(!tbody) return;

            if(cloudPatients.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" style="text-align:center; color:#94a3b8;">لا توجد حالات مسجلة حتى الآن</td></tr>';
                return;
            }

            const statusMap = {
                waiting_doctor: 'عند الطبيب',
                waiting_payment: 'عند المحاسب',
                waiting_pharmacy: 'بالصيدلية',
                completed: 'مكتمل ومصروف'
            };

            tbody.innerHTML = cloudPatients.map((p, idx) => `
                <tr>
                    <td>${p.date || '-'}</td>
                    <td style="font-weight:bold; color:#2563eb;">[${p.queueNum || (idx + 1)}]</td>
                    <td style="font-weight:bold;">${p.name}</td>
                    <td>${p.dept}</td>
                    <td style="color:#0284c7; font-weight:bold;">${p.doctorName || '-'}</td>
                    <td>${p.payMethod || '-'}</td>
                    <td style="color:#059669; font-weight:bold;">${p.total} ₪</td>
                    <td><span class="badge" style="background:#e2e8f0; color:#334155;">${statusMap[p.status] || p.status}</span></td>
                </tr>
            `).join('');
        }

        async function clearAllDataPermanently() {
            if(confirm('هل أنت متأكد من تفريغ ومسح السجل السحابي التراكمي كاملاً لجدول المرضى؟')) {
                await db.from('patients').delete().neq('id', 0);
                await syncCloudData();
                alert('تم تفريغ السجل والبدء بإنشاء بيانات جديدة بنجاح!');
            }
        }

        async function addUserByAdmin(e) {
            e.preventDefault();
            const btn = document.getElementById('createUserBtn');
            btn.innerText = 'جاري التخزين السحابي... ⏳';
            btn.disabled = true;

            const username = document.getElementById('newUsername').value.trim();
            const password = document.getElementById('newUserPassword').value.trim();
            const selectedRole = document.getElementById('newUserRole').value;

            let roleName = selectedRole;
            let dept = 'الكل';

            if (selectedRole.startsWith('doctor_')) {
                dept = normalizeDept(selectedRole.split('_')[1]);
                roleName = `طبيب (${dept})`;
            } else {
                const rolesMap = { pharmacy: 'صيدلي', reception: 'استقبال', accountant: 'محاسب' };
                roleName = rolesMap[selectedRole] || selectedRole;
            }

            const { data, error } = await db
                .from('users')
                .insert([{ username, password, role: roleName, dept }]);

            btn.innerText = 'إنشاء وتخزين الحساب سحابياً ☁️';
            btn.disabled = false;

            if (error) {
                alert('خطأ في التخزين السحابي: ' + error.message);
            } else {
                alert(`تم إنشاء الحساب سحابياً بنجاح! 🚀`);
                e.target.reset();
                renderUsersTable();
            }
        }

        async function renderUsersTable() {
            const tbody = document.getElementById('usersTable');
            if(!tbody) return;
            tbody.innerHTML = '<tr><td colspan="4" style="text-align:center;">جاري جلب الحسابات السحابية... ⏳</td></tr>';
            
            const systemUsers = await fetchCloudUsers();
            if (systemUsers.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" style="text-align:center; color:#94a3b8;">لا توجد حسابات مسجلة سحابياً</td></tr>';
                return;
            }

            tbody.innerHTML = systemUsers.map(u => `
                <tr>
                    <td style="font-weight:bold;">${u.username}</td>
                    <td><span class="badge">${u.role || u.dept}</span></td>
                    <td>•••••• (${u.password})</td>
                    <td>
                        ${u.username !== 'admin' 
                            ? `<button onclick="deleteUser('${u.username}')" class="btn-red">🗑️ حذف</button>` 
                            : '<span style="color:#94a3b8; font-size:12px;">حساب رئيسي</span>'}
                    </td>
                </tr>
            `).join('');
        }

        // ==========================================
        // نظام الدردشة والصوت والمكالمات المباشرة
        // ==========================================
        let waMessages = [];
        let lastKnownMsgId = null;
        let unreadWaCount = 0;
        let usersRoleMap = {};
        let mediaRecorder = null;
        let audioChunks = [];
        let isRecording = false;
        let peer = null;
        let currentCall = null;
        let localStream = null;
        let ringtoneInterval = null;

        function getMyChatName() {
            return (currentUser && currentUser.username) ? currentUser.username : 'موظف';
        }

        function formatUserWithRole(username) {
            if (!username) return 'موظف';
            if (username === 'admin') return `${username} (المدير العام)`;
            const role = usersRoleMap[username];
            return role ? `${username} (${role})` : username;
        }

        function playIncomingMsgSound() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();
                const tones = [880, 1174.66];
                tones.forEach((freq, i) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'triangle';
                    osc.frequency.setValueAtTime(freq, ctx.currentTime + i * 0.14);
                    gain.gain.setValueAtTime(0.45, ctx.currentTime + i * 0.14);
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + i * 0.14 + 0.35);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(ctx.currentTime + i * 0.14);
                    osc.stop(ctx.currentTime + i * 0.14 + 0.35);
                });
            } catch (e) {}
        }

        function startWhatsAppRingtone() {
            stopWhatsAppRingtone();
            const playOneRing = () => {
                try {
                    const AudioCtx = window.AudioContext || window.webkitAudioContext;
                    if (!AudioCtx) return;
                    const ctx = new AudioCtx();
                    const pattern = [659.25, 830.61, 987.77, 830.61];
                    pattern.forEach((freq, idx) => {
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.type = 'sine';
                        osc.frequency.setValueAtTime(freq, ctx.currentTime + idx * 0.16);
                        gain.gain.setValueAtTime(0.32, ctx.currentTime + idx * 0.16);
                        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + idx * 0.16 + 0.25);
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.start(ctx.currentTime + idx * 0.16);
                        osc.stop(ctx.currentTime + idx * 0.16 + 0.25);
                    });
                } catch (e) {}
            };
            playOneRing();
            ringtoneInterval = setInterval(playOneRing, 2400);
        }

        function stopWhatsAppRingtone() {
            if (ringtoneInterval) {
                clearInterval(ringtoneInterval);
                ringtoneInterval = null;
            }
        }

        function updateUnreadBadge() {
            const badge = document.getElementById('wa-unread-badge');
            const floatBtn = document.getElementById('wa-float-btn');
            if (!badge || !floatBtn) return;
            if (unreadWaCount > 0) {
                badge.innerText = unreadWaCount;
                badge.style.display = 'flex';
                floatBtn.classList.add('ringing-pulse');
            } else {
                badge.style.display = 'none';
                floatBtn.classList.remove('ringing-pulse');
            }
        }

        async function toggleWhatsAppModal() {
            const modal = document.getElementById('wa-modal');
            const isHidden = modal.style.display === 'none' || modal.style.display === '';
            modal.style.display = isHidden ? 'flex' : 'none';
            if (isHidden) {
                unreadWaCount = 0;
                updateUnreadBadge();
                await populateEmployeesSelect();
                await loadWhatsAppMessages();
                initVoicePeer();
            }
        }

        async function populateEmployeesSelect() {
            const select = document.getElementById('wa-receiver-select');
            const currentVal = select.value;
            const me = getMyChatName();
            const allUsers = await fetchCloudUsers();

            let options = '<option value="الكل">📢 جميع الموظفين (مجموعة عامة)</option>';
            allUsers.forEach(u => {
                usersRoleMap[u.username] = u.role || u.dept || 'موظف';
                if (u.username !== me) {
                    const roleLabel = u.username === 'admin' ? 'المدير العام' : (u.role || u.dept || 'موظف');
                    options += `<option value="${u.username}">👤 ${u.username} — (${roleLabel})</option>`;
                }
            });
            select.innerHTML = options;
            if (currentVal && Array.from(select.options).some(o => o.value === currentVal)) {
                select.value = currentVal;
            }
        }

        async function loadWhatsAppMessages() {
            if (!currentUser) return;
            const { data, error } = await db
                .from('messages')
                .select('*')
                .order('created_at', { ascending: true })
                .limit(100);

            if (!error && data) {
                const me = getMyChatName();
                const isModalOpen = document.getElementById('wa-modal').style.display === 'flex';

                if (data.length > 0) {
                    const latestMsg = data[data.length - 1];
                    if (lastKnownMsgId !== null && latestMsg.id !== lastKnownMsgId) {
                        const isForMe = (latestMsg.receiver_name === me || latestMsg.receiver_name === 'الكل' || !latestMsg.receiver_name);
                        if (latestMsg.sender_name !== me && isForMe) {
                            playIncomingMsgSound();
                            if (!isModalOpen) {
                                unreadWaCount++;
                                updateUnreadBadge();
                            } else if (latestMsg.receiver_name === me) {
                                const sel = document.getElementById('wa-receiver-select');
                                if (sel && sel.value !== latestMsg.sender_name) {
                                    sel.value = latestMsg.sender_name;
                                }
                            }
                        }
                    }
                    lastKnownMsgId = latestMsg.id;
                } else if (lastKnownMsgId === null) {
                    lastKnownMsgId = 0;
                }

                waMessages = data;
                if (isModalOpen) {
                    renderWhatsAppMessages();
                }
            }
        }

        function renderWhatsAppMessages() {
            const box = document.getElementById('wa-messages-box');
            const me = getMyChatName();
            const target = document.getElementById('wa-receiver-select').value;

            const filtered = waMessages.filter(m => {
                const rec = m.receiver_name || 'الكل';
                if (target === 'الكل') return rec === 'الكل';
                return (m.sender_name === me && rec === target) || (m.sender_name === target && rec === me);
            });

            if (filtered.length === 0) {
                box.innerHTML = '<div style="text-align:center; color:#64748b; font-size:13px; margin-top:45px; background:rgba(255,255,255,0.7); padding:10px; border-radius:12px;">لا توجد رسائل بعد. ابدأ المراسلة أو المكالمة الصوتية الآن!</div>';
                return;
            }

            box.innerHTML = filtered.map(m => {
                const isMine = m.sender_name === me;
                const align = isMine ? 'flex-end' : 'flex-start';
                const bg = isMine ? '#d9fdd3' : '#ffffff';
                const time = new Date(m.created_at).toLocaleTimeString('ar-EG', { hour: '2-digit', minute: '2-digit' });
                const senderLabel = formatUserWithRole(m.sender_name);
                const content = m.audio_url
                    ? `<audio controls src="${m.audio_url}" style="width:210px; height:36px; margin-top:4px;"></audio>`
                    : `<div style="font-size:14px; color:#111b21; word-break:break-word; line-height:1.45;">${m.message || ''}</div>`;

                return `
                    <div style="align-self:${align}; background:${bg}; padding:8px 12px; border-radius:12px; max-width:85%; box-shadow:0 1px 3px rgba(0,0,0,0.12);">
                        <div style="font-size:11px; font-weight:bold; color:#075E54; margin-bottom:3px;">${senderLabel}</div>
                        ${content}
                        <div style="font-size:10px; color:#667781; text-align:left; margin-top:4px;">${time} ${isMine ? '✓✓' : ''}</div>
                    </div>
                `;
            }).join('');
            box.scrollTop = box.scrollHeight;
        }

        async function sendWhatsAppText() {
            const input = document.getElementById('wa-msg-input');
            const text = input.value.trim();
            if (!text) return;

            input.value = '';
            const receiver = document.getElementById('wa-receiver-select').value;
            const { error } = await db.from('messages').insert([{
                sender_name: getMyChatName(),
                receiver_name: receiver,
                message: text,
                msg_type: 'text'
            }]);
            if (error) {
                alert('خطأ في إرسال الرسالة: ' + error.message);
            } else {
                await loadWhatsAppMessages();
            }
        }

        async function toggleVoiceRecord() {
            const btn = document.getElementById('wa-record-btn');

            if (!isRecording) {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                    mediaRecorder = new MediaRecorder(stream);
                    audioChunks = [];
                    mediaRecorder.ondataavailable = e => audioChunks.push(e.data);
                    mediaRecorder.onstop = async () => {
                        const blob = new Blob(audioChunks, { type: 'audio/webm' });
                        const fileName = `voice_${Date.now()}.webm`;
                        const { error: upErr } = await db.storage.from('voice_notes').upload(fileName, blob);
                        if (upErr) {
                            alert('خطأ في رفع الصوت: ' + upErr.message);
                        } else {
                            const { data: urlData } = db.storage.from('voice_notes').getPublicUrl(fileName);
                            await db.from('messages').insert([{
                                sender_name: getMyChatName(),
                                receiver_name: document.getElementById('wa-receiver-select').value,
                                audio_url: urlData.publicUrl,
                                msg_type: 'audio'
                            }]);
                            await loadWhatsAppMessages();
                        }
                        stream.getTracks().forEach(t => t.stop());
                    };
                    mediaRecorder.start();
                    isRecording = true;
                    btn.style.background = '#ef4444';
                    btn.innerText = '⏹';
                } catch (err) {
                    alert('يرجى السماح للمتصفح بالوصول إلى الميكروفون للتسجيل الصوتي.');
                }
            } else {
                mediaRecorder.stop();
                isRecording = false;
                btn.style.background = 'linear-gradient(135deg, #008069, #065f46)';
                btn.innerText = '🎤';
            }
        }

        function makePeerId(username) {
            return 'medicare_emp_' + btoa(unescape(encodeURIComponent(username))).replace(/[^a-zA-Z0-9]/g, '');
        }

        function initVoicePeer(forceRecreate = false) {
            if (!currentUser) return;
            if (peer && !peer.destroyed && !forceRecreate) return;
            if (peer) {
                try { peer.destroy(); } catch (e) {}
                peer = null;
            }

            const cleanId = makePeerId(getMyChatName());
            peer = new Peer(cleanId, { debug: 0 });

            peer.on('call', call => {
                if (currentCall) {
                    try { currentCall.close(); } catch (e) {}
                }
                currentCall = call;
                let callerName = 'موظف';
                try {
                    callerName = call.metadata && call.metadata.caller ? call.metadata.caller : 'زميل عمل';
                } catch (e) {}

                startWhatsAppRingtone();
                document.getElementById('wa-modal').style.display = 'flex';
                document.getElementById('wa-call-banner').style.display = 'block';
                document.getElementById('wa-call-text').innerText = `📞 مكالمة واردة من: ${formatUserWithRole(callerName)}`;
                document.getElementById('wa-answer-btn').style.display = 'inline-block';
                document.getElementById('wa-call-status').innerText = '🔔 مكالمة واردة...';

                const sel = document.getElementById('wa-receiver-select');
                if (sel && Array.from(sel.options).some(o => o.value === callerName)) {
                    sel.value = callerName;
                    renderWhatsAppMessages();
                }

                call.on('close', () => resetCallStateOnly());
                call.on('error', () => resetCallStateOnly());
            });

            peer.on('disconnected', () => {
                if (peer && !peer.destroyed) {
                    try { peer.reconnect(); } catch (e) {}
                }
            });
        }

        async function startVoiceCall() {
            const target = document.getElementById('wa-receiver-select').value;
            if (target === 'الكل') {
                alert('اختر موظفاً محدداً من القائمة أعلاه للاتصال به صوتياً.');
                return;
            }
            if (!peer || peer.destroyed || peer.disconnected) {
                initVoicePeer(true);
            }
            try {
                if (localStream) {
                    localStream.getTracks().forEach(t => t.stop());
                }
                localStream = await navigator.mediaDevices.getUserMedia({ audio: true });
                const targetId = makePeerId(target);

                startWhatsAppRingtone();
                document.getElementById('wa-call-banner').style.display = 'block';
                document.getElementById('wa-call-text').innerText = `📞 جاري الرنين على ${formatUserWithRole(target)}...`;
                document.getElementById('wa-answer-btn').style.display = 'none';
                document.getElementById('wa-end-call-btn').style.display = 'inline-block';
                document.getElementById('wa-call-status').innerText = '📞 جاري الاتصال...';

                currentCall = peer.call(targetId, localStream, { metadata: { caller: getMyChatName() } });
                currentCall.on('stream', remoteStream => {
                    stopWhatsAppRingtone();
                    document.getElementById('wa-call-text').innerText = `🟢 متصل صوتياً مع ${formatUserWithRole(target)}`;
                    document.getElementById('wa-call-status').innerText = '🟢 في مكالمة صوتية';
                    const remoteAudio = document.getElementById('wa-remote-audio');
                    remoteAudio.srcObject = remoteStream;
                    remoteAudio.play().catch(() => {});
                });
                currentCall.on('close', () => resetCallStateOnly());
                currentCall.on('error', () => resetCallStateOnly());
            } catch (e) {
                stopWhatsAppRingtone();
                alert('يرجى السماح للمتصفح بالوصول للميكروفون لإجراء المكالمة.');
            }
        }

        async function answerIncomingCall() {
            if (!currentCall) return;
            stopWhatsAppRingtone();
            try {
                if (localStream) {
                    localStream.getTracks().forEach(t => t.stop());
                }
                localStream = await navigator.mediaDevices.getUserMedia({ audio: true });
                currentCall.answer(localStream);
                document.getElementById('wa-answer-btn').style.display = 'none';
                document.getElementById('wa-end-call-btn').style.display = 'inline-block';
                document.getElementById('wa-call-text').innerText = '🟢 المكالمة الصوتية جارية الآن...';
                document.getElementById('wa-call-status').innerText = '🟢 في مكالمة صوتية';
                currentCall.on('stream', remoteStream => {
                    const remoteAudio = document.getElementById('wa-remote-audio');
                    remoteAudio.srcObject = remoteStream;
                    remoteAudio.play().catch(() => {});
                });
                currentCall.on('close', () => resetCallStateOnly());
                currentCall.on('error', () => resetCallStateOnly());
            } catch (e) {
                alert('يرجى السماح للمتصفح بالوصول للميكروفون للرد على المكالمة.');
            }
        }

        function resetCallStateOnly() {
            stopWhatsAppRingtone();
            if (localStream) {
                localStream.getTracks().forEach(t => t.stop());
                localStream = null;
            }
            const remoteAudio = document.getElementById('wa-remote-audio');
            if (remoteAudio) {
                remoteAudio.pause();
                remoteAudio.srcObject = null;
            }
            currentCall = null;
            document.getElementById('wa-call-banner').style.display = 'none';
            document.getElementById('wa-end-call-btn').style.display = 'none';
            document.getElementById('wa-answer-btn').style.display = 'none';
            document.getElementById('wa-call-status').innerText = '● جاهز للمراسلة والمكالمات';

            setTimeout(() => {
                if (currentUser) initVoicePeer(true);
            }, 800);
        }

        function endVoiceCall() {
            if (currentCall) {
                try { currentCall.close(); } catch (e) {}
            }
            resetCallStateOnly();
        }

        setHospitalNameDisplay();
        renderDepartmentsUI();
        syncCloudData();

        setInterval(function() {
            if (currentUser && activeTabName !== 'login') {
                syncCloudData();
                loadWhatsAppMessages();
            }
        }, 2500);
    </script>
</body>
</html>
