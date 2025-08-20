<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bangla Call Center</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #3a86ff;
            /* Modern blue */
            --secondary-color: #2667cc;
            /* Darker blue */
            --accent-color: #4cc9f0;
            /* Light blue */
            --success-color: #4ade80;
            /* Green */
            --warning-color: #fbbf24;
            /* Amber */
            --error-color: #f87171;
            /* Red */
            --text-dark: #1f2937;
            /* Dark gray */
            --text-light: #6b7280;
            /* Light gray */
            --bg-light: #f9fafb;
            /* Off-white */
            --gradient-primary: linear-gradient(135deg, #3a86ff, #2667cc);
            --gradient-accent: linear-gradient(135deg, #4cc9f0, #3a86ff);
        }

        body {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80') no-repeat center center/cover;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            font-family: 'Poppins', sans-serif;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            background: white;
            width: 100%;
            max-width: 900px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 20px;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        }

        .header-section {
            background: var(--gradient-primary);
            color: white;
            padding: 25px 40px;
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .logo-container {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            flex-shrink: 0;
        }

        .logo-container img {
            width: 70%;
            height: auto;
            object-fit: contain;
        }

        .company-info {
            flex: 1;
        }

        .company-name {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }

        .company-slogan {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .form-title {
            font-size: 1.4rem;
            font-weight: 600;
            text-align: center;
            background: var(--gradient-primary);
            color: white;
            padding: 15px;
            margin: 0;
        }

        .card-body {
            padding: 30px 40px;
        }

        .form-group {
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .form-group:hover {
            transform: translateY(-3px);
        }

        .input-group-text {
            background: var(--secondary-color);
            color: white;
            border: none;
            width: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-control,
        .form-select {
            border-left: none;
            padding-left: 10px;
            height: 50px;
            border-radius: 0 8px 8px 0 !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(58, 134, 255, 0.25);
        }

        .form-floating>label {
            color: var(--text-light);
            padding-left: 10px;
        }

        .form-floating>.form-control:focus~label {
            color: var(--primary-color);
        }

        textarea.form-control {
            height: 100px !important;
            resize: none;
        }

        .btn-submit {
            background: var(--gradient-primary);
            border: none;
            padding: 12px 40px;
            font-weight: 600;
            border-radius: 8px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            color: white;
        }

        .btn-submit:hover {
            background: var(--gradient-accent);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(58, 134, 255, 0.3);
        }

        .file-upload-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-dark);
        }

        .file-upload-box {
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .file-upload-box:hover {
            border-color: var(--primary-color);
            background-color: rgba(58, 134, 255, 0.05);
        }

        .file-upload-input {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
        }

        /* New Footer Section Styles */
        .footer-section {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            padding: 20px 40px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
        }

        .helpline {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 15px;
        }

        .helpline-number {
            font-size: 1.3rem;
            color: var(--primary-color);
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .helpline-number:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }

        .scrolling-text {
            background: var(--gradient-primary);
            color: white;
            padding: 12px;
            border-radius: 6px;
            overflow: hidden;
            position: relative;
            margin-top: 15px;
        }

        /* 

        .scrolling-text-content {
            display: inline-block;
            white-space: nowrap;
            animation: scrollText 60s linear infinite;
        }

        @keyframes scrollText {
            0% {
                transform: translateX(100%);
            }

            100% {
                transform: translateX(-100%);
            }
        } */

        /* Section headers */
        .section-header {
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 8px;
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
        }

        .section-header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 50px;
            height: 2px;
            background: var(--accent-color);
        }

        .full-width-scrolling-text {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            /* pura page er width */
            background: var(--gradient-primary);
            color: white;
            padding: 10px 0;
            font-weight: 500;
            font-size: 0.95rem;
            text-align: center;
            z-index: 9999;
            /* jeno sobar upor thake */
            border-top: 2px solid #e2e8f0;
           
        }

        @media (max-width: 768px) {
            .header-section {
                flex-direction: column;
                text-align: center;
                padding: 20px;
            }

            .logo-container {
                margin-bottom: 15px;
            }

            .company-name {
                font-size: 1.5rem;
            }

            .card-body {
                padding: 25px;
            }

            .scrolling-text-content {
                animation: scrollText 10s linear infinite;
            }
        }
    </style>
</head>

<body>
    <div class="card mb-5">
        <div class="header-section">
            <div class="logo-container">
                <!-- Temporary logo - Replace with your own -->
                <img src="image/image.jpg" alt="Company Logo">
            </div>
            <div class="company-info">
                <div class="company-name">Bangla Call</div>
                <div class="company-slogan">Official Registration Portal</div>
            </div>
        </div>
        <h3 class="form-title">REGISTRATION FORM</h3>
        <div class="card-body">
            <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <!-- Personal Information Section -->
                <h5 class="section-header">Personal Information</h5>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="fullName" name="full_name" placeholder="Full Name"
                                        required>
                                    <label for="fullName">Full Name <span class="text-danger">*</span></label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-phone-fill"></i></span>
                                <div class="form-floating">
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone" required>
                                    <label for="phone">Phone Number *</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                        <div class="form-floating">
                            <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
                            <label for="email">Email Address *</label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-house-fill"></i></span>
                                <div class="form-floating">
                                    <textarea class="form-control" name="permanent_address" id="permanentAddress" placeholder="Permanent Address"
                                        style="height: 100px"></textarea>
                                    <label for="permanentAddress">Permanent Address *</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
                                <div class="form-floating">
                                    <textarea class="form-control" name="present_address" id="presentAddress" placeholder="Present Address"
                                        style="height: 100px"></textarea>
                                    <label for="presentAddress">Present Address *</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Document Information Section -->
                <h5 class="section-header">Document Information</h5>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="nid" id="nid" placeholder="NID" required>
                                    <label for="nid">NID Number *</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-building"></i></span>
                                <div class="form-floating">
                                    <select class="form-select" name="registration_type" id="registrationType" required>
                                        <option value="" disabled selected></option>
                                        <option value="personal">Retail</option>
                                        <option value="corporate">Corporate</option>
                                    </select>
                                    <label for="registrationType">Registration Type *</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- File Upload Section -->
                <h5 class="section-header">Upload Documents</h5>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="file-upload-label">Your Photo *</label>
                            <div class="file-upload-box">
                                <i class="bi bi-cloud-arrow-up"
                                    style="font-size: 24px; color: var(--primary-color);"></i>
                                <p class="mt-2 mb-1" style="font-size: 0.8rem; color: var(--text-light);">Max 2MB
                                    (JPG/PNG)</p>
                                <input type="file" class="file-upload-input" name="photo" id="photo" accept="image/*" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="file-upload-label">NID Front Side *</label>
                            <div class="file-upload-box">
                                <i class="bi bi-cloud-arrow-up"
                                    style="font-size: 24px; color: var(--primary-color);"></i>
                                <p class="mt-2 mb-1" style="font-size: 0.8rem; color: var(--text-light);">Max 2MB
                                    (JPG/PNG/PDF)</p>
                                <input type="file" class="file-upload-input" name="nid_front" id="nidFront" accept="image/*,.pdf"
                                    required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="file-upload-label">NID Back Side *</label>
                            <div class="file-upload-box">
                                <i class="bi bi-cloud-arrow-up"
                                    style="font-size: 24px; color: var(--primary-color);"></i>
                                <p class="mt-2 mb-1" style="font-size: 0.8rem; color: var(--text-light);">Max 2MB
                                    (JPG/PNG/PDF)</p>
                                <input type="file" class="file-upload-input" name="nid_back" id="nidBack" accept="image/*,.pdf"
                                    required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <button type="submit" class="btn btn-submit">Submit Application</button>
                </div>
            </form>
        </div>

        <!-- New Footer Section -->
        <div class="footer-section">
            <div class="helpline">
                For any need, please contact our helpline:
                <a href="tel:09649000005" class="helpline-number">09649000005</a>
            </div>
        </div>
    </div>

    <!-- Full Width Scrolling Text Section -->
    <div class="full-width-scrolling-text mt-5">
        <marquee scrollamount="5" behavior="scroll" direction="left">
            প্রিয় বাংলা কল ও সরকার কমিউনিকেশন গ্রাহক, আপনাদের দ্রুত ও সেরা সার্ভিস দেওয়ার লক্ষে আমরা কাজ করে যাচ্ছি৷
            মাত্র ৩০ পয়সায় কথা বলুন বাংলা দেশের যে কোন নাম্বারে এবং আইপি টু আইপি একদম ফ্রী।
            এছাড়াও যে কোন রিচার্জে পাচ্ছেন ১০% বোনাস৷
            আপনার যে কোন সহযোগিতার জন্য যোগাযোগ করুন আমাদের অফিসিয়াল হেল্পলাইন নাম্বারে - 09649 00000 5 ||
            SiP Domain - sip.amarip.net or ip - 103.170.231.10 || আপনার নিরাপত্তার জন্য আমাদের থেকে আইপি নাম্বার নেওয়ার
            পরে
            Password চেঞ্জ করুন। ধন্যবাদ।।
        </marquee>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // File upload preview handler
    document.querySelectorAll('.file-upload-input').forEach(input => {
        input.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                const file = e.target.files[0];
                const box = input.closest(".file-upload-box");

                
                box.querySelector(".preview")?.remove();

               
                const preview = document.createElement("div");
                preview.classList.add("preview");
                preview.innerHTML = `
                    <i class="bi bi-check-circle-fill" style="font-size: 24px; color: var(--success-color);"></i>
                    <p class="mt-2 mb-1" style="font-size: 0.9rem; color: var(--text-dark); font-weight: 500;">
                      ${file.name}
                    </p>
                    <p style="font-size: 0.7rem; color: var(--text-light);">
                      ${(file.size / 1024 / 1024).toFixed(2)} MB
                    </p>
                `;

                // preview টাকে box এ যোগ করো (input বাদ না দিয়ে)
                box.appendChild(preview);
            }
        });
    });
</script>

</body>

</html>