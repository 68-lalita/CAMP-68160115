<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แนะนำตัวเอง - นางสาวลลิตา โสภากุล (จัสมิน)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600&family=Prompt:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Prompt', 'Noto Sans Thai', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 28px 20px;
            color: #2f4338;
            position: relative;
            overflow-x: hidden;
            /* พื้นหลังท้องฟ้าและทุ่งหญ้าดอกไม้โทนสีอ่อน */
            background: linear-gradient(180deg, #dff3ff 0%, #eefaf0 48%, #d7f0d4 100%);
        }

        /* ลวดลายลานดอกไม้ทุ่งหญ้าด้านล่าง (SVG ในตัว) */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 420' preserveAspectRatio='none'%3E%3Cpath fill='%23c8e9c4' d='M0,260 C240,190 480,300 760,235 C1030,175 1240,255 1440,210 L1440,420 L0,420 Z'/%3E%3Cpath fill='%23b5e1b0' d='M0,315 C280,260 520,340 820,285 C1080,240 1280,305 1440,275 L1440,420 L0,420 Z'/%3E%3Cg opacity='0.95'%3E%3Ccircle cx='120' cy='310' r='8' fill='%23ffd6e0'/%3E%3Ccircle cx='120' cy='310' r='3.5' fill='%23ffe599'/%3E%3Ccircle cx='210' cy='345' r='7' fill='%23fff8d6'/%3E%3Ccircle cx='210' cy='345' r='3' fill='%23ffb8c9'/%3E%3Ccircle cx='330' cy='300' r='9' fill='%23e5d9ff'/%3E%3Ccircle cx='330' cy='300' r='3.5' fill='%23ffe599'/%3E%3Ccircle cx='490' cy='355' r='8' fill='%23ffd6e0'/%3E%3Ccircle cx='490' cy='355' r='3.5' fill='%23fff4b8'/%3E%3Ccircle cx='650' cy='325' r='7' fill='%23ffffff'/%3E%3Ccircle cx='650' cy='325' r='3' fill='%23ffe082'/%3E%3Ccircle cx='830' cy='350' r='9' fill='%23ffd6e0'/%3E%3Ccircle cx='830' cy='350' r='3.5' fill='%23ffe599'/%3E%3Ccircle cx='980' cy='315' r='8' fill='%23e5d9ff'/%3E%3Ccircle cx='980' cy='315' r='3.5' fill='%23ffe082'/%3E%3Ccircle cx='1150' cy='340' r='8' fill='%23ffffff'/%3E%3Ccircle cx='1150' cy='340' r='3.5' fill='%23ffb8c9'/%3E%3Ccircle cx='1320' cy='305' r='9' fill='%23ffd6e0'/%3E%3Ccircle cx='1320' cy='305' r='3.5' fill='%23ffe599'/%3E%3C/g%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: bottom center;
            background-size: 100% 320px;
        }

        .form-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 560px;
            background: rgba(255, 255, 255, 0.86);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 24px;
            padding: 36px 32px;
            box-shadow: 0 18px 40px rgba(72, 118, 86, 0.14);
        }

        .badge {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            color: #4f7758;
            background: #eaf7eb;
            border: 1px solid #cce8cf;
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 14px;
        }

        h1 {
            font-size: 26px;
            font-weight: 700;
            color: #2b4133;
            line-height: 1.3;
            margin-bottom: 4px;
        }

        .lead {
            font-size: 14px;
            color: #6b8172;
            margin-bottom: 24px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            color: #425c4b;
        }

        input {
            width: 100%;
            font-family: inherit;
            font-size: 14px;
            color: #2c3e33;
            background: rgba(246, 252, 246, 0.92);
            border: 1px solid #d5e6d7;
            border-radius: 12px;
            padding: 11px 14px;
            cursor: default;
            user-select: text;
        }

        input:focus {
            outline: none;
            border-color: #b7d9bb;
        }

        .actions {
            margin-top: 24px;
            display: flex;
            justify-content: flex-end;
        }

        .btn-github {
            text-decoration: none;
            border-radius: 12px;
            padding: 11px 20px;
            font-size: 14px;
            font-weight: 600;
            color: #355940;
            background: linear-gradient(135deg, #d7f0da 0%, #c8e9e2 100%);
            border: 1px solid #b8dfbe;
            box-shadow: 0 6px 14px rgba(72, 118, 86, 0.12);
            transition: transform 0.15s, background 0.2s;
        }

        .btn-github:hover {
            transform: translateY(-1px);
            background: linear-gradient(135deg, #cae8ce 0%, #b8e0d7 100%);
        }

        @media (max-width: 560px) {
            .form-card {
                padding: 26px 20px;
                border-radius: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .btn-github {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <main class="form-card">
        <span class="badge">SE#15 · กลุ่มเรียน 2 · มหาวิทยาลัยบูรพา</span>
        <h1>นางสาวลลิตา โสภากุล (จัสมิน)</h1>
        <p class="lead">Lalita Sophakul</p>

        <form>
            <div class="form-grid">
                <div class="field">
                    <label for="student_id">รหัสนิสิต</label>
                    <input id="student_id" type="text" value="68160115" readonly>
                </div>

                <div class="field">
                    <label for="group">กลุ่มเรียน</label>
                    <input id="group" type="text" value="2" readonly>
                </div>

                <div class="field">
                    <label for="major">สาขาวิชา</label>
                    <input id="major" type="text" value="วิศวกรรมซอฟต์แวร์" readonly>
                </div>

                <div class="field">
                    <label for="faculty">คณะ</label>
                    <input id="faculty" type="text" value="วิทยาการสารสนเทศ" readonly>
                </div>

                <div class="field">
                    <label for="university">มหาวิทยาลัย</label>
                    <input id="university" type="text" value="มหาวิทยาลัยบูรพา" readonly>
                </div>

                <div class="field">
                    <label for="birthday">วันเดือนปีเกิด</label>
                    <input id="birthday" type="text" value="08/11/2006" readonly>
                </div>

                <div class="field full">
                    <label for="hobby">งานอดิเรก</label>
                    <input id="hobby" type="text" value="ชอบดูซีรีย์ ฟังเพลง นอนเล่น" readonly>
                </div>

                <div class="field full">
                    <label for="contact">ช่องทางติดต่อ</label>
                    <input id="contact" type="text" value="077-777-7777" readonly>
                </div>
            </div>

    
        </form>
    </main>
</body>
</html>