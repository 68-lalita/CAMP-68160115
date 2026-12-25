<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แนะนำตัวเอง - ลลิตา โสภากุล</title>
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
            padding: 24px;
            background: radial-gradient(circle at top left, #e0e7ff 0%, #f8fafc 45%, #dbeafe 100%);
            color: #0f172a;
        }

        .form-card {
            width: 100%;
            max-width: 540px;
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 36px 32px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
        }

        .badge {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            color: #4338ca;
            background: #eef2ff;
            padding: 6px 12px;
            border-radius: 999px;
            margin-bottom: 14px;
        }

        h1 {
            font-size: 28px;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 6px;
        }

        .lead {
            font-size: 14px;
            color: #64748b;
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
            color: #334155;
        }

        input,
        textarea {
            width: 100%;
            font-family: inherit;
            font-size: 14px;
            color: #0f172a;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 11px 14px;
            transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s;
        }

        input:focus,
        textarea:focus {
            outline: none;
            background: #ffffff;
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.12);
        }

        textarea {
            min-height: 92px;
            resize: vertical;
        }

        .actions {
            margin-top: 22px;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .btn-primary {
            flex: 1;
            border: none;
            border-radius: 12px;
            padding: 12px 18px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            color: #ffffff;
            background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.22);
            transition: transform 0.15s, box-shadow 0.2s;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 24px rgba(79, 70, 229, 0.28);
        }

        .btn-secondary {
            text-decoration: none;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            transition: background-color 0.2s;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .status-msg {
            margin-top: 14px;
            font-size: 13px;
            color: #047857;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 12px;
            padding: 10px 14px;
            display: none;
        }

        @media (max-width: 560px) {
            .form-card {
                padding: 26px 20px;
                border-radius: 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .actions {
                flex-direction: column;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <main class="form-card">
        <span class="badge">SE#15 · กลุ่ม 2 · มหาวิทยาลัยบูรพา</span>
        <h1>แนะนำตัวเอง</h1>
        <p class="lead">แบบฟอร์มข้อมูลนิสิตและลิงก์ผลงานบน GitHub</p>

        <form id="introForm">
            <div class="form-grid">
                <div class="field">
                    <label for="fullname">ชื่อ-นามสกุล</label>
                    <input id="fullname" name="fullname" type="text" value="ลลิตา โสภากุล" required>
                </div>

                <div class="field">
                    <label for="student_id">รหัสนิสิต</label>
                    <input id="student_id" name="student_id" type="text" value="68160115" required>
                </div>

                <div class="field">
                    <label for="major">สาขาวิชา</label>
                    <input id="major" name="major" type="text" value="วิศวกรรมซอฟต์แวร์" required>
                </div>

                <div class="field">
                    <label for="faculty">คณะ</label>
                    <input id="faculty" name="faculty" type="text" value="วิทยาการสารสนเทศ" required>
                </div>

                <div class="field full">
                    <label for="github">GitHub Repository URL</label>
                    <input id="github" name="github" type="url" value="https://github.com/68-lalita/CAMP-68160115" required>
                </div>

                <div class="field full">
                    <label for="bio">แนะนำตัวสั้น ๆ</label>
                    <textarea id="bio" name="bio">นิสิตชั้นปีที่ 2 สาขาวิศวกรรมซอฟต์แวร์ มหาวิทยาลัยบูรพา สนใจ UI/UX ใน Figma และพัฒนาเว็บแอปพลิเคชัน</textarea>
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn-primary">บันทึกข้อมูลตัวอย่าง</button>
                <a class="btn-secondary" href="https://github.com/68-lalita/CAMP-68160115/tree/workshop-html-form" target="_blank" rel="noopener">เปิด Branch</a>
            </div>

            <div id="statusMsg" class="status-msg">ตรวจสอบข้อมูลฟอร์มเรียบร้อยแล้ว พร้อมแคปหน้าจอส่งงาน</div>
        </form>
    </main>

    <script>
        const form = document.getElementById('introForm');
        const statusMsg = document.getElementById('statusMsg');

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            statusMsg.style.display = 'block';
        });
    </script>
</body>
</html>